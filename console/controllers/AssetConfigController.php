<?php

namespace console\controllers;

use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use common\models\AssetTypeConfig;
use common\models\NotificationSetting;
use common\models\ExpiryAlertSetting;
use common\models\Company;
use common\models\User;

/**
 * AssetConfig and database seeding controller.
 */
class AssetConfigController extends Controller
{
    /**
     * Seeds the asset type configurations and other application defaults.
     */
    public function actionSeed(): int
    {
        // 1. Seed Asset Type Configurations
        $specs = require Yii::getAlias('@common/config/asset-specs.php');
        $sortOrder = 0;

        foreach ($specs as $campaignType => $config) {
            foreach ($config['assets'] as $asset) {
                $typeConfig = AssetTypeConfig::findOne([
                    'campaign_type' => $campaignType,
                    'asset_label' => $asset['label']
                ]);

                if (!$typeConfig) {
                    $typeConfig = new AssetTypeConfig();
                    $typeConfig->campaign_type = $campaignType;
                    $typeConfig->asset_label = $asset['label'];
                }

                $typeConfig->required_width = $asset['width'];
                $typeConfig->required_height = $asset['height'];
                $typeConfig->max_file_size_kb = 2048; // Default 2MB
                $typeConfig->allowed_mimes = json_encode(['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
                $typeConfig->is_required = 1;
                $typeConfig->is_active = 1;
                $typeConfig->sort_order = ++$sortOrder;

                if ($typeConfig->save()) {
                    $this->stdout("Seeded asset type: {$campaignType} - {$asset['label']}\n");
                } else {
                    $this->stderr("Failed seeding asset type: " . json_encode($typeConfig->getErrors()) . "\n");
                }
            }
        }

        // 2. Seed default notification settings
        $notificationTypes = [
            'campaign_submitted',
            'campaign_approved',
            'campaign_changes_requested',
            'campaign_rejected',
            'campaign_live',
            'campaign_expired',
            'user_registered',
            'user_approved',
            'info_requested'
        ];

        foreach ($notificationTypes as $type) {
            $setting = NotificationSetting::findOne(['notification_type' => $type]);
            if (!$setting) {
                $setting = new NotificationSetting();
                $setting->notification_type = $type;
                $setting->is_client_enabled = 1;
                $setting->is_admin_enabled = 1;
                $setting->admin_recipients = json_encode(['admin@example.com']);
                $setting->slack_enabled = 0;
                $setting->teams_enabled = 0;
                if ($setting->save()) {
                    $this->stdout("Seeded notification setting: {$type}\n");
                }
            }
        }

        // 3. Seed default expiry alert settings (e.g. 7 days before, 3 days before, 1 day before)
        $alertDays = [7, 3, 1];
        foreach ($alertDays as $days) {
            $alert = ExpiryAlertSetting::findOne(['days_before' => $days]);
            if (!$alert) {
                $alert = new ExpiryAlertSetting();
                $alert->days_before = $days;
                $alert->is_active = 1;
                if ($alert->save()) {
                    $this->stdout("Seeded expiry alert setting: {$days} days before\n");
                }
            }
        }

        // 4. Seed system/admin company and users
        $companyName = 'System Administration';
        $adminCompany = Company::findOne(['name' => $companyName]);
        if (!$adminCompany) {
            $adminCompany = new Company();
            $adminCompany->name = $companyName;
            $adminCompany->tax_id = '000000000';
            $adminCompany->status = Company::STATUS_ACTIVE;
            $adminCompany->save();
        }

        // Seed Super Admin
        $superadminUser = User::findOne(['username' => 'superadmin']);
        if (!$superadminUser) {
            $superadminUser = new User();
            $superadminUser->company_id = $adminCompany->id;
            $superadminUser->username = 'superadmin';
            $superadminUser->email = 'superadmin@example.com';
            $superadminUser->role = User::ROLE_SUPERADMIN;
            $superadminUser->status = User::STATUS_ACTIVE;
            $superadminUser->setPassword('superadmin123');
            $superadminUser->generateAuthKey();
            if ($superadminUser->save()) {
                $this->stdout("Seeded Super Admin user (superadmin / superadmin123)\n");
                
                // Assign RBAC Role
                $auth = Yii::$app->authManager;
                $role = $auth->getRole(User::ROLE_SUPERADMIN);
                if ($role) {
                    $auth->assign($role, $superadminUser->id);
                    $this->stdout("Assigned Super Admin role to user.\n");
                }
            } else {
                $this->stderr("Failed seeding Super Admin user: " . json_encode($superadminUser->getErrors()) . "\n");
            }
        } else {
            // Ensure role is assigned
            $auth = Yii::$app->authManager;
            $role = $auth->getRole(User::ROLE_SUPERADMIN);
            if ($role && !$auth->getAssignment(User::ROLE_SUPERADMIN, $superadminUser->id)) {
                $auth->assign($role, $superadminUser->id);
                $this->stdout("Assigned Super Admin role to existing user.\n");
            }
        }

        // Seed Client Company & User
        $clientCompanyName = 'Acme Ads Inc.';
        $clientCompany = Company::findOne(['name' => $clientCompanyName]);
        if (!$clientCompany) {
            $clientCompany = new Company();
            $clientCompany->name = $clientCompanyName;
            $clientCompany->tax_id = '123456789';
            $clientCompany->status = Company::STATUS_ACTIVE;
            $clientCompany->save();
        }

        $clientUser = User::findOne(['username' => 'client']);
        if (!$clientUser) {
            $clientUser = new User();
            $clientUser->company_id = $clientCompany->id;
            $clientUser->username = 'client';
            $clientUser->email = 'client@example.com';
            $clientUser->role = User::ROLE_CLIENT;
            $clientUser->status = User::STATUS_ACTIVE;
            $clientUser->setPassword('client123');
            $clientUser->generateAuthKey();
            if ($clientUser->save()) {
                $this->stdout("Seeded Client user (client / client123)\n");

                $auth = Yii::$app->authManager;
                $role = $auth->getRole(User::ROLE_CLIENT);
                if ($role) {
                    $auth->assign($role, $clientUser->id);
                    $this->stdout("Assigned Client role to user.\n");
                }
            }
        } else {
            // Ensure role is assigned
            $auth = Yii::$app->authManager;
            $role = $auth->getRole(User::ROLE_CLIENT);
            if ($role && !$auth->getAssignment(User::ROLE_CLIENT, $clientUser->id)) {
                $auth->assign($role, $clientUser->id);
                $this->stdout("Assigned Client role to existing user.\n");
            }
        }

        return ExitCode::OK;
    }
}
