<?php

namespace common\models;

use yii\db\ActiveRecord;

/**
 * ProcessingChecklistItem model.
 *
 * @property int $id
 * @property int $campaign_id
 * @property string $label
 * @property int $is_checked
 * @property int|null $checked_by
 * @property string|null $checked_at
 * @property int $sort_order
 * @property string $created_at
 *
 * @property Campaign $campaign
 * @property User|null $checkedByUser
 */
class ProcessingChecklistItem extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%processing_checklist_items}}';
    }

    public function rules(): array
    {
        return [
            [['campaign_id', 'label'], 'required'],
            [['campaign_id', 'checked_by', 'sort_order'], 'integer'],
            [['label'], 'string', 'max' => 255],
            [['is_checked'], 'boolean'],
            [['is_checked'], 'default', 'value' => 0],
            [['checked_at'], 'safe'],
            [['campaign_id'], 'exist', 'targetClass' => Campaign::class, 'targetAttribute' => 'id'],
            [['checked_by'], 'exist', 'targetClass' => User::class, 'targetAttribute' => 'id'],
        ];
    }

    public function getCampaign(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Campaign::class, ['id' => 'campaign_id']);
    }

    public function getCheckedByUser(): \yii\db\ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'checked_by']);
    }
}
