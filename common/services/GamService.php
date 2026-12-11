<?php

namespace common\services;

use Yii;
use common\models\Campaign;
use common\models\LineItem;
use common\models\CampaignAsset;
use yii\base\Exception;

/**
 * GamService integrates with Google Ad Manager API.
 * Phase 2 - currently stubbed to handle local database line item tracking.
 */
class GamService
{
    /**
     * Stubs Google Ad Manager Line Item generation.
     * Simulates background queue sync.
     *
     * @param int $campaignId
     * @return bool
     */
    public function syncCampaignLineItems(int $campaignId): bool
    {
        $campaign = Campaign::findOne($campaignId);
        if (!$campaign) {
            Yii::error("Campaign {$campaignId} not found for GAM sync.", __METHOD__);
            return false;
        }

        // Generate line items for each asset defined
        $assets = $campaign->assets;
        if (empty($assets)) {
            Yii::warning("Campaign {$campaignId} has no assets to sync to GAM.", __METHOD__);
            return false;
        }

        foreach ($assets as $asset) {
            $lineItem = LineItem::findOne([
                'campaign_id' => $campaignId,
                'name' => "GAM-LI-{$campaign->campaign_code}-{$asset->assetTypeConfig->asset_label}"
            ]);

            if (!$lineItem) {
                $lineItem = new LineItem();
                $lineItem->campaign_id = $campaignId;
                $lineItem->name = "GAM-LI-{$campaign->campaign_code}-{$asset->assetTypeConfig->asset_label}";
            }

            // If already synced, don't overwrite
            if ($lineItem->status === LineItem::STATUS_SYNCED) {
                continue;
            }

            $lineItem->status = LineItem::STATUS_PENDING;
            
            if ($lineItem->save()) {
                // Simulate queue background execution or perform synchronous sync stub
                $this->simulateSync($lineItem);
            }
        }

        return true;
    }

    /**
     * Simulates synchronization with Google Ad Manager API.
     */
    private function simulateSync(LineItem $lineItem): void
    {
        // Simulate a minor API delay
        // In real-world, this would run in a Queue background task.
        try {
            // Success 95% of times
            if (rand(1, 100) <= 95) {
                $lineItem->gam_line_item_id = 'GAM-ID-' . rand(10000000, 99999999);
                $lineItem->status = LineItem::STATUS_SYNCED;
                $lineItem->synced_at = date('Y-m-d H:i:s');
                $lineItem->error_message = null;
            } else {
                $lineItem->status = LineItem::STATUS_ERROR;
                $lineItem->error_message = 'Google Ad Manager API connection timeout. Code 504.';
            }
            $lineItem->save(false);
        } catch (\Exception $e) {
            Yii::error("GAM Sync simulation failed: " . $e->getMessage(), __METHOD__);
        }
    }
}
