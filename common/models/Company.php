<?php

namespace common\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * Company model.
 *
 * @property int $id
 * @property string $name
 * @property string|null $tax_id
 * @property string|null $address
 * @property string|null $phone
 * @property string $status
 * @property string|null $info_request_message
 * @property string $created_at
 * @property string $updated_at
 *
 * @property User[] $users
 * @property Campaign[] $campaigns
 */
class Company extends ActiveRecord
{
    public const STATUS_PENDING        = 'pending';
    public const STATUS_ACTIVE         = 'active';
    public const STATUS_REJECTED       = 'rejected';
    public const STATUS_INFO_REQUESTED = 'info_requested';

    public static function tableName(): string
    {
        return '{{%companies}}';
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
            [['name', 'tax_id', 'phone', 'address', 'info_request_message'], 'trim'],
            [['name'], 'required'],
            [['name'], 'string', 'max' => 255],
            [['tax_id'], 'string', 'max' => 50],
            [['phone'], 'string', 'max' => 20],
            [['address', 'info_request_message'], 'string'],
            [['status'], 'string', 'max' => 20],
            [['status'], 'in', 'range' => [
                self::STATUS_PENDING,
                self::STATUS_ACTIVE,
                self::STATUS_REJECTED,
                self::STATUS_INFO_REQUESTED,
            ]],
            [['status'], 'default', 'value' => self::STATUS_PENDING],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id'                   => 'ID',
            'name'                 => 'Company Name',
            'tax_id'               => 'Tax ID',
            'address'              => 'Address',
            'phone'                => 'Phone',
            'status'               => 'Status',
            'info_request_message' => 'Information Request Message',
            'created_at'           => 'Created At',
            'updated_at'           => 'Updated At',
        ];
    }

    public function getUsers(): \yii\db\ActiveQuery
    {
        return $this->hasMany(User::class, ['company_id' => 'id']);
    }

    public function getCampaigns(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Campaign::class, ['company_id' => 'id']);
    }

    /**
     * Returns allowed status transitions.
     */
    public static function getAllowedTransitions(): array
    {
        return [
            self::STATUS_PENDING        => [self::STATUS_ACTIVE, self::STATUS_REJECTED, self::STATUS_INFO_REQUESTED],
            self::STATUS_INFO_REQUESTED => [self::STATUS_ACTIVE, self::STATUS_REJECTED, self::STATUS_PENDING],
            self::STATUS_REJECTED       => [self::STATUS_PENDING],
            self::STATUS_ACTIVE         => [self::STATUS_REJECTED],
        ];
    }

    public function canTransitionTo(string $newStatus): bool
    {
        $allowed = self::getAllowedTransitions();
        return isset($allowed[$this->status]) && in_array($newStatus, $allowed[$this->status], true);
    }

    public function getStatusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_ACTIVE         => 'bg-success',
            self::STATUS_PENDING        => 'bg-warning text-dark',
            self::STATUS_REJECTED       => 'bg-danger',
            self::STATUS_INFO_REQUESTED => 'bg-info',
            default                     => 'bg-secondary',
        };
    }
}
