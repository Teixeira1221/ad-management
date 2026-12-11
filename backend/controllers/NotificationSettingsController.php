<?php

namespace backend\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;
use common\models\NotificationSetting;
use common\components\SecurityFilter;

/**
 * NotificationSettingsController manages SMTP toggles and Teams/Slack integrations.
 */
class NotificationSettingsController extends Controller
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
                        'roles' => ['superadmin'],
                    ],
                ],
            ],
        ];
    }

    /**
     * Lists configurations.
     */
    public function actionIndex(): string
    {
        $settings = NotificationSetting::find()->all();
        return $this->render('index', [
            'settings' => $settings,
        ]);
    }

    /**
     * Updates notification configuration.
     */
    public function actionUpdate(int $id)
    {
        $model = $this->findModel($id);
        
        // Expose admin email list as string helper
        $model->admin_recipients = implode(', ', $model->getAdminRecipientsList());

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post('NotificationSetting');
            $model->is_client_enabled = isset($post['is_client_enabled']) ? 1 : 0;
            $model->is_admin_enabled = isset($post['is_admin_enabled']) ? 1 : 0;
            $model->slack_enabled = isset($post['slack_enabled']) ? 1 : 0;
            $model->teams_enabled = isset($post['teams_enabled']) ? 1 : 0;
            
            // Clean up admin emails list to json
            $emailsStr = $post['admin_recipients'] ?? '';
            $emailsArr = array_filter(array_map('trim', explode(',', $emailsStr)));
            $model->admin_recipients = json_encode($emailsArr);

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Notification settings updated successfully.');
                return $this->redirect(['index']);
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Finds model.
     */
    protected function findModel(int $id): NotificationSetting
    {
        $model = NotificationSetting::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('Notification setting not found.');
        }
        return $model;
    }
}
