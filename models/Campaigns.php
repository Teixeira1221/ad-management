<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "campaigns".
 *
 * @property int $id
 * @property int $company_id
 * @property int|null $created_by
 * @property string $name
 * @property string|null $campaign_code
 * @property string $type
 * @property string|null $status
 * @property string $start_date
 * @property string $end_date
 * @property string|null $default_target_url
 * @property int|null $use_single_url
 * @property string|null $admin_notes
 * @property string|null $rejection_reason
 * @property string|null $gam_order_id
 * @property string|null $gam_order_name
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property CampaignAssets[] $campaignAssets
 * @property CampaignStatusHistory[] $campaignStatusHistories
 * @property Companies $company
 * @property Users $createdBy
 * @property LineItems[] $lineItems
 * @property Notifications[] $notifications
 */
class Campaigns extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const TYPE_MR = 'MR';
    const TYPE_LB = 'LB';
    const TYPE_NL = 'NL';
    const TYPE_HL = 'HL';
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
        return 'campaigns';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['created_by', 'campaign_code', 'default_target_url', 'admin_notes', 'rejection_reason', 'gam_order_id', 'gam_order_name'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 'draft'],
            [['use_single_url'], 'default', 'value' => 1],
            [['company_id', 'name', 'type', 'start_date', 'end_date'], 'required'],
            [['company_id', 'created_by', 'use_single_url'], 'integer'],
            [['type', 'status', 'admin_notes', 'rejection_reason'], 'string'],
            [['start_date', 'end_date', 'created_at', 'updated_at'], 'safe'],
            [['name', 'gam_order_name'], 'string', 'max' => 255],
            [['campaign_code', 'gam_order_id'], 'string', 'max' => 100],
            [['default_target_url'], 'string', 'max' => 2083],
            ['type', 'in', 'range' => array_keys(self::optsType())],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
            [['campaign_code'], 'unique'],
            [['company_id'], 'exist', 'skipOnError' => true, 'targetClass' => Companies::class, 'targetAttribute' => ['company_id' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['created_by' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'company_id' => 'Company ID',
            'created_by' => 'Created By',
            'name' => 'Name',
            'campaign_code' => 'Campaign Code',
            'type' => 'Type',
            'status' => 'Status',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'default_target_url' => 'Default Target Url',
            'use_single_url' => 'Use Single Url',
            'admin_notes' => 'Admin Notes',
            'rejection_reason' => 'Rejection Reason',
            'gam_order_id' => 'Gam Order ID',
            'gam_order_name' => 'Gam Order Name',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[CampaignAssets]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCampaignAssets()
    {
        return $this->hasMany(CampaignAssets::class, ['campaign_id' => 'id']);
    }

    /**
     * Gets query for [[CampaignStatusHistories]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCampaignStatusHistories()
    {
        return $this->hasMany(CampaignStatusHistory::class, ['campaign_id' => 'id']);
    }

    /**
     * Gets query for [[Company]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCompany()
    {
        return $this->hasOne(Companies::class, ['id' => 'company_id']);
    }

    /**
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(Users::class, ['id' => 'created_by']);
    }

    /**
     * Gets query for [[LineItems]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLineItems()
    {
        return $this->hasMany(LineItems::class, ['campaign_id' => 'id']);
    }

    /**
     * Gets query for [[Notifications]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNotifications()
    {
        return $this->hasMany(Notifications::class, ['campaign_id' => 'id']);
    }


    /**
     * column type ENUM value labels
     * @return string[]
     */
    public static function optsType()
    {
        return [
            self::TYPE_MR => 'MR',
            self::TYPE_LB => 'LB',
            self::TYPE_NL => 'NL',
            self::TYPE_HL => 'HL',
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
    public function displayType()
    {
        return self::optsType()[$this->type];
    }

    /**
     * @return bool
     */
    public function isTypeMr()
    {
        return $this->type === self::TYPE_MR;
    }

    public function setTypeToMr()
    {
        $this->type = self::TYPE_MR;
    }

    /**
     * @return bool
     */
    public function isTypeLb()
    {
        return $this->type === self::TYPE_LB;
    }

    public function setTypeToLb()
    {
        $this->type = self::TYPE_LB;
    }

    /**
     * @return bool
     */
    public function isTypeNl()
    {
        return $this->type === self::TYPE_NL;
    }

    public function setTypeToNl()
    {
        $this->type = self::TYPE_NL;
    }

    /**
     * @return bool
     */
    public function isTypeHl()
    {
        return $this->type === self::TYPE_HL;
    }

    public function setTypeToHl()
    {
        $this->type = self::TYPE_HL;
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
