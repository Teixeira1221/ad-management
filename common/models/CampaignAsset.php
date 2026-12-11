<?php

namespace common\models;

use yii\db\ActiveRecord;

/**
 * CampaignAsset model.
 *
 * @property int $id
 * @property int $campaign_id
 * @property int $asset_type_config_id
 * @property string $file_path
 * @property string $original_filename
 * @property string $mime_type
 * @property int $file_size
 * @property int $width
 * @property int $height
 * @property string|null $target_url
 * @property array|null $utm_parameters
 * @property int|null $reused_from_asset_id
 * @property int $sort_order
 * @property string $created_at
 *
 * @property Campaign $campaign
 * @property AssetTypeConfig $assetTypeConfig
 * @property CampaignAsset|null $reusedFromAsset
 */
class CampaignAsset extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%campaign_assets}}';
    }

    public function rules(): array
    {
        return [
            [['campaign_id', 'asset_type_config_id', 'file_path', 'original_filename', 'mime_type', 'file_size', 'width', 'height'], 'required'],
            [['campaign_id', 'asset_type_config_id', 'file_size', 'width', 'height', 'reused_from_asset_id', 'sort_order'], 'integer'],
            [['file_path'], 'string', 'max' => 500],
            [['original_filename'], 'string', 'max' => 255],
            [['mime_type'], 'string', 'max' => 100],
            [['target_url'], 'string', 'max' => 2048],
            [['target_url'], 'url', 'defaultScheme' => 'https'],
            [['utm_parameters'], 'safe'],
            [['sort_order'], 'default', 'value' => 0],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id'                   => 'ID',
            'campaign_id'          => 'Campaign',
            'asset_type_config_id' => 'Asset Type',
            'file_path'            => 'File Path',
            'original_filename'    => 'Original Filename',
            'mime_type'            => 'MIME Type',
            'file_size'            => 'File Size',
            'width'                => 'Width',
            'height'               => 'Height',
            'target_url'           => 'Target URL',
            'utm_parameters'       => 'UTM Parameters',
            'reused_from_asset_id' => 'Reused From',
            'sort_order'           => 'Sort Order',
            'created_at'           => 'Created At',
        ];
    }

    public function getCampaign(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Campaign::class, ['id' => 'campaign_id']);
    }

    public function getAssetTypeConfig(): \yii\db\ActiveQuery
    {
        return $this->hasOne(AssetTypeConfig::class, ['id' => 'asset_type_config_id']);
    }

    public function getReusedFromAsset(): \yii\db\ActiveQuery
    {
        return $this->hasOne(self::class, ['id' => 'reused_from_asset_id']);
    }

    public function isReused(): bool
    {
        return $this->reused_from_asset_id !== null;
    }

    public function getFileSizeFormatted(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 2) . ' MB';
        }
        return round($bytes / 1024, 1) . ' KB';
    }

    public function getDimensions(): string
    {
        return $this->width . '×' . $this->height;
    }
}
