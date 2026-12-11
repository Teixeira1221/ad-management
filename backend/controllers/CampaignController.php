<?php

namespace backend\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;
use common\models\Campaign;
use common\models\ProcessingChecklistItem;
use common\components\SecurityFilter;

/**
 * CampaignController handles campaign reviews, checklists, status updates, and CSV exports.
 */
class CampaignController extends Controller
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
     * Eager-loaded Campaigns List grid.
     */
    public function actionIndex(): string
    {
        $campaigns = Campaign::find()
            ->with(['company', 'creator'])
            ->orderBy(['updated_at' => SORT_DESC])
            ->all();

        return $this->render('index', [
            'campaigns' => $campaigns,
        ]);
    }

    /**
     * Displays Campaign review dashboard, Checklist toggles, and internal notes.
     */
    public function actionView(int $id)
    {
        $model = $this->findModel($id);

        if (Yii::$app->request->isPost) {
            // Check if admin is updating internal notes
            $model->admin_notes = Yii::$app->request->post('admin_notes');
            if ($model->save(false, ['admin_notes'])) {
                Yii::$app->session->setFlash('success', 'Internal notes updated successfully.');
            }
        }

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * AJAX action to toggle checklist items.
     */
    public function actionToggleChecklist(): array
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $itemId = (int)Yii::$app->request->post('item_id');

        $item = ProcessingChecklistItem::findOne($itemId);
        if (!$item) {
            return ['success' => false, 'error' => 'Checklist item not found.'];
        }

        // Toggle state
        $item->is_checked = $item->is_checked ? 0 : 1;
        $item->checked_by = Yii::$app->user->id;
        $item->checked_at = date('Y-m-d H:i:s');

        if ($item->save()) {
            return ['success' => true, 'is_checked' => $item->is_checked];
        }

        return ['success' => false, 'error' => 'Failed to toggle checklist item.'];
    }

    /**
     * Transitions a campaign status.
     */
    public function actionTransition(int $id, string $status)
    {
        $model = $this->findModel($id);
        $note = Yii::$app->request->post('transition_note');

        try {
            $success = Yii::$app->campaignService->transitionStatus($model, $status, $note, Yii::$app->user->id);
            if ($success) {
                Yii::$app->session->setFlash('success', "Campaign status updated to: " . strtoupper($status));
            } else {
                Yii::$app->session->setFlash('error', "Transition failed.");
            }
        } catch (\Exception $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

        return $this->redirect(['view', 'id' => $model->id]);
    }

    /**
     * Exports campaign list to CSV format.
     */
    public function actionExportCsv()
    {
        $campaigns = Campaign::find()
            ->with(['company', 'creator'])
            ->orderBy(['updated_at' => SORT_DESC])
            ->all();

        $filename = "Campaigns_Export_" . date('Ymd_His') . ".csv";

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=' . $filename);
        header('Pragma: no-cache');
        header('Expires: 0');

        $output = fopen('php://output', 'w');
        // UTF-8 BOM
        fputs($output, "\xEF\xBB\xBF");

        fputcsv($output, ['Campaign Code', 'Name', 'Type', 'Company', 'Advertiser', 'Brand', 'Start Date', 'End Date', 'Status', 'Creator']);

        foreach ($campaigns as $camp) {
            fputcsv($output, [
                $camp->campaign_code,
                $camp->name,
                $camp->campaign_type,
                $camp->company->name,
                $camp->advertiser,
                $camp->brand,
                $camp->start_date,
                $camp->end_date,
                $camp->status,
                $camp->creator->username
            ]);
        }

        fclose($output);
        exit();
    }

    /**
     * Finds model.
     */
    protected function findModel(int $id): Campaign
    {
        $model = Campaign::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('Campaign not found.');
        }
        return $model;
    }
}
