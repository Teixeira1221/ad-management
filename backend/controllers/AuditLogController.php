<?php

namespace backend\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;
use common\models\AuditLog;
use common\components\SecurityFilter;

/**
 * AuditLogController displays full change tracking audit logs and JSON diff views.
 */
class AuditLogController extends Controller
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
     * Lists audit log items.
     */
    public function actionIndex(): string
    {
        $logs = AuditLog::find()
            ->with(['user'])
            ->orderBy(['created_at' => SORT_DESC])
            ->all();

        return $this->render('index', [
            'logs' => $logs,
        ]);
    }

    /**
     * Renders detailed row view showing side-by-side changes.
     */
    public function actionView(int $id): string
    {
        $model = $this->findModel($id);
        
        $oldValues = json_decode($model->old_values, true) ?: [];
        $newValues = json_decode($model->new_values, true) ?: [];

        // Identify changed parameters
        $changes = [];
        $keys = array_unique(array_merge(array_keys($oldValues), array_keys($newValues)));
        
        foreach ($keys as $key) {
            $oldVal = $oldValues[$key] ?? null;
            $newVal = $newValues[$key] ?? null;
            
            // Format arrays or booleans for clean comparison
            if (is_array($oldVal)) $oldVal = json_encode($oldVal);
            if (is_array($newVal)) $newVal = json_encode($newVal);
            
            if ($oldVal !== $newVal) {
                $changes[$key] = [
                    'old' => $oldVal,
                    'new' => $newVal,
                ];
            }
        }

        return $this->render('view', [
            'model' => $model,
            'changes' => $changes,
        ]);
    }

    /**
     * Finds model.
     */
    protected function findModel(int $id): AuditLog
    {
        $model = AuditLog::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('Audit log record not found.');
        }
        return $model;
    }
}
