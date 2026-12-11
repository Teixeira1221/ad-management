<?php

namespace common\services;

use Yii;
use common\models\Campaign;
use common\models\CampaignStatusHistory;
use common\models\CampaignAsset;
use common\models\ProcessingChecklistItem;
use yii\base\Exception;

/**
 * CampaignService handles campaign code generation, status transitions, validations, and duplication.
 */
class CampaignService
{
    /**
     * Generates a GAM-compliant unique campaign code.
     * Format: YYYYMM-[COMPANY]-[ADVERTISER]-[BRAND]-[TYPE]-[SUFFIX]
     */
    public function generateCampaignCode(string $companyName, string $advertiser, string $brand, string $type): string
    {
        $cleanCompany = $this->slugify($companyName, 4);
        $cleanAdvertiser = $this->slugify($advertiser, 6);
        $cleanBrand = $this->slugify($brand, 6);
        $datePrefix = date('Ym');

        $baseCode = strtoupper("{$datePrefix}-{$cleanCompany}-{$cleanAdvertiser}-{$cleanBrand}-{$type}");

        // Add unique random suffix to prevent collisions
        $attempts = 0;
        do {
            $suffix = strtoupper(substr(md5(uniqid(microtime(), true)), 0, 5));
            $code = "{$baseCode}-{$suffix}";
            $exists = Campaign::find()->where(['campaign_code' => $code])->exists();
            $attempts++;
        } while ($exists && $attempts < 10);

        return $code;
    }

    /**
     * Transitions a campaign to a new status.
     */
    public function transitionStatus(Campaign $campaign, string $newStatus, ?string $note = null, int $userId): bool
    {
        if ($campaign->status === $newStatus) {
            return true;
        }

        if (!$campaign->canTransitionTo($newStatus)) {
            throw new \yii\base\UserException("Invalid campaign status transition from '{$campaign->status}' to '{$newStatus}'.");
        }

        if ($newStatus === Campaign::STATUS_ARCHIVED) {
            $user = \common\models\User::findOne($userId);
            if (!$user || !$user->isSuperAdmin()) {
                throw new \yii\web\ForbiddenHttpException("Only a Super Administrator is permitted to archive campaigns.");
            }
        }

        $oldStatus = $campaign->status;
        $campaign->status = $newStatus;

        // Persist the transition note to admin_notes for rejected/changes_requested
        // so the client-facing frontend can display the reason
        if (in_array($newStatus, [Campaign::STATUS_REJECTED, Campaign::STATUS_CHANGES_REQUESTED], true) && !empty($note)) {
            $campaign->admin_notes = $note;
        }

        $db = Yii::$app->db;
        $transaction = $db->beginTransaction();

        try {
            $dirtyAttributes = ['status'];
            if (in_array($newStatus, [Campaign::STATUS_REJECTED, Campaign::STATUS_CHANGES_REQUESTED], true) && !empty($note)) {
                $dirtyAttributes[] = 'admin_notes';
            }
            if (!$campaign->save(false, $dirtyAttributes)) {
                throw new Exception("Failed to update campaign status.");
            }

            // Create status history record
            $history = new CampaignStatusHistory();
            $history->campaign_id = $campaign->id;
            $history->changed_by = $userId;
            $history->from_status = $oldStatus;
            $history->to_status = $newStatus;
            $history->note = $note;

            if (!$history->save()) {
                throw new Exception("Failed to save campaign status history: " . json_encode($history->getErrors()));
            }

            // Sync Line Items to GAM on Campaign Approval
            if ($newStatus === Campaign::STATUS_APPROVED) {
                // Seed checklist items for processing if they don't exist
                $this->initializeChecklist($campaign);
                
                // Add GAM integration background queue job or sync line items stub
                Yii::$app->gamService->syncCampaignLineItems($campaign->id);
            }

            $transaction->commit();

            // Trigger notification
            Yii::$app->notificationService->sendCampaignStatusNotification($campaign, $oldStatus, $newStatus);

            return true;
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Error transitioning campaign status: " . $e->getMessage(), __METHOD__);
            return false;
        }
    }

    /**
     * Duplicates an existing campaign.
     * Reset status to draft, clear admin notes, generate new code, duplicate assets (mark as reused).
     */
    public function duplicateCampaign(int $campaignId, int $userId): ?Campaign
    {
        $original = Campaign::findOne($campaignId);
        if (!$original) {
            return null;
        }

        $db = Yii::$app->db;
        $transaction = $db->beginTransaction();

        try {
            $duplicate = new Campaign();
            $duplicate->attributes = $original->attributes;
            $duplicate->id = null;
            $duplicate->isNewRecord = true;
            
            // Generate new code and reset workflow fields
            $duplicate->campaign_code = $this->generateCampaignCode(
                $original->company->name,
                $original->advertiser,
                $original->brand,
                $original->campaign_type
            );
            $duplicate->status = Campaign::STATUS_DRAFT;
            $duplicate->admin_notes = null;
            $duplicate->is_duplicate_of = $original->id;
            $duplicate->created_by = $userId;

            if (!$duplicate->save()) {
                throw new Exception("Failed to save duplicated campaign: " . json_encode($duplicate->getErrors()));
            }

            // Duplicate assets as reference/reuse
            foreach ($original->assets as $asset) {
                $newAsset = new CampaignAsset();
                $newAsset->campaign_id = $duplicate->id;
                $newAsset->asset_type_config_id = $asset->asset_type_config_id;
                $newAsset->file_path = $asset->file_path;
                $newAsset->original_filename = $asset->original_filename;
                $newAsset->mime_type = $asset->mime_type;
                $newAsset->file_size = $asset->file_size;
                $newAsset->width = $asset->width;
                $newAsset->height = $asset->height;
                $newAsset->target_url = $asset->target_url;
                $newAsset->utm_parameters = $asset->utm_parameters;
                // Mark reused link pointing to original asset (or original reused if chained)
                $newAsset->reused_from_asset_id = $asset->reused_from_asset_id ?: $asset->id;
                $newAsset->sort_order = $asset->sort_order;

                if (!$newAsset->save()) {
                    throw new Exception("Failed to duplicate asset record: " . json_encode($newAsset->getErrors()));
                }
            }

            $transaction->commit();
            return $duplicate;
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Error duplicating campaign: " . $e->getMessage(), __METHOD__);
            return null;
        }
    }

    /**
     * Initializes default checklist items for campaign processing.
     */
    private function initializeChecklist(Campaign $campaign): void
    {
        $items = [
            'Verify dimensions are 100% correct',
            'Verify click-through destination URL is working',
            'Check file size constraints are satisfied',
            'Validate UTM tracking parameter integration',
            'Confirm inventory availability in Google Ad Manager'
        ];

        foreach ($items as $idx => $label) {
            $checkItem = new ProcessingChecklistItem();
            $checkItem->campaign_id = $campaign->id;
            $checkItem->label = $label;
            $checkItem->is_checked = 0;
            $checkItem->sort_order = $idx;
            $checkItem->save(false);
        }
    }

    /**
     * Helper to slugify and truncate strings for clean codes.
     */
    private function slugify(string $text, int $limit): string
    {
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = trim($text, '-');
        $text = preg_replace('~-+~', '-', $text);
        $text = strtolower($text);
        
        if (empty($text)) {
            return 'n-a';
        }

        $text = str_replace('-', '', $text);
        return substr($text, 0, $limit);
    }
}
