<?php

namespace common\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * NotificationSetting model.
 *
 * @property int $id
 * @property string $notification_type
 * @property int $is_client_enabled
 * @property int $is_admin_enabled
 * @property array|null $admin_recipients
 * @property int $slack_enabled
 * @property int $teams_enabled
 * @property string $created_at
 * @property string $updated_at
 */
class NotificationSetting extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%notification_settings}}';
    }

    public function behaviors(): array
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'value' => new Expression('NOW()'),
            ],
        ];
    }

    public function rules(): array
    {
        return [
            [['notification_type'], 'required'],
            [['notification_type'], 'string', 'max' => 100],
            [['notification_type'], 'unique'],
            [['is_client_enabled', 'is_admin_enabled', 'slack_enabled', 'teams_enabled'], 'boolean'],
            [['is_client_enabled', 'is_admin_enabled'], 'default', 'value' => 1],
            [['slack_enabled', 'teams_enabled'], 'default', 'value' => 0],
            [['admin_recipients'], 'safe'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id'                => 'ID',
            'notification_type' => 'Notification Type',
            'is_client_enabled' => 'Client Enabled',
            'is_admin_enabled'  => 'Admin Enabled',
            'admin_recipients'  => 'Admin Recipient Emails',
            'slack_enabled'     => 'Slack Webhook Enabled',
            'teams_enabled'     => 'Teams Webhook Enabled',
        ];
    }

    /**
     * Decode admin recipients list.
     */
    public function getAdminRecipientsList(): array
    {
        if (is_string($this->admin_recipients)) {
            return json_decode($this->admin_recipients, true) ?: [];
        }
        return $this->admin_recipients ?: [];
    }
}
