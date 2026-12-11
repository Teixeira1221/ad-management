<?php

namespace common\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * LineItem model for GAM Integration (Phase 2).
 *
 * @property int $id
 * @property int $campaign_id
 * @property string $name
 * @property string|null $gam_line_item_id
 * @property string $status
 * @property string|null $error_message
 * @property string|null $synced_at
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Campaign $campaign
 */
class LineItem extends ActiveRecord
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_SYNCED  = 'synced';
    public const STATUS_ERROR   = 'error';

    public static function tableName(): string
    {
        return '{{%line_items}}';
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
            [['campaign_id', 'name'], 'required'],
            [['campaign_id'], 'integer'],
            [['name'], 'string', 'max' => 255],
            [['gam_line_item_id'], 'string', 'max' => 100],
            [['status'], 'string', 'max' => 20],
            [['status'], 'in', 'range' => [self::STATUS_PENDING, self::STATUS_SYNCED, self::STATUS_ERROR]],
            [['status'], 'default', 'value' => self::STATUS_PENDING],
            [['error_message'], 'string'],
            [['synced_at'], 'safe'],
            [['campaign_id'], 'exist', 'targetClass' => Campaign::class, 'targetAttribute' => 'id'],
        ];
    }

    public function getCampaign(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Campaign::class, ['id' => 'campaign_id']);
    }
}
