<?php

namespace common\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * Campaign model.
 *
 * @property int $id
 * @property int $company_id
 * @property int $created_by
 * @property string $campaign_code
 * @property string $name
 * @property string $campaign_type
 * @property string $advertiser
 * @property string $brand
 * @property string $start_date
 * @property string $end_date
 * @property string $status
 * @property string|null $admin_notes
 * @property int|null $is_duplicate_of
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Company $company
 * @property User $creator
 * @property CampaignAsset[] $assets
 * @property CampaignStatusHistory[] $statusHistory
 * @property ProcessingChecklistItem[] $checklistItems
 * @property LineItem[] $lineItems
 */
class Campaign extends ActiveRecord
{
    // Campaign types
    public const TYPE_MR = 'MR'; // Medium Rectangle
    public const TYPE_LB = 'LB'; // Leaderboard
    public const TYPE_NL = 'NL'; // Newsletter
    public const TYPE_HL = 'HL'; // Half Page

    // Status state machine
    public const STATUS_DRAFT             = 'draft';
    public const STATUS_SUBMITTED         = 'submitted';
    public const STATUS_IN_REVIEW         = 'in_review';
    public const STATUS_APPROVED          = 'approved';
    public const STATUS_CHANGES_REQUESTED = 'changes_requested';
    public const STATUS_LIVE              = 'live';
    public const STATUS_PAUSED            = 'paused';
    public const STATUS_COMPLETED         = 'completed';
    public const STATUS_EXPIRED           = 'expired';
    public const STATUS_CANCELLED         = 'cancelled';
    public const STATUS_REJECTED          = 'rejected';
    public const STATUS_ARCHIVED          = 'archived';

    public static function tableName(): string
    {
        return '{{%campaigns}}';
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
            [['name', 'advertiser', 'brand', 'campaign_code', 'campaign_type'], 'trim'],
            [['company_id', 'created_by', 'campaign_code', 'name', 'campaign_type', 'advertiser', 'brand', 'start_date', 'end_date'], 'required'],
            [['company_id', 'created_by', 'is_duplicate_of'], 'integer'],
            [['campaign_code'], 'string', 'max' => 50],
            [['campaign_code'], 'unique'],
            [['name', 'advertiser', 'brand'], 'string', 'max' => 255],
            [['campaign_type'], 'string', 'max' => 10],
            [['campaign_type'], 'in', 'range' => self::getTypeList()],
            [['status'], 'string', 'max' => 30],
            [['status'], 'in', 'range' => self::getStatusList()],
            [['status'], 'default', 'value' => self::STATUS_DRAFT],
            [['admin_notes'], 'string'],
            [['start_date', 'end_date'], 'date', 'format' => 'php:Y-m-d'],
            [['end_date'], 'compare', 'compareAttribute' => 'start_date', 'operator' => '>=',
                'message' => 'End date must be on or after the start date.'],
            [['company_id'], 'exist', 'targetClass' => Company::class, 'targetAttribute' => 'id'],
            [['created_by'], 'exist', 'targetClass' => User::class, 'targetAttribute' => 'id'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id'              => 'ID',
            'company_id'      => 'Company',
            'created_by'      => 'Created By',
            'campaign_code'   => 'Campaign Code',
            'name'            => 'Campaign Name',
            'campaign_type'   => 'Type',
            'advertiser'      => 'Advertiser',
            'brand'           => 'Brand',
            'start_date'      => 'Start Date',
            'end_date'        => 'End Date',
            'status'          => 'Status',
            'admin_notes'     => 'Admin Notes',
            'is_duplicate_of' => 'Duplicated From',
            'created_at'      => 'Created At',
            'updated_at'      => 'Updated At',
        ];
    }

    // ── Relations ──────────────────────────────────────────

    public function getCompany(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Company::class, ['id' => 'company_id']);
    }

    public function getCreator(): \yii\db\ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    public function getAssets(): \yii\db\ActiveQuery
    {
        return $this->hasMany(CampaignAsset::class, ['campaign_id' => 'id'])->orderBy(['sort_order' => SORT_ASC]);
    }

    public function getStatusHistory(): \yii\db\ActiveQuery
    {
        return $this->hasMany(CampaignStatusHistory::class, ['campaign_id' => 'id'])->orderBy(['created_at' => SORT_DESC]);
    }

    public function getChecklistItems(): \yii\db\ActiveQuery
    {
        return $this->hasMany(ProcessingChecklistItem::class, ['campaign_id' => 'id'])->orderBy(['sort_order' => SORT_ASC]);
    }

    public function getLineItems(): \yii\db\ActiveQuery
    {
        return $this->hasMany(LineItem::class, ['campaign_id' => 'id']);
    }

    public function getOriginalCampaign(): \yii\db\ActiveQuery
    {
        return $this->hasOne(self::class, ['id' => 'is_duplicate_of']);
    }

    public function getUploadLogs(): \yii\db\ActiveQuery
    {
        return $this->hasMany(AssetUploadLog::class, ['campaign_id' => 'id'])->orderBy(['created_at' => SORT_DESC]);
    }

    // ── Type & Status helpers ──────────────────────────────

    public static function getTypeList(): array
    {
        return [self::TYPE_MR, self::TYPE_LB, self::TYPE_NL, self::TYPE_HL];
    }

    public static function getTypeLabels(): array
    {
        return [
            self::TYPE_MR => 'Medium Rectangle',
            self::TYPE_LB => 'Leaderboard',
            self::TYPE_NL => 'Newsletter',
            self::TYPE_HL => 'Half Page',
        ];
    }

    public function getTypeLabel(): string
    {
        return self::getTypeLabels()[$this->campaign_type] ?? $this->campaign_type;
    }

    public static function getStatusList(): array
    {
        return [
            self::STATUS_DRAFT,
            self::STATUS_SUBMITTED,
            self::STATUS_IN_REVIEW,
            self::STATUS_APPROVED,
            self::STATUS_CHANGES_REQUESTED,
            self::STATUS_LIVE,
            self::STATUS_PAUSED,
            self::STATUS_COMPLETED,
            self::STATUS_EXPIRED,
            self::STATUS_CANCELLED,
            self::STATUS_REJECTED,
            self::STATUS_ARCHIVED,
        ];
    }

    public static function getStatusLabels(): array
    {
        return [
            self::STATUS_DRAFT             => 'Draft',
            self::STATUS_SUBMITTED         => 'Submitted',
            self::STATUS_IN_REVIEW         => 'In Review',
            self::STATUS_APPROVED          => 'Approved',
            self::STATUS_CHANGES_REQUESTED => 'Changes Requested',
            self::STATUS_LIVE              => 'Live',
            self::STATUS_PAUSED            => 'Paused',
            self::STATUS_COMPLETED         => 'Completed',
            self::STATUS_EXPIRED           => 'Expired',
            self::STATUS_CANCELLED         => 'Cancelled',
            self::STATUS_REJECTED          => 'Rejected',
            self::STATUS_ARCHIVED          => 'Archived',
        ];
    }

    public function getStatusLabel(): string
    {
        return self::getStatusLabels()[$this->status] ?? $this->status;
    }

    public function getStatusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_DRAFT             => 'bg-secondary',
            self::STATUS_SUBMITTED         => 'bg-primary',
            self::STATUS_IN_REVIEW         => 'bg-info',
            self::STATUS_APPROVED          => 'bg-success',
            self::STATUS_CHANGES_REQUESTED => 'bg-warning text-dark',
            self::STATUS_LIVE              => 'bg-success',
            self::STATUS_PAUSED            => 'bg-warning text-dark',
            self::STATUS_COMPLETED         => 'bg-dark',
            self::STATUS_EXPIRED           => 'bg-danger',
            self::STATUS_CANCELLED         => 'bg-danger',
            self::STATUS_REJECTED          => 'bg-danger',
            self::STATUS_ARCHIVED          => 'bg-dark opacity-75',
            default                        => 'bg-secondary',
        };
    }

    /**
     * Status transition map: current_status => [allowed_next_statuses]
     */
    public static function getAllowedTransitions(): array
    {
        return [
            self::STATUS_DRAFT             => [self::STATUS_SUBMITTED, self::STATUS_CANCELLED],
            self::STATUS_SUBMITTED         => [self::STATUS_IN_REVIEW, self::STATUS_CANCELLED],
            self::STATUS_IN_REVIEW         => [self::STATUS_APPROVED, self::STATUS_CHANGES_REQUESTED, self::STATUS_REJECTED, self::STATUS_CANCELLED],
            self::STATUS_APPROVED          => [self::STATUS_LIVE, self::STATUS_CANCELLED],
            self::STATUS_CHANGES_REQUESTED => [self::STATUS_SUBMITTED, self::STATUS_CANCELLED],
            self::STATUS_LIVE              => [self::STATUS_PAUSED, self::STATUS_COMPLETED, self::STATUS_EXPIRED],
            self::STATUS_PAUSED            => [self::STATUS_LIVE, self::STATUS_COMPLETED, self::STATUS_CANCELLED],
            self::STATUS_COMPLETED         => [],
            self::STATUS_EXPIRED           => [self::STATUS_ARCHIVED],
            self::STATUS_CANCELLED         => [],
            self::STATUS_REJECTED          => [self::STATUS_ARCHIVED],
            self::STATUS_ARCHIVED          => [],
        ];
    }

    public function canTransitionTo(string $newStatus): bool
    {
        $allowed = self::getAllowedTransitions();
        return isset($allowed[$this->status]) && in_array($newStatus, $allowed[$this->status], true);
    }

    public function isEditable(): bool
    {
        return in_array($this->status, [self::STATUS_DRAFT, self::STATUS_CHANGES_REQUESTED], true);
    }
}
