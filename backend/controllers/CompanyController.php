<?php

namespace backend\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;
use common\models\Company;
use common\components\SecurityFilter;

/**
 * CompanyController manages client company approvals and info requested workflows.
 */
class CompanyController extends Controller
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
                        'roles' => ['admin', 'superadmin'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => \yii\filters\VerbFilter::class,
                'actions' => [
                    'approve' => ['post'],
                    'reject' => ['post'],
                    'request-info' => ['post'],
                ],
            ],
        ];
    }

    /**
     * List all companies.
     */
    public function actionIndex(): string
    {
        $companies = Company::find()
            ->orderBy(['created_at' => SORT_DESC])
            ->all();

        return $this->render('index', [
            'companies' => $companies,
        ]);
    }

    /**
     * View company profile details and approval panel.
     */
    public function actionView(int $id): string
    {
        $model = $this->findModel($id);
        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * Approves a company registration.
     */
    public function actionApprove(int $id)
    {
        $model = $this->findModel($id);
        try {
            $success = Yii::$app->userService->transitionCompanyStatus(
                $model->id,
                Company::STATUS_ACTIVE,
                null,
                Yii::$app->user->id
            );

            if ($success) {
                Yii::$app->session->setFlash('success', "Company '{$model->name}' approved and users activated.");
            } else {
                Yii::$app->session->setFlash('error', "Failed approving company.");
            }
        } catch (\Exception $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

        return $this->redirect(['view', 'id' => $model->id]);
    }

    /**
     * Rejects a company registration.
     */
    public function actionReject(int $id)
    {
        $model = $this->findModel($id);
        try {
            $success = Yii::$app->userService->transitionCompanyStatus(
                $model->id,
                Company::STATUS_REJECTED,
                null,
                Yii::$app->user->id
            );

            if ($success) {
                Yii::$app->session->setFlash('success', "Company '{$model->name}' rejected.");
            } else {
                Yii::$app->session->setFlash('error', "Failed to reject company.");
            }
        } catch (\Exception $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

        return $this->redirect(['view', 'id' => $model->id]);
    }

    /**
     * Request more information for company validation.
     */
    public function actionRequestInfo(int $id)
    {
        $model = $this->findModel($id);
        $message = Yii::$app->request->post('message');

        if (empty($message)) {
            Yii::$app->session->setFlash('error', "Please provide a description message of the information requested.");
            return $this->redirect(['view', 'id' => $model->id]);
        }

        try {
            $success = Yii::$app->userService->transitionCompanyStatus(
                $model->id,
                Company::STATUS_INFO_REQUESTED,
                $message,
                Yii::$app->user->id
            );

            if ($success) {
                Yii::$app->session->setFlash('success', "Information request sent to client company.");
            } else {
                Yii::$app->session->setFlash('error', "Failed request info transition.");
            }
        } catch (\Exception $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

        return $this->redirect(['view', 'id' => $model->id]);
    }

    /**
     * Finds the Company model.
     */
    protected function findModel(int $id): Company
    {
        $model = Company::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('Company not found.');
        }
        return $model;
    }
}
