<?php

namespace common\models;

use yii\db\ActiveRecord;

/**
 * Notification model.
 *
 * @property int $id
 * @property int $user_id
 * @property int|null $campaign_id
 * @property string $type
 * @property string $title
 * @property string $message
 * @property int $is_read
 * @property string $created_at
 *
 * @property User $user
 * @property Campaign|null $campaign
 */
class Notification extends ActiveRecord
{
    public const TYPE_CAMPAIGN_SUBMITTED  = 'campaign_submitted';
    public const TYPE_CAMPAIGN_APPROVED   = 'campaign_approved';
    public const TYPE_CAMPAIGN_REJECTED   = 'campaign_changes_requested';
    public const TYPE_CAMPAIGN_LIVE       = 'campaign_live';
    public const TYPE_CAMPAIGN_EXPIRED    = 'campaign_expired';
    public const TYPE_USER_REGISTERED     = 'user_registered';
    public const TYPE_USER_APPROVED       = 'user_approved';
    public const TYPE_INFO_REQUESTED      = 'info_requested';

    public static function tableName(): string
    {
        return '{{%notifications}}';
    }

    public function rules(): array
    {
        return [
            [['user_id', 'type', 'title', 'message'], 'required'],
            [['user_id', 'campaign_id'], 'integer'],
            [['type'], 'string', 'max' => 50],
            [['title'], 'string', 'max' => 255],
            [['message'], 'string'],
            [['is_read'], 'boolean'],
            [['is_read'], 'default', 'value' => 0],
        ];
    }

    public function getUser(): \yii\db\ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getCampaign(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Campaign::class, ['id' => 'campaign_id']);
    }

    public function markAsRead(): bool
    {
        $this->is_read = 1;
        return $this->save(false, ['is_read']);
    }

    public static function getUnreadCount(int $userId): int
    {
        return static::find()->where(['user_id' => $userId, 'is_read' => 0])->count();
    }
}
