<?php

namespace backend\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;
use common\models\User;
use common\models\Company;
use common\components\SecurityFilter;

/**
 * UserController handles user profiles, status modifications, and RBAC assignments.
 */
class UserController extends Controller
{
    public function behaviors(): array
    {
        return [
            'security' => [
                'class' => SecurityFilter::class,
            ],
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['superadmin'], // Restrict user CRUD edits to superadmin only
                    ],
                ],
            ],
        ];
    }

    /**
     * Lists users.
     */
    public function actionIndex(): string
    {
        $users = User::find()->with(['company'])->orderBy(['created_at' => SORT_DESC])->all();
        return $this->render('index', [
            'users' => $users,
        ]);
    }

    /**
     * Updates user details and role.
     */
    public function actionUpdate(int $id)
    {
        $model = $this->findModel($id);
        $oldRole = $model->role;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            // Update RBAC role mapping if it has changed
            if ($model->role !== $oldRole) {
                $auth = Yii::$app->authManager;
                
                // Remove old role assignment
                $oldRoleObj = $auth->getRole($oldRole);
                if ($oldRoleObj) {
                    $auth->revoke($oldRoleObj, $model->id);
                }

                // Add new role assignment
                $newRoleObj = $auth->getRole($model->role);
                if ($newRoleObj) {
                    $auth->assign($newRoleObj, $model->id);
                }
            }

            Yii::$app->session->setFlash('success', 'User profile updated successfully.');
            return $this->redirect(['index']);
        }

        $companies = Company::find()->where(['status' => Company::STATUS_ACTIVE])->all();

        return $this->render('update', [
            'model' => $model,
            'companies' => $companies,
        ]);
    }

    /**
     * Finds model.
     */
    protected function findModel(int $id): User
    {
        $model = User::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('User not found.');
        }
        return $model;
    }
}
