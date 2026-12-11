<?php

namespace common\models;

use yii\db\ActiveRecord;

/**
 * AssetTypeConfig model — defines allowed asset dimensions per campaign type.
 *
 * @property int $id
 * @property string $campaign_type
 * @property string $asset_label
 * @property int $required_width
 * @property int $required_height
 * @property int $max_file_size_kb
 * @property array|null $allowed_mimes
 * @property int $is_required
 * @property int $is_active
 * @property int $sort_order
 * @property string $created_at
 * @property string $updated_at
 */
class AssetTypeConfig extends ActiveRecord
{
    public const DEFAULT_MIMES = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

    public static function tableName(): string
    {
        return '{{%asset_type_config}}';
    }

    public function rules(): array
    {
        return [
            [['campaign_type', 'asset_label', 'required_width', 'required_height'], 'required'],
            [['campaign_type'], 'string', 'max' => 10],
            [['campaign_type'], 'in', 'range' => Campaign::getTypeList()],
            [['asset_label'], 'string', 'max' => 100],
            [['required_width', 'required_height', 'max_file_size_kb', 'sort_order'], 'integer'],
            [['is_required', 'is_active'], 'boolean'],
            [['is_required'], 'default', 'value' => 1],
            [['is_active'], 'default', 'value' => 1],
            [['max_file_size_kb'], 'default', 'value' => 2048],
            [['sort_order'], 'default', 'value' => 0],
            [['allowed_mimes'], 'safe'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id'               => 'ID',
            'campaign_type'    => 'Campaign Type',
            'asset_label'      => 'Asset Label',
            'required_width'   => 'Width (px)',
            'required_height'  => 'Height (px)',
            'max_file_size_kb' => 'Max File Size (KB)',
            'allowed_mimes'    => 'Allowed File Types',
            'is_required'      => 'Required',
            'is_active'        => 'Active',
            'sort_order'       => 'Sort Order',
        ];
    }

    public function getDimensions(): string
    {
        return $this->required_width . '×' . $this->required_height;
    }

    public function getMaxFileSizeFormatted(): string
    {
        if ($this->max_file_size_kb >= 1024) {
            return round($this->max_file_size_kb / 1024, 1) . ' MB';
        }
        return $this->max_file_size_kb . ' KB';
    }

    public function getAllowedMimesList(): array
    {
        if (is_string($this->allowed_mimes)) {
            return json_decode($this->allowed_mimes, true) ?: self::DEFAULT_MIMES;
        }
        return $this->allowed_mimes ?: self::DEFAULT_MIMES;
    }

    /**
     * Find all active configs for a given campaign type, ordered by sort_order.
     */
    public static function findByType(string $campaignType): array
    {
        return static::find()
            ->where(['campaign_type' => $campaignType, 'is_active' => 1])
            ->orderBy(['sort_order' => SORT_ASC])
            ->all();
    }
}
