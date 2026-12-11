<?php

namespace frontend\models;

use Yii;
use yii\base\Model;
use common\models\User;
use common\models\Company;

/**
 * SignupForm handles client company registration signups.
 */
class SignupForm extends Model
{
    // Company properties
    public $company_name;
    public $company_tax_id;
    public $company_address;
    public $company_phone;

    // User properties
    public $username;
    public $email;
    public $password;
    public $password_confirm;
    public $agree_terms;

    public function rules(): array
    {
        return [
            // Trim inputs to prevent accidental spaces or injection attempts
            [['company_name', 'company_tax_id', 'company_address', 'company_phone', 'username', 'email'], 'filter', 'filter' => 'trim'],

            // Company Rules
            [['company_name'], 'required'],
            [['company_name'], 'string', 'max' => 255],
            [['company_tax_id'], 'string', 'max' => 50],
            [['company_address'], 'string'],
            [['company_phone'], 'string', 'max' => 20],

            // User Rules
            [['username', 'email', 'password', 'password_confirm'], 'required'],
            [['username', 'email'], 'string', 'max' => 255],
            [['username'], 'unique', 'targetClass' => User::class, 'message' => 'This username has already been taken.'],
            [['email'], 'email'],
            [['email'], 'unique', 'targetClass' => User::class, 'message' => 'This email address has already been taken.'],
            
            [['password'], 'string', 'min' => 8],
            [['password_confirm'], 'compare', 'compareAttribute' => 'password', 'message' => "Passwords don't match."],

            // Terms
            [['agree_terms'], 'required', 'requiredValue' => 1, 'message' => 'You must agree to the terms and conditions.'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'company_name'     => 'Company Name',
            'company_tax_id'   => 'Tax ID / Corporate Registry',
            'company_address'  => 'Business Address',
            'company_phone'    => 'Business Phone Number',
            'username'         => 'Desired Username',
            'email'            => 'Professional Email Address',
            'password'         => 'Password (min. 8 characters)',
            'password_confirm' => 'Confirm Password',
            'agree_terms'      => 'I agree to the terms of service and client policies.',
        ];
    }

    /**
     * Registers a client and company.
     */
    public function signup(): bool
    {
        if (!$this->validate()) {
            return false;
        }

        $companyData = [
            'name' => $this->company_name,
            'tax_id' => $this->company_tax_id,
            'address' => $this->company_address,
            'phone' => $this->company_phone,
        ];

        $userData = [
            'username' => $this->username,
            'email' => $this->email,
            'password' => $this->password,
        ];

        return Yii::$app->userService->registerClient($companyData, $userData);
    }
}
