<?php

namespace common\models;

use yii\db\ActiveRecord;

/**
 * CampaignStatusHistory model.
 *
 * @property int $id
 * @property int $campaign_id
 * @property int $changed_by
 * @property string|null $from_status
 * @property string $to_status
 * @property string|null $note
 * @property string $created_at
 *
 * @property Campaign $campaign
 * @property User $changedByUser
 */
class CampaignStatusHistory extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%campaign_status_history}}';
    }

    public function rules(): array
    {
        return [
            [['campaign_id', 'changed_by', 'to_status'], 'required'],
            [['campaign_id', 'changed_by'], 'integer'],
            [['from_status', 'to_status'], 'string', 'max' => 30],
            [['note'], 'string'],
        ];
    }

    public function getCampaign(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Campaign::class, ['id' => 'campaign_id']);
    }

    public function getChangedByUser(): \yii\db\ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'changed_by']);
    }

    public function getFromStatusLabel(): string
    {
        if ($this->from_status === null) {
            return '—';
        }
        return Campaign::getStatusLabels()[$this->from_status] ?? $this->from_status;
    }

    public function getToStatusLabel(): string
    {
        return Campaign::getStatusLabels()[$this->to_status] ?? $this->to_status;
    }
}
