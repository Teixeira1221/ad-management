<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * User model.
 *
 * @property int $id
 * @property int $company_id
 * @property string $username
 * @property string $email
 * @property string $password_hash
 * @property string $auth_key
 * @property string $role
 * @property int $status
 * @property string|null $password_reset_token
 * @property string|null $verification_token
 * @property string|null $last_login_at
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Company $company
 * @property Campaign[] $campaigns
 */
class User extends ActiveRecord implements IdentityInterface
{
    public const STATUS_DELETED  = 0;
    public const STATUS_PENDING  = 9;
    public const STATUS_ACTIVE   = 10;

    public const ROLE_CLIENT     = 'client';
    public const ROLE_ADMIN      = 'admin';
    public const ROLE_SUPERADMIN = 'superadmin';

    /** @var string Used in registration forms */
    public string $password = '';
    public string $password_confirm = '';

    public static function tableName(): string
    {
        return '{{%users}}';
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
            [['username', 'email'], 'trim'],
            [['company_id', 'username', 'email'], 'required'],
            [['company_id'], 'integer'],
            [['username', 'email'], 'string', 'max' => 255],
            [['username'], 'unique'],
            [['email'], 'unique'],
            [['email'], 'email'],
            [['role'], 'string', 'max' => 20],
            [['role'], 'in', 'range' => [self::ROLE_CLIENT, self::ROLE_ADMIN, self::ROLE_SUPERADMIN]],
            [['role'], 'default', 'value' => self::ROLE_CLIENT],
            [['status'], 'integer'],
            [['status'], 'default', 'value' => self::STATUS_PENDING],
            [['status'], 'in', 'range' => [self::STATUS_DELETED, self::STATUS_PENDING, self::STATUS_ACTIVE]],
            [['company_id'], 'exist', 'targetClass' => Company::class, 'targetAttribute' => 'id'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id'           => 'ID',
            'company_id'   => 'Company',
            'username'     => 'Username',
            'email'        => 'Email',
            'role'         => 'Role',
            'status'       => 'Status',
            'last_login_at' => 'Last Login',
            'created_at'   => 'Created At',
            'updated_at'   => 'Updated At',
        ];
    }

    // ── IdentityInterface ──────────────────────────────────

    public static function findIdentity($id): ?self
    {
        return static::findOne(['id' => $id, 'status' => self::STATUS_ACTIVE]);
    }

    public static function findIdentityByAccessToken($token, $type = null): ?self
    {
        return null; // Not used — session-based auth only
    }

    public function getId(): int
    {
        return $this->getPrimaryKey();
    }

    public function getAuthKey(): string
    {
        return $this->auth_key;
    }

    public function validateAuthKey($authKey): bool
    {
        return $this->getAuthKey() === $authKey;
    }

    // ── Finders ────────────────────────────────────────────

    public static function findByUsername(string $username): ?self
    {
        return static::findOne(['username' => $username, 'status' => self::STATUS_ACTIVE]);
    }

    public static function findByEmail(string $email): ?self
    {
        return static::findOne(['email' => $email, 'status' => self::STATUS_ACTIVE]);
    }

    public static function findByPasswordResetToken(string $token): ?self
    {
        if (!static::isPasswordResetTokenValid($token)) {
            return null;
        }
        return static::findOne([
            'password_reset_token' => $token,
            'status'               => self::STATUS_ACTIVE,
        ]);
    }

    public static function isPasswordResetTokenValid(string $token): bool
    {
        if (empty($token)) {
            return false;
        }
        $timestamp = (int) substr($token, strrpos($token, '_') + 1);
        $expire    = Yii::$app->params['user.passwordResetTokenExpire'] ?? 3600;
        return $timestamp + $expire >= time();
    }

    // ── Password helpers ───────────────────────────────────

    public function validatePassword(string $password): bool
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    public function setPassword(string $password): void
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    public function generateAuthKey(): void
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }

    public function generatePasswordResetToken(): void
    {
        $this->password_reset_token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    public function removePasswordResetToken(): void
    {
        $this->password_reset_token = null;
    }

    public function generateEmailVerificationToken(): void
    {
        $this->verification_token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    // ── Relations ──────────────────────────────────────────

    public function getCompany(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Company::class, ['id' => 'company_id']);
    }

    public function getCampaigns(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Campaign::class, ['created_by' => 'id']);
    }

    // ── Helpers ────────────────────────────────────────────

    public function isAdmin(): bool
    {
        return in_array($this->role, [self::ROLE_ADMIN, self::ROLE_SUPERADMIN], true);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPERADMIN;
    }

    public function isClient(): bool
    {
        return $this->role === self::ROLE_CLIENT;
    }

    public function getStatusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_ACTIVE  => 'Active',
            self::STATUS_PENDING => 'Pending',
            self::STATUS_DELETED => 'Deleted',
            default              => 'Unknown',
        };
    }

    public function getStatusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_ACTIVE  => 'bg-success',
            self::STATUS_PENDING => 'bg-warning text-dark',
            self::STATUS_DELETED => 'bg-danger',
            default              => 'bg-secondary',
        };
    }
}
