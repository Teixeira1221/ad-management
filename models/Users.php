<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * This is the model class for table "users".
 *
 * @property int $id
 * @property int|null $company_id
 * @property string $name
 * @property string $email
 * @property string $password_hash
 * @property string|null $phone
 * @property string|null $role
 * @property string|null $status
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property CampaignStatusHistory[] $campaignStatusHistories
 * @property Campaigns[] $campaigns
 * @property Companies $company
 * @property Notifications[] $notifications
 */
class Users extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const ROLE_CLIENT = 'client';
    const ROLE_ADMIN = 'admin';
    const ROLE_SUPER_ADMIN = 'super_admin';
    const STATUS_ACTIVE = 'active';
    const STATUS_INACTIVE = 'inactive';
    const STATUS_PENDING = 'pending';

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'value' => new Expression('NOW()'),
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'users';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['company_id', 'phone'], 'default', 'value' => null],
            [['role'], 'default', 'value' => 'client'],
            [['status'], 'default', 'value' => 'pending'],
            [['company_id'], 'integer'],
            [['name', 'email', 'password_hash'], 'required'],
            [['role', 'status'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['name', 'email', 'password_hash'], 'string', 'max' => 255],
            [['phone'], 'string', 'max' => 50],
            ['role', 'in', 'range' => array_keys(self::optsRole())],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
            [['email'], 'unique'],
            [['company_id'], 'exist', 'skipOnError' => true, 'targetClass' => Companies::class, 'targetAttribute' => ['company_id' => 'id']],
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
            'name' => 'Name',
            'email' => 'Email',
            'password_hash' => 'Password Hash',
            'phone' => 'Phone',
            'role' => 'Role',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[CampaignStatusHistories]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCampaignStatusHistories()
    {
        return $this->hasMany(CampaignStatusHistory::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[Campaigns]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCampaigns()
    {
        return $this->hasMany(Campaigns::class, ['created_by' => 'id']);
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
     * Gets query for [[Notifications]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNotifications()
    {
        return $this->hasMany(Notifications::class, ['user_id' => 'id']);
    }


    /**
     * column role ENUM value labels
     * @return string[]
     */
    public static function optsRole()
    {
        return [
            self::ROLE_CLIENT => 'client',
            self::ROLE_ADMIN => 'admin',
            self::ROLE_SUPER_ADMIN => 'super_admin',
        ];
    }

    /**
     * column status ENUM value labels
     * @return string[]
     */
    public static function optsStatus()
    {
        return [
            self::STATUS_ACTIVE => 'active',
            self::STATUS_INACTIVE => 'inactive',
            self::STATUS_PENDING => 'pending',
        ];
    }

    /**
     * @return string
     */
    public function displayRole()
    {
        return self::optsRole()[$this->role];
    }

    /**
     * @return bool
     */
    public function isRoleClient()
    {
        return $this->role === self::ROLE_CLIENT;
    }

    public function setRoleToClient()
    {
        $this->role = self::ROLE_CLIENT;
    }

    /**
     * @return bool
     */
    public function isRoleAdmin()
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function setRoleToAdmin()
    {
        $this->role = self::ROLE_ADMIN;
    }

    /**
     * @return bool
     */
    public function isRoleSuperadmin()
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    public function setRoleToSuperadmin()
    {
        $this->role = self::ROLE_SUPER_ADMIN;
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
    public function isStatusActive()
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function setStatusToActive()
    {
        $this->status = self::STATUS_ACTIVE;
    }

    /**
     * @return bool
     */
    public function isStatusInactive()
    {
        return $this->status === self::STATUS_INACTIVE;
    }

    public function setStatusToInactive()
    {
        $this->status = self::STATUS_INACTIVE;
    }

    /**
     * @return bool
     */
    public function isStatusPending()
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function setStatusToPending()
    {
        $this->status = self::STATUS_PENDING;
    }
}
