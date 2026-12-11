<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "campaign_status_history".
 *
 * @property int $id
 * @property int $campaign_id
 * @property int|null $user_id
 * @property string $old_status
 * @property string $new_status
 * @property string|null $note
 * @property string|null $created_at
 *
 * @property Campaigns $campaign
 * @property Users $user
 */
class CampaignStatusHistory extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const OLD_STATUS_DRAFT = 'draft';
    const OLD_STATUS_SUBMITTED = 'submitted';
    const OLD_STATUS_IN_REVIEW = 'in_review';
    const OLD_STATUS_CHANGES_REQUESTED = 'changes_requested';
    const OLD_STATUS_APPROVED = 'approved';
    const OLD_STATUS_REJECTED = 'rejected';
    const OLD_STATUS_PROCESSED = 'processed';
    const OLD_STATUS_EXPIRED = 'expired';
    const OLD_STATUS_ARCHIVED = 'archived';
    const NEW_STATUS_DRAFT = 'draft';
    const NEW_STATUS_SUBMITTED = 'submitted';
    const NEW_STATUS_IN_REVIEW = 'in_review';
    const NEW_STATUS_CHANGES_REQUESTED = 'changes_requested';
    const NEW_STATUS_APPROVED = 'approved';
    const NEW_STATUS_REJECTED = 'rejected';
    const NEW_STATUS_PROCESSED = 'processed';
    const NEW_STATUS_EXPIRED = 'expired';
    const NEW_STATUS_ARCHIVED = 'archived';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'campaign_status_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'note'], 'default', 'value' => null],
            [['campaign_id', 'old_status', 'new_status'], 'required'],
            [['campaign_id', 'user_id'], 'integer'],
            [['old_status', 'new_status', 'note'], 'string'],
            [['created_at'], 'safe'],
            ['old_status', 'in', 'range' => array_keys(self::optsOldStatus())],
            ['new_status', 'in', 'range' => array_keys(self::optsNewStatus())],
            [['campaign_id'], 'exist', 'skipOnError' => true, 'targetClass' => Campaigns::class, 'targetAttribute' => ['campaign_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['user_id' => 'id']],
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
            'user_id' => 'User ID',
            'old_status' => 'Old Status',
            'new_status' => 'New Status',
            'note' => 'Note',
            'created_at' => 'Created At',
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
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(Users::class, ['id' => 'user_id']);
    }


    /**
     * column old_status ENUM value labels
     * @return string[]
     */
    public static function optsOldStatus()
    {
        return [
            self::OLD_STATUS_DRAFT => 'draft',
            self::OLD_STATUS_SUBMITTED => 'submitted',
            self::OLD_STATUS_IN_REVIEW => 'in_review',
            self::OLD_STATUS_CHANGES_REQUESTED => 'changes_requested',
            self::OLD_STATUS_APPROVED => 'approved',
            self::OLD_STATUS_REJECTED => 'rejected',
            self::OLD_STATUS_PROCESSED => 'processed',
            self::OLD_STATUS_EXPIRED => 'expired',
            self::OLD_STATUS_ARCHIVED => 'archived',
        ];
    }

    /**
     * column new_status ENUM value labels
     * @return string[]
     */
    public static function optsNewStatus()
    {
        return [
            self::NEW_STATUS_DRAFT => 'draft',
            self::NEW_STATUS_SUBMITTED => 'submitted',
            self::NEW_STATUS_IN_REVIEW => 'in_review',
            self::NEW_STATUS_CHANGES_REQUESTED => 'changes_requested',
            self::NEW_STATUS_APPROVED => 'approved',
            self::NEW_STATUS_REJECTED => 'rejected',
            self::NEW_STATUS_PROCESSED => 'processed',
            self::NEW_STATUS_EXPIRED => 'expired',
            self::NEW_STATUS_ARCHIVED => 'archived',
        ];
    }

    /**
     * @return string
     */
    public function displayOldStatus()
    {
        return self::optsOldStatus()[$this->old_status];
    }

    /**
     * @return bool
     */
    public function isOldStatusDraft()
    {
        return $this->old_status === self::OLD_STATUS_DRAFT;
    }

    public function setOldStatusToDraft()
    {
        $this->old_status = self::OLD_STATUS_DRAFT;
    }

    /**
     * @return bool
     */
    public function isOldStatusSubmitted()
    {
        return $this->old_status === self::OLD_STATUS_SUBMITTED;
    }

    public function setOldStatusToSubmitted()
    {
        $this->old_status = self::OLD_STATUS_SUBMITTED;
    }

    /**
     * @return bool
     */
    public function isOldStatusInreview()
    {
        return $this->old_status === self::OLD_STATUS_IN_REVIEW;
    }

    public function setOldStatusToInreview()
    {
        $this->old_status = self::OLD_STATUS_IN_REVIEW;
    }

    /**
     * @return bool
     */
    public function isOldStatusChangesrequested()
    {
        return $this->old_status === self::OLD_STATUS_CHANGES_REQUESTED;
    }

    public function setOldStatusToChangesrequested()
    {
        $this->old_status = self::OLD_STATUS_CHANGES_REQUESTED;
    }

    /**
     * @return bool
     */
    public function isOldStatusApproved()
    {
        return $this->old_status === self::OLD_STATUS_APPROVED;
    }

    public function setOldStatusToApproved()
    {
        $this->old_status = self::OLD_STATUS_APPROVED;
    }

    /**
     * @return bool
     */
    public function isOldStatusRejected()
    {
        return $this->old_status === self::OLD_STATUS_REJECTED;
    }

    public function setOldStatusToRejected()
    {
        $this->old_status = self::OLD_STATUS_REJECTED;
    }

    /**
     * @return bool
     */
    public function isOldStatusProcessed()
    {
        return $this->old_status === self::OLD_STATUS_PROCESSED;
    }

    public function setOldStatusToProcessed()
    {
        $this->old_status = self::OLD_STATUS_PROCESSED;
    }

    /**
     * @return bool
     */
    public function isOldStatusExpired()
    {
        return $this->old_status === self::OLD_STATUS_EXPIRED;
    }

    public function setOldStatusToExpired()
    {
        $this->old_status = self::OLD_STATUS_EXPIRED;
    }

    /**
     * @return bool
     */
    public function isOldStatusArchived()
    {
        return $this->old_status === self::OLD_STATUS_ARCHIVED;
    }

    public function setOldStatusToArchived()
    {
        $this->old_status = self::OLD_STATUS_ARCHIVED;
    }

    /**
     * @return string
     */
    public function displayNewStatus()
    {
        return self::optsNewStatus()[$this->new_status];
    }

    /**
     * @return bool
     */
    public function isNewStatusDraft()
    {
        return $this->new_status === self::NEW_STATUS_DRAFT;
    }

    public function setNewStatusToDraft()
    {
        $this->new_status = self::NEW_STATUS_DRAFT;
    }

    /**
     * @return bool
     */
    public function isNewStatusSubmitted()
    {
        return $this->new_status === self::NEW_STATUS_SUBMITTED;
    }

    public function setNewStatusToSubmitted()
    {
        $this->new_status = self::NEW_STATUS_SUBMITTED;
    }

    /**
     * @return bool
     */
    public function isNewStatusInreview()
    {
        return $this->new_status === self::NEW_STATUS_IN_REVIEW;
    }

    public function setNewStatusToInreview()
    {
        $this->new_status = self::NEW_STATUS_IN_REVIEW;
    }

    /**
     * @return bool
     */
    public function isNewStatusChangesrequested()
    {
        return $this->new_status === self::NEW_STATUS_CHANGES_REQUESTED;
    }

    public function setNewStatusToChangesrequested()
    {
        $this->new_status = self::NEW_STATUS_CHANGES_REQUESTED;
    }

    /**
     * @return bool
     */
    public function isNewStatusApproved()
    {
        return $this->new_status === self::NEW_STATUS_APPROVED;
    }

    public function setNewStatusToApproved()
    {
        $this->new_status = self::NEW_STATUS_APPROVED;
    }

    /**
     * @return bool
     */
    public function isNewStatusRejected()
    {
        return $this->new_status === self::NEW_STATUS_REJECTED;
    }

    public function setNewStatusToRejected()
    {
        $this->new_status = self::NEW_STATUS_REJECTED;
    }

    /**
     * @return bool
     */
    public function isNewStatusProcessed()
    {
        return $this->new_status === self::NEW_STATUS_PROCESSED;
    }

    public function setNewStatusToProcessed()
    {
        $this->new_status = self::NEW_STATUS_PROCESSED;
    }

    /**
     * @return bool
     */
    public function isNewStatusExpired()
    {
        return $this->new_status === self::NEW_STATUS_EXPIRED;
    }

    public function setNewStatusToExpired()
    {
        $this->new_status = self::NEW_STATUS_EXPIRED;
    }

    /**
     * @return bool
     */
    public function isNewStatusArchived()
    {
        return $this->new_status === self::NEW_STATUS_ARCHIVED;
    }

    public function setNewStatusToArchived()
    {
        $this->new_status = self::NEW_STATUS_ARCHIVED;
    }
}
