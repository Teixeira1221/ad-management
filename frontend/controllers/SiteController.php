<?php

namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use common\models\LoginForm;
use frontend\models\SignupForm;
use common\components\SecurityFilter;
use common\models\Campaign;
use common\models\Company;

/**
 * SiteController handles dashboard, authentication, registration, and pending views for client portal.
 */
class SiteController extends Controller
{
    public function behaviors(): array
    {
        return [
            'security' => [
                'class' => SecurityFilter::class,
            ],
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'logout', 'login', 'register'],
                'rules' => [
                    [
                        'actions' => ['login', 'register'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['index', 'logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    public function actions(): array
    {
        return [
            'error' => [
                'class' => \yii\web\ErrorAction::class,
            ],
        ];
    }

    /**
     * Client Portal Dashboard.
     */
    public function actionIndex(): string
    {
        $userId = Yii::$app->user->id;
        $companyId = Yii::$app->user->identity->company_id;

        // Query Campaign Stats for client company
        $totalCampaigns = Campaign::find()->where(['company_id' => $companyId])->count();
        $liveCount = Campaign::find()->where(['company_id' => $companyId, 'status' => Campaign::STATUS_LIVE])->count();
        $pendingCount = Campaign::find()->where(['company_id' => $companyId, 'status' => Campaign::STATUS_SUBMITTED])->count();
        $draftCount = Campaign::find()->where(['company_id' => $companyId, 'status' => Campaign::STATUS_DRAFT])->count();

        $campaigns = Campaign::find()
            ->where(['company_id' => $companyId])
            ->orderBy(['updated_at' => SORT_DESC])
            ->limit(10)
            ->all();

        return $this->render('index', [
            'totalCampaigns' => $totalCampaigns,
            'liveCount'      => $liveCount,
            'pendingCount'   => $pendingCount,
            'draftCount'     => $draftCount,
            'campaigns'      => $campaigns,
        ]);
    }

    /**
     * User authentication login.
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * User registration action.
     */
    public function actionRegister()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new SignupForm();
        if ($model->load(Yii::$app->request->post()) && $model->signup()) {
            Yii::$app->session->setFlash('success', 'Thank you for registering. Your profile is pending administrator approval.');
            return $this->redirect(['pending']);
        }

        return $this->render('register', [
            'model' => $model,
        ]);
    }

    /**
     * Renders pending status info page.
     */
    public function actionPending(): string
    {
        return $this->render('pending');
    }

    /**
     * User logout action.
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();
        return $this->goHome();
    }
}
