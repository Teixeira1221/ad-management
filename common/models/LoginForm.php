<?php

namespace common\models;

use Yii;
use yii\base\Model;

/**
 * LoginForm is the model behind the login form.
 */
class LoginForm extends Model
{
    public $username;
    public $password;
    public $rememberMe = true;

    private $_user = false;

    public function rules(): array
    {
        return [
            [['username', 'password'], 'trim'],
            [['username', 'password'], 'required'],
            ['rememberMe', 'boolean'],
            ['password', 'validatePassword'],
        ];
    }

    /**
     * Validates login password.
     */
    public function validatePassword($attribute, $params): void
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();
            if (!$user || !$user->validatePassword($this->password)) {
                $this->addError($attribute, 'Incorrect username or password.');
                $this->incrementFailedAttempts();
            }
        }
    }

    /**
     * Authenticates and logs in a user.
     * Enforces rate limiting (5 attempts per 15 minutes based on client IP).
     */
    public function login(): bool
    {
        if ($this->isRateLimited()) {
            $this->addError('username', 'Too many login attempts. Please try again in 15 minutes.');
            return false;
        }

        if ($this->validate()) {
            $user = $this->getUser();
            
            // Check active status
            if ($user->status !== User::STATUS_ACTIVE) {
                $this->addError('username', 'Your account is pending administrator approval.');
                return false;
            }

            // Check if user company is active
            if ($user->company && $user->company->status !== Company::STATUS_ACTIVE) {
                $this->addError('username', 'Your company profile is not active. Current status: ' . strtoupper($user->company->status));
                return false;
            }

            // Save last login time
            $user->last_login_at = date('Y-m-d H:i:s');
            $user->save(false, ['last_login_at']);

            $this->clearFailedAttempts();
            return Yii::$app->user->login($user, $this->rememberMe ? 3600 * 24 * 30 : 0);
        }

        return false;
    }

    /**
     * Finds user by username.
     */
    public function getUser(): ?User
    {
        if ($this->_user === false) {
            $this->_user = User::findOne(['username' => $this->username]);
        }
        return $this->_user;
    }

    // ── Rate Limiting Helpers ──────────────────────────────

    private function getCacheKey(): string
    {
        return 'login_failed_attempts_' . Yii::$app->request->userIP;
    }

    private function isRateLimited(): bool
    {
        $attempts = Yii::$app->cache->get($this->getCacheKey()) ?: 0;
        return $attempts >= 5;
    }

    private function incrementFailedAttempts(): void
    {
        $cache = Yii::$app->cache;
        $key = $this->getCacheKey();
        $attempts = $cache->get($key) ?: 0;
        $cache->set($key, $attempts + 1, 900); // 15 minutes window
    }

    private function clearFailedAttempts(): void
    {
        Yii::$app->cache->delete($this->getCacheKey());
    }
}
