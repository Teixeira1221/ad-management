<?php

namespace common\services;

use Yii;
use common\models\Campaign;
use common\models\User;
use common\models\Notification;
use common\models\NotificationSetting;
use yii\helpers\Json;

/**
 * NotificationService handles database notification records, emails via Mailer component,
 * and external webhook notifications (Slack/Teams).
 */
class NotificationService
{
    /**
     * Sends status change notification based on setting toggles.
     */
    public function sendCampaignStatusNotification(Campaign $campaign, string $oldStatus, string $newStatus): void
    {
        $type = 'campaign_' . $newStatus;
        if ($newStatus === Campaign::STATUS_CHANGES_REQUESTED) {
            $type = 'campaign_changes_requested';
        }

        $setting = NotificationSetting::findOne(['notification_type' => $type]);
        $clientEnabled = $setting ? (bool)$setting->is_client_enabled : true;
        $adminEnabled = $setting ? (bool)$setting->is_admin_enabled : true;

        $subject = "Campaign '{$campaign->name}' status updated to {$newStatus}";
        $body = "The campaign code {$campaign->campaign_code} has been transitioned from '{$oldStatus}' to '{$newStatus}'.\n\nView details: " 
            . Yii::$app->params['frontendUrl'] . "/campaign/view?id=" . $campaign->id;

        // 1. Notify Creator (Client)
        if ($clientEnabled && $campaign->creator) {
            $this->sendNotificationToUser($campaign->creator->id, $subject, $body, $campaign->id, $type);
        }

        // 2. Notify Admins
        if ($adminEnabled) {
            $recipients = $setting ? $setting->getAdminRecipientsList() : ['admin@example.com'];
            foreach ($recipients as $email) {
                $this->sendEmail($email, $subject, $body);
            }

            // Database notifications for admins
            $admins = User::find()->where(['role' => [User::ROLE_ADMIN, User::ROLE_SUPERADMIN], 'status' => User::STATUS_ACTIVE])->all();
            foreach ($admins as $admin) {
                $this->sendNotificationToUser($admin->id, $subject, $body, $campaign->id, $type);
            }
        }

        // 3. Webhooks (Slack/Teams)
        if ($setting && $setting->slack_enabled) {
            $this->sendSlackNotification($subject . "\n" . $body);
        }
        if ($setting && $setting->teams_enabled) {
            $this->sendTeamsNotification($subject, $body);
        }
    }

    /**
     * Dispatches notification to admin group.
     */
    public function sendNotificationToAdmins(string $title, string $message): void
    {
        $admins = User::find()->where(['role' => [User::ROLE_ADMIN, User::ROLE_SUPERADMIN], 'status' => User::STATUS_ACTIVE])->all();
        foreach ($admins as $admin) {
            $this->sendNotificationToUser($admin->id, $title, $message, null, 'admin_alert');
        }

        // Try to email configured admins
        $setting = NotificationSetting::findOne(['notification_type' => 'user_registered']);
        $recipients = $setting ? $setting->getAdminRecipientsList() : ['admin@example.com'];
        foreach ($recipients as $email) {
            $this->sendEmail($email, $title, $message);
        }
    }

    /**
     * Creates a DB notification for a specific user and optionally triggers email.
     */
    public function sendNotificationToUser(int $userId, string $title, string $message, ?int $campaignId = null, string $type = 'general'): bool
    {
        $user = User::findOne($userId);
        if (!$user) {
            return false;
        }

        $notification = new Notification();
        $notification->user_id = $userId;
        $notification->campaign_id = $campaignId;
        $notification->type = $type;
        $notification->title = $title;
        $notification->message = $message;
        $notification->is_read = 0;

        if ($notification->save()) {
            // Also send direct email to user
            $this->sendEmail($user->email, $title, $message);
            return true;
        }
        return false;
    }

    /**
     * Send direct SMTP email.
     */
    public function sendEmail(string $toEmail, string $subject, string $body): bool
    {
        try {
            return Yii::$app->mailer->compose()
                ->setTo($toEmail)
                ->setFrom([Yii::$app->params['senderEmail'] ?? 'noreply@example.com' => Yii::$app->params['senderName'] ?? 'Ad Asset Portal'])
                ->setSubject($subject)
                ->setTextBody($body)
                ->send();
        } catch (\Exception $e) {
            Yii::error("Email delivery failed to {$toEmail}: " . $e->getMessage(), __METHOD__);
            return false;
        }
    }

    /**
     * Dispatches webhook alert to Slack.
     */
    private function sendSlackNotification(string $message): void
    {
        $url = $_ENV['SLACK_WEBHOOK_URL'] ?? null;
        if (empty($url)) {
            return;
        }

        $this->postWebhook($url, ['text' => $message]);
    }

    /**
     * Dispatches webhook alert to Microsoft Teams.
     */
    private function sendTeamsNotification(string $title, string $message): void
    {
        $url = $_ENV['TEAMS_WEBHOOK_URL'] ?? null;
        if (empty($url)) {
            return;
        }

        $payload = [
            '@type' => 'MessageCard',
            '@context' => 'http://schema.org/extensions',
            'themeColor' => '0076D7',
            'summary' => $title,
            'sections' => [
                [
                    'activityTitle' => $title,
                    'activitySubtitle' => 'Ad Manager Integration Alert',
                    'text' => nl2br($message)
                ]
            ]
        ];

        $this->postWebhook($url, $payload);
    }

    /**
     * Curl post helper.
     */
    private function postWebhook(string $url, array $payload): void
    {
        // Execute background post via curl in php
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, Json::encode($payload));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 3);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
        ]);
        
        // Execute asynchronously - discard output
        curl_exec($ch);
        curl_close($ch);
    }
}
