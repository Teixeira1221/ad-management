<?php

namespace common\models;

use yii\db\ActiveRecord;

/**
 * AssetUploadLog model.
 *
 * @property int $id
 * @property int $campaign_id
 * @property int $uploaded_by
 * @property string $original_filename
 * @property string|null $mime_type
 * @property int|null $file_size
 * @property string $status
 * @property string|null $error_message
 * @property string $created_at
 *
 * @property Campaign $campaign
 * @property User $uploader
 */
class AssetUploadLog extends ActiveRecord
{
    public const STATUS_SUCCESS = 'success';
    public const STATUS_FAILED  = 'failed';

    public static function tableName(): string
    {
        return '{{%asset_upload_log}}';
    }

    public function rules(): array
    {
        return [
            [['campaign_id', 'uploaded_by', 'original_filename'], 'required'],
            [['campaign_id', 'uploaded_by', 'file_size'], 'integer'],
            [['original_filename'], 'string', 'max' => 255],
            [['mime_type'], 'string', 'max' => 100],
            [['status'], 'string', 'max' => 20],
            [['status'], 'in', 'range' => [self::STATUS_SUCCESS, self::STATUS_FAILED]],
            [['status'], 'default', 'value' => self::STATUS_SUCCESS],
            [['error_message'], 'string'],
        ];
    }

    public function getCampaign(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Campaign::class, ['id' => 'campaign_id']);
    }

    public function getUploader(): \yii\db\ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'uploaded_by']);
    }
}
