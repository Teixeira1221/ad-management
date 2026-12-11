<?php

namespace common\models;

use yii\db\ActiveRecord;

/**
 * ExpiryAlertSetting model.
 *
 * @property int $id
 * @property int $days_before
 * @property int $is_active
 * @property string $created_at
 */
class ExpiryAlertSetting extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%expiry_alert_settings}}';
    }

    public function rules(): array
    {
        return [
            [['days_before'], 'required'],
            [['days_before'], 'integer'],
            [['days_before'], 'unique'],
            [['is_active'], 'boolean'],
            [['is_active'], 'default', 'value' => 1],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id'          => 'ID',
            'days_before' => 'Days Before Expiry',
            'is_active'   => 'Active',
        ];
    }
}
