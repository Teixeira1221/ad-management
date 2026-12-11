<?php

namespace backend\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use common\models\LoginForm;
use common\models\Campaign;
use common\models\Company;
use common\models\User;
use common\components\SecurityFilter;

/**
 * SiteController handles dashboard access, admin logins, logouts, and general errors.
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
                'rules' => [
                    [
                        'actions' => ['login', 'error'],
                        'allow' => true,
                    ],
                    [
                        'actions' => ['index', 'logout'],
                        'allow' => true,
                        'roles' => ['admin', 'superadmin'], // Require RBAC roles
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
     * Admin Dashboard index.
     */
    public function actionIndex(): string
    {
        // Compute statistics
        $pendingCompanies = Company::find()->where(['status' => Company::STATUS_PENDING])->count();
        $inReviewCampaigns = Campaign::find()->where(['status' => Campaign::STATUS_SUBMITTED])->count();
        $activeCompanies = Company::find()->where(['status' => Company::STATUS_ACTIVE])->count();
        $liveCampaigns = Campaign::find()->where(['status' => Campaign::STATUS_LIVE])->count();

        $recentCampaigns = Campaign::find()
            ->orderBy(['updated_at' => SORT_DESC])
            ->limit(5)
            ->all();

        $recentCompanies = Company::find()
            ->orderBy(['updated_at' => SORT_DESC])
            ->limit(5)
            ->all();

        return $this->render('index', [
            'pendingCompanies'  => $pendingCompanies,
            'inReviewCampaigns' => $inReviewCampaigns,
            'activeCompanies'   => $activeCompanies,
            'liveCampaigns'     => $liveCampaigns,
            'recentCampaigns'   => $recentCampaigns,
            'recentCompanies'   => $recentCompanies,
        ]);
    }

    /**
     * Admin login.
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest && Yii::$app->user->identity->isAdmin()) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            if (Yii::$app->user->identity->isAdmin()) {
                return $this->goHome();
            } else {
                Yii::$app->user->logout();
                Yii::$app->session->setFlash('error', 'Unauthorized. Administrators access only.');
                return $this->redirect(['login']);
            }
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Admin logout.
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();
        return $this->goHome();
    }
}
