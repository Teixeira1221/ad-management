<?php

namespace backend\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;
use common\models\AssetTypeConfig;
use common\components\SecurityFilter;

/**
 * AssetTypeConfigController manages slot requirements, active states, and sorting orders.
 */
class AssetTypeConfigController extends Controller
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
        ];
    }

    /**
     * Lists configs ordered by sort_order.
     */
    public function actionIndex(): string
    {
        $configs = AssetTypeConfig::find()
            ->orderBy(['campaign_type' => SORT_ASC, 'sort_order' => SORT_ASC])
            ->all();

        return $this->render('index', [
            'configs' => $configs,
        ]);
    }

    /**
     * Creates new slot requirement config.
     */
    public function actionCreate()
    {
        $model = new AssetTypeConfig();
        $model->allowed_mimes = AssetTypeConfig::DEFAULT_MIMES;

        if ($model->load(Yii::$app->request->post())) {
            // Encode allowed mimes to JSON
            $model->allowed_mimes = json_encode(Yii::$app->request->post('allowed_mimes', []));
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Asset configuration slot added successfully.');
                return $this->redirect(['index']);
            }
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates slot requirement config.
     */
    public function actionUpdate(int $id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post())) {
            $model->allowed_mimes = json_encode(Yii::$app->request->post('allowed_mimes', []));
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Asset configuration updated.');
                return $this->redirect(['index']);
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Toggles active/inactive state.
     */
    public function actionToggle(int $id)
    {
        $model = $this->findModel($id);
        $model->is_active = $model->is_active ? 0 : 1;
        $model->save(false, ['is_active']);

        Yii::$app->session->setFlash('success', "Configuration slot toggled.");
        return $this->redirect(['index']);
    }

    /**
     * Delete config.
     */
    public function actionDelete(int $id)
    {
        $model = $this->findModel($id);
        $model->delete();

        Yii::$app->session->setFlash('success', 'Configuration slot deleted.');
        return $this->redirect(['index']);
    }

    /**
     * AJAX action to reorder elements.
     */
    public function actionReorder(): array
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $ids = Yii::$app->request->post('ids', []);

        if (empty($ids)) {
            return ['success' => false, 'error' => 'No IDs supplied.'];
        }

        foreach ($ids as $order => $id) {
            $config = AssetTypeConfig::findOne($id);
            if ($config) {
                $config->sort_order = $order;
                $config->save(false, ['sort_order']);
            }
        }

        return ['success' => true];
    }

    /**
     * Finds model.
     */
    protected function findModel(int $id): AssetTypeConfig
    {
        $model = AssetTypeConfig::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('Configuration not found.');
        }
        return $model;
    }
}
