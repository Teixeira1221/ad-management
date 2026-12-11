<?php

namespace console\controllers;

use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use common\models\User;

/**
 * RBAC Initialization controller.
 */
class RbacController extends Controller
{
    /**
     * Initializes RBAC roles and permissions.
     */
    public function actionInit(): int
    {
        $auth = Yii::$app->authManager;

        // Clear existing rules
        $auth->removeAll();

        // Create Permissions
        $createCampaign = $auth->createPermission('createCampaign');
        $createCampaign->description = 'Create campaigns';
        $auth->add($createCampaign);

        $updateCampaign = $auth->createPermission('updateCampaign');
        $updateCampaign->description = 'Update campaigns';
        $auth->add($updateCampaign);

        $deleteCampaign = $auth->createPermission('deleteCampaign');
        $deleteCampaign->description = 'Delete or cancel campaigns';
        $auth->add($deleteCampaign);

        $manageCompanies = $auth->createPermission('manageCompanies');
        $manageCompanies->description = 'Manage companies (approval, info requests)';
        $auth->add($manageCompanies);

        $manageAssetTypes = $auth->createPermission('manageAssetTypes');
        $manageAssetTypes->description = 'Manage asset type configurations';
        $auth->add($manageAssetTypes);

        $manageUsers = $auth->createPermission('manageUsers');
        $manageUsers->description = 'Manage users and role assignments';
        $auth->add($manageUsers);

        $viewAuditLog = $auth->createPermission('viewAuditLog');
        $viewAuditLog->description = 'View audit logs';
        $auth->add($viewAuditLog);

        // Superadmin-exclusive permissions
        $archiveCampaign = $auth->createPermission('archiveCampaign');
        $archiveCampaign->description = 'Archive campaigns from rejected or expired state (irreversible)';
        $auth->add($archiveCampaign);

        $manageSystemConfig = $auth->createPermission('manageSystemConfig');
        $manageSystemConfig->description = 'Configure system-wide settings (GAM integration, etc.)';
        $auth->add($manageSystemConfig);

        $manageNotificationSettings = $auth->createPermission('manageNotificationSettings');
        $manageNotificationSettings->description = 'Configure notification settings and webhook integrations';
        $auth->add($manageNotificationSettings);

        $manageExpiryAlerts = $auth->createPermission('manageExpiryAlerts');
        $manageExpiryAlerts->description = 'Configure expiry alert schedule';
        $auth->add($manageExpiryAlerts);

        // Create Roles
        $client = $auth->createRole(User::ROLE_CLIENT);
        $client->description = 'Client User';
        $auth->add($client);
        $auth->addChild($client, $createCampaign);
        $auth->addChild($client, $updateCampaign);
        $auth->addChild($client, $deleteCampaign);

        $admin = $auth->createRole(User::ROLE_ADMIN);
        $admin->description = 'Admin User';
        $auth->add($admin);
        // Admin inherits client permissions + has admin specific ones
        $auth->addChild($admin, $client);
        $auth->addChild($admin, $manageCompanies);
        $auth->addChild($admin, $manageAssetTypes);

        $superadmin = $auth->createRole(User::ROLE_SUPERADMIN);
        $superadmin->description = 'Super Administrator';
        $auth->add($superadmin);
        // Superadmin inherits admin permissions
        $auth->addChild($superadmin, $admin);
        // Superadmin-exclusive permissions
        $auth->addChild($superadmin, $archiveCampaign);
        $auth->addChild($superadmin, $manageSystemConfig);
        $auth->addChild($superadmin, $manageNotificationSettings);
        $auth->addChild($superadmin, $manageExpiryAlerts);
        $auth->addChild($superadmin, $manageUsers);
        $auth->addChild($superadmin, $viewAuditLog);

        $this->stdout("RBAC initialized successfully.\n");
        return ExitCode::OK;
    }
}
