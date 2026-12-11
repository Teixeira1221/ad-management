<?php

namespace common\services;

use Yii;
use common\models\Company;
use common\models\User;
use yii\base\Exception;

/**
 * UserService handles company and user registration, approval workflows, and audit logging.
 */
class UserService
{
    /**
     * Registers a new company and user.
     *
     * @param array $companyData Data for the Company model.
     * @param array $userData Data for the User model (username, email, password, password_confirm).
     * @return bool Whether the registration was successful.
     * @throws Exception
     */
    public function registerClient(array $companyData, array $userData): bool
    {
        $db = Yii::$app->db;
        $transaction = $db->beginTransaction();

        try {
            $company = new Company();
            $company->attributes = $companyData;
            $company->status = Company::STATUS_PENDING;

            if (!$company->save()) {
                throw new Exception('Failed to save company: ' . json_encode($company->getErrors()));
            }

            $user = new User();
            $user->company_id = $company->id;
            $user->username = $userData['username'] ?? '';
            $user->email = $userData['email'] ?? '';
            $user->role = User::ROLE_CLIENT;
            $user->status = User::STATUS_PENDING;
            $user->setPassword($userData['password'] ?? '');
            $user->generateAuthKey();
            $user->generateEmailVerificationToken();

            if (!$user->save()) {
                throw new Exception('Failed to save user: ' . json_encode($user->getErrors()));
            }

            // Create notification setting defaults if not present
            $transaction->commit();

            // Log action in audit log
            $this->logAudit(null, 'register', 'Company', $company->id, null, $company->attributes);
            $this->logAudit(null, 'register', 'User', $user->id, null, $user->attributes);

            // Send notification to admins
            Yii::$app->notificationService->sendNotificationToAdmins(
                'New Client Registered',
                "A new client company {$company->name} has registered and is pending approval."
            );

            return true;
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error($e->getMessage(), __METHOD__);
            return false;
        }
    }

    /**
     * Updates company status with transition validation.
     *
     * @param int $companyId
     * @param string $newStatus
     * @param string|null $message Optional message for Info Requested or Rejected status
     * @param int $adminUserId The admin performing the transition
     * @return bool
     * @throws Exception
     */
    public function transitionCompanyStatus(int $companyId, string $newStatus, ?string $message = null, int $adminUserId): bool
    {
        $company = Company::findOne($companyId);
        if (!$company) {
            throw new Exception('Company not found.');
        }

        if (!$company->canTransitionTo($newStatus)) {
            throw new Exception("Invalid company status transition from {$company->status} to {$newStatus}.");
        }

        $oldStatus = $company->status;
        $oldValues = $company->attributes;

        $company->status = $newStatus;
        if ($newStatus === Company::STATUS_INFO_REQUESTED) {
            $company->info_request_message = $message;
        } else {
            $company->info_request_message = null;
        }

        $db = Yii::$app->db;
        $transaction = $db->beginTransaction();

        try {
            if (!$company->save()) {
                throw new Exception('Failed to save company: ' . json_encode($company->getErrors()));
            }

            // If the company is active, activate all pending users of that company
            if ($newStatus === Company::STATUS_ACTIVE) {
                $pendingUsers = User::find()->where(['company_id' => $companyId, 'status' => User::STATUS_PENDING])->all();
                foreach ($pendingUsers as $user) {
                    $user->status = User::STATUS_ACTIVE;
                    if (!$user->save()) {
                        throw new Exception('Failed to active user: ' . json_encode($user->getErrors()));
                    }

                    // Assign RBAC client role
                    $auth = Yii::$app->authManager;
                    $roleObj = $auth->getRole(User::ROLE_CLIENT);
                    if ($roleObj && !$auth->getAssignment(User::ROLE_CLIENT, $user->id)) {
                        $auth->assign($roleObj, $user->id);
                    }

                    $this->logAudit($adminUserId, 'activate', 'User', $user->id, ['status' => User::STATUS_PENDING], ['status' => User::STATUS_ACTIVE]);
                }
            }

            $transaction->commit();

            $this->logAudit($adminUserId, 'status_transition', 'Company', $company->id, $oldValues, $company->attributes);

            // Notify client users about status changes
            $clientUsers = User::find()->where(['company_id' => $companyId])->all();
            foreach ($clientUsers as $user) {
                $subject = "Company Profile Status Update";
                $body = "Your company registration status has been updated to: " . strtoupper($newStatus);
                if ($newStatus === Company::STATUS_INFO_REQUESTED && !empty($message)) {
                    $body .= "\n\nMessage from administration:\n" . $message;
                }
                Yii::$app->notificationService->sendNotificationToUser($user->id, $subject, $body);
            }

            return true;
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error($e->getMessage(), __METHOD__);
            return false;
        }
    }

    /**
     * Helper to write records to the Audit Log.
     */
    private function logAudit(?int $userId, string $action, string $entityType, int $entityId, ?array $oldValues, ?array $newValues): void
    {
        try {
            $log = new \common\models\AuditLog();
            $log->user_id = $userId;
            $log->action = $action;
            $log->entity_type = $entityType;
            $log->entity_id = $entityId;
            $log->old_values = json_encode($oldValues);
            $log->new_values = json_encode($newValues);
            $log->ip_address = Yii::$app->request->isConsoleRequest ? '127.0.0.1' : Yii::$app->request->userIP;
            $log->user_agent = Yii::$app->request->isConsoleRequest ? 'Console CLI' : substr(Yii::$app->request->userAgent ?? '', 0, 500);
            $log->save(false);
        } catch (\Exception $e) {
            Yii::error('Failed writing audit log: ' . $e->getMessage(), __METHOD__);
        }
    }
}
