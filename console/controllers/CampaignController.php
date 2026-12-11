<?php

namespace console\controllers;

use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use common\models\Campaign;
use common\models\ExpiryAlertSetting;

/**
 * Campaign console controller to handle daily automated status updates and alerts.
 */
class CampaignController extends Controller
{
    /**
     * Checks all campaigns for expiration and dispatches upcoming expiration alerts.
     * This command should be run once daily via cron task.
     */
    public function actionCheckExpiry(): int
    {
        $today = date('Y-m-d');
        $this->stdout("Starting campaign expiry checks for date: {$today}...\n");

        // 1. Process Expired Campaigns
        $activeCampaigns = Campaign::find()
            ->where(['in', 'status', [Campaign::STATUS_APPROVED, Campaign::STATUS_LIVE, Campaign::STATUS_PAUSED]])
            ->all();

        $expiredCount = 0;
        foreach ($activeCampaigns as $campaign) {
            if ($campaign->end_date < $today) {
                $this->stdout("Campaign '{$campaign->name}' (Code: {$campaign->campaign_code}) has ended on {$campaign->end_date}. Expirating...\n");
                
                // Transition status to expired (actor: system user 0/null)
                $success = Yii::$app->campaignService->transitionStatus(
                    $campaign,
                    Campaign::STATUS_EXPIRED,
                    'Campaign reached its scheduled end flight date.',
                    0 // System user ID
                );

                if ($success) {
                    $expiredCount++;
                } else {
                    $this->stderr("Failed to transition campaign {$campaign->id} to expired.\n");
                }
            }
        }
        $this->stdout("Processed {$expiredCount} newly expired campaigns.\n");

        // 2. Dispatch Expiry Alert Settings (Days Before Alert Notifications)
        $alertSettings = ExpiryAlertSetting::findAll(['is_active' => 1]);
        foreach ($alertSettings as $setting) {
            $days = $setting->days_before;
            $targetDate = date('Y-m-d', strtotime("+{$days} days"));
            $this->stdout("Checking for campaigns ending on {$targetDate} ({$days} days before warning)...\n");

            $endingCampaigns = Campaign::find()
                ->where(['end_date' => $targetDate])
                ->andWhere(['in', 'status', [Campaign::STATUS_APPROVED, Campaign::STATUS_LIVE, Campaign::STATUS_PAUSED]])
                ->all();

            foreach ($endingCampaigns as $campaign) {
                $this->stdout("Sending alert for campaign '{$campaign->name}' (Code: {$campaign->campaign_code})\n");

                $subject = "Warning: Campaign ending in {$days} days";
                $message = "Your campaign '{$campaign->name}' (Code: {$campaign->campaign_code}) is scheduled to end on {$campaign->end_date} ({$days} days from now). Please ensure all final reports are downloaded and renewals are requested if needed.";

                // Send to Client creator
                if ($campaign->creator) {
                    Yii::$app->notificationService->sendNotificationToUser(
                        $campaign->creator->id,
                        $subject,
                        $message,
                        $campaign->id,
                        'campaign_expiry_warning'
                    );
                }

                // Send to configured Admin group
                Yii::$app->notificationService->sendNotificationToAdmins($subject, $message);
            }
        }

        $this->stdout("Campaign expiry checks completed.\n");
        return ExitCode::OK;
    }
}
