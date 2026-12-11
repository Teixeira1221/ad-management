<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "campaign_assets".
 *
 * @property int $id
 * @property int $campaign_id
 * @property string $asset_type
 * @property string|null $label
 * @property int $width
 * @property int $height
 * @property string $file_path
 * @property string|null $original_filename
 * @property int $file_size
 * @property string $mime_type
 * @property string $target_url
 * @property string|null $status
 * @property string|null $gam_creative_id
 * @property string|null $gam_creative_name
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property Campaigns $campaign
 */
class CampaignAssets extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const ASSET_TYPE_MR = 'MR';
    const ASSET_TYPE_LB = 'LB';
    const ASSET_TYPE_NL = 'NL';
    const ASSET_TYPE_HL = 'HL';
    const STATUS_DRAFT = 'draft';
    const STATUS_SUBMITTED = 'submitted';
    const STATUS_IN_REVIEW = 'in_review';
    const STATUS_CHANGES_REQUESTED = 'changes_requested';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';
    const STATUS_PROCESSED = 'processed';
    const STATUS_EXPIRED = 'expired';
    const STATUS_ARCHIVED = 'archived';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'campaign_assets';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['label', 'original_filename', 'gam_creative_id', 'gam_creative_name'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 'draft'],
            [['campaign_id', 'asset_type', 'width', 'height', 'file_path', 'file_size', 'mime_type', 'target_url'], 'required'],
            [['campaign_id', 'width', 'height', 'file_size'], 'integer'],
            [['asset_type', 'status'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['label', 'original_filename', 'gam_creative_name'], 'string', 'max' => 255],
            [['file_path'], 'string', 'max' => 500],
            [['mime_type'], 'string', 'max' => 50],
            [['target_url'], 'string', 'max' => 2083],
            [['gam_creative_id'], 'string', 'max' => 100],
            ['asset_type', 'in', 'range' => array_keys(self::optsAssetType())],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
            [['campaign_id'], 'exist', 'skipOnError' => true, 'targetClass' => Campaigns::class, 'targetAttribute' => ['campaign_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'campaign_id' => 'Campaign ID',
            'asset_type' => 'Asset Type',
            'label' => 'Label',
            'width' => 'Width',
            'height' => 'Height',
            'file_path' => 'File Path',
            'original_filename' => 'Original Filename',
            'file_size' => 'File Size',
            'mime_type' => 'Mime Type',
            'target_url' => 'Target Url',
            'status' => 'Status',
            'gam_creative_id' => 'Gam Creative ID',
            'gam_creative_name' => 'Gam Creative Name',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Campaign]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCampaign()
    {
        return $this->hasOne(Campaigns::class, ['id' => 'campaign_id']);
    }


    /**
     * column asset_type ENUM value labels
     * @return string[]
     */
    public static function optsAssetType()
    {
        return [
            self::ASSET_TYPE_MR => 'MR',
            self::ASSET_TYPE_LB => 'LB',
            self::ASSET_TYPE_NL => 'NL',
            self::ASSET_TYPE_HL => 'HL',
        ];
    }

    /**
     * column status ENUM value labels
     * @return string[]
     */
    public static function optsStatus()
    {
        return [
            self::STATUS_DRAFT => 'draft',
            self::STATUS_SUBMITTED => 'submitted',
            self::STATUS_IN_REVIEW => 'in_review',
            self::STATUS_CHANGES_REQUESTED => 'changes_requested',
            self::STATUS_APPROVED => 'approved',
            self::STATUS_REJECTED => 'rejected',
            self::STATUS_PROCESSED => 'processed',
            self::STATUS_EXPIRED => 'expired',
            self::STATUS_ARCHIVED => 'archived',
        ];
    }

    /**
     * @return string
     */
    public function displayAssetType()
    {
        return self::optsAssetType()[$this->asset_type];
    }

    /**
     * @return bool
     */
    public function isAssetTypeMr()
    {
        return $this->asset_type === self::ASSET_TYPE_MR;
    }

    public function setAssetTypeToMr()
    {
        $this->asset_type = self::ASSET_TYPE_MR;
    }

    /**
     * @return bool
     */
    public function isAssetTypeLb()
    {
        return $this->asset_type === self::ASSET_TYPE_LB;
    }

    public function setAssetTypeToLb()
    {
        $this->asset_type = self::ASSET_TYPE_LB;
    }

    /**
     * @return bool
     */
    public function isAssetTypeNl()
    {
        return $this->asset_type === self::ASSET_TYPE_NL;
    }

    public function setAssetTypeToNl()
    {
        $this->asset_type = self::ASSET_TYPE_NL;
    }

    /**
     * @return bool
     */
    public function isAssetTypeHl()
    {
        return $this->asset_type === self::ASSET_TYPE_HL;
    }

    public function setAssetTypeToHl()
    {
        $this->asset_type = self::ASSET_TYPE_HL;
    }

    /**
     * @return string
     */
    public function displayStatus()
    {
        return self::optsStatus()[$this->status];
    }

    /**
     * @return bool
     */
    public function isStatusDraft()
    {
        return $this->status === self::STATUS_DRAFT;
    }

    public function setStatusToDraft()
    {
        $this->status = self::STATUS_DRAFT;
    }

    /**
     * @return bool
     */
    public function isStatusSubmitted()
    {
        return $this->status === self::STATUS_SUBMITTED;
    }

    public function setStatusToSubmitted()
    {
        $this->status = self::STATUS_SUBMITTED;
    }

    /**
     * @return bool
     */
    public function isStatusInreview()
    {
        return $this->status === self::STATUS_IN_REVIEW;
    }

    public function setStatusToInreview()
    {
        $this->status = self::STATUS_IN_REVIEW;
    }

    /**
     * @return bool
     */
    public function isStatusChangesrequested()
    {
        return $this->status === self::STATUS_CHANGES_REQUESTED;
    }

    public function setStatusToChangesrequested()
    {
        $this->status = self::STATUS_CHANGES_REQUESTED;
    }

    /**
     * @return bool
     */
    public function isStatusApproved()
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function setStatusToApproved()
    {
        $this->status = self::STATUS_APPROVED;
    }

    /**
     * @return bool
     */
    public function isStatusRejected()
    {
        return $this->status === self::STATUS_REJECTED;
    }

    public function setStatusToRejected()
    {
        $this->status = self::STATUS_REJECTED;
    }

    /**
     * @return bool
     */
    public function isStatusProcessed()
    {
        return $this->status === self::STATUS_PROCESSED;
    }

    public function setStatusToProcessed()
    {
        $this->status = self::STATUS_PROCESSED;
    }

    /**
     * @return bool
     */
    public function isStatusExpired()
    {
        return $this->status === self::STATUS_EXPIRED;
    }

    public function setStatusToExpired()
    {
        $this->status = self::STATUS_EXPIRED;
    }

    /**
     * @return bool
     */
    public function isStatusArchived()
    {
        return $this->status === self::STATUS_ARCHIVED;
    }

    public function setStatusToArchived()
    {
        $this->status = self::STATUS_ARCHIVED;
    }
}
