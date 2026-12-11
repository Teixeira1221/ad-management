<?php

namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\web\UploadedFile;
use common\models\Campaign;
use common\models\CampaignAsset;
use common\models\AssetTypeConfig;
use common\models\AssetUploadLog;
use common\components\SecurityFilter;
use common\components\ZipGeneratorJob;

/**
 * CampaignController handles campaign creation wizard, viewing details, duplicates, PDFs, and assets.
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
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    /**
     * View Campaign details.
     */
    public function actionView(int $id): string
    {
        $model = $this->findModel($id);
        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * 3-Step Wizard Campaign Creation / Edit.
     */
    public function actionCreate(?int $id = null)
    {
        $companyId = Yii::$app->user->identity->company_id;
        $userId = Yii::$app->user->id;

        if ($id) {
            $campaign = $this->findModel($id);
            if (!$campaign->isEditable()) {
                Yii::$app->session->setFlash('error', 'Campaign cannot be edited in its current status.');
                return $this->redirect(['view', 'id' => $campaign->id]);
            }
        } else {
            $campaign = new Campaign();
            $campaign->company_id = $companyId;
            $campaign->created_by = $userId;
            $campaign->status = Campaign::STATUS_DRAFT;
        }

        $step = (int)Yii::$app->request->get('step', 1);

        if ($step === 1) {
            if ($campaign->load(Yii::$app->request->post())) {
                if (empty($campaign->campaign_code)) {
                    $campaign->campaign_code = Yii::$app->campaignService->generateCampaignCode(
                        Yii::$app->user->identity->company->name,
                        $campaign->advertiser,
                        $campaign->brand,
                        $campaign->campaign_type
                    );
                }
                if ($campaign->save()) {
                    return $this->redirect(['create', 'id' => $campaign->id, 'step' => 2]);
                }
            }
            return $this->render('wizard_step1', [
                'campaign' => $campaign,
            ]);
        }

        if ($step === 2) {
            if (!$campaign->id) {
                return $this->redirect(['create', 'step' => 1]);
            }
            
            // Get asset requirements
            $requirements = AssetTypeConfig::findByType($campaign->campaign_type);
            
            // Get previous reusable assets for this company
            $reusableAssets = CampaignAsset::find()
                ->alias('ca')
                ->innerJoinWith(['campaign c'])
                ->where(['c.company_id' => $companyId])
                ->andWhere(['!=', 'c.id', $campaign->id])
                ->orderBy(['ca.created_at' => SORT_DESC])
                ->all();

            return $this->render('wizard_step2', [
                'campaign' => $campaign,
                'requirements' => $requirements,
                'reusableAssets' => $reusableAssets,
            ]);
        }

        if ($step === 3) {
            if (!$campaign->id) {
                return $this->redirect(['create', 'step' => 1]);
            }

            // Submit logic
            if (Yii::$app->request->isPost) {
                // Verify all required assets are present
                $requirements = AssetTypeConfig::findByType($campaign->campaign_type);
                $missing = [];
                foreach ($requirements as $req) {
                    if ($req->is_required) {
                        $hasAsset = CampaignAsset::find()->where([
                            'campaign_id' => $campaign->id,
                            'asset_type_config_id' => $req->id
                        ])->exists();
                        if (!$hasAsset) {
                            $missing[] = $req->asset_label;
                        }
                    }
                }

                if (!empty($missing)) {
                    Yii::$app->session->setFlash('error', 'Missing required creative assets: ' . implode(', ', $missing));
                    return $this->redirect(['create', 'id' => $campaign->id, 'step' => 2]);
                }

                $success = Yii::$app->campaignService->transitionStatus(
                    $campaign,
                    Campaign::STATUS_SUBMITTED,
                    'Campaign submitted by client user.',
                    $userId
                );

                if ($success) {
                    Yii::$app->session->setFlash('success', 'Campaign submitted successfully for admin review!');
                    return $this->redirect(['view', 'id' => $campaign->id]);
                }
            }

            return $this->render('wizard_step3', [
                'campaign' => $campaign,
            ]);
        }

        return $this->redirect(['create', 'step' => 1]);
    }

    /**
     * AJAX autosave for Campaign Creation Wizard Step 1.
     */
    public function actionAutosave(): array
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $campaignId = Yii::$app->request->post('campaign_id');
        $companyId = Yii::$app->user->identity->company_id;
        $userId = Yii::$app->user->id;

        if ($campaignId) {
            $campaign = Campaign::findOne($campaignId);
            if (!$campaign || $campaign->company_id !== $companyId || !$campaign->isEditable()) {
                return ['success' => false, 'message' => 'Unauthorized or campaign uneditable.'];
            }
        } else {
            $campaign = new Campaign();
            $campaign->company_id = $companyId;
            $campaign->created_by = $userId;
            $campaign->status = Campaign::STATUS_DRAFT;
        }

        if ($campaign->load(Yii::$app->request->post())) {
            if (empty($campaign->campaign_code)) {
                $campaign->campaign_code = Yii::$app->campaignService->generateCampaignCode(
                    Yii::$app->user->identity->company->name,
                    $campaign->advertiser,
                    $campaign->brand,
                    $campaign->campaign_type
                );
            }
            if ($campaign->save()) {
                return ['success' => true, 'campaign_id' => $campaign->id, 'campaign_code' => $campaign->campaign_code];
            }
        }

        return ['success' => false, 'errors' => $campaign->getErrors()];
    }

    /**
     * AJAX action to upload assets in Step 2.
     */
    public function actionUploadAsset(): array
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $campaignId = (int)Yii::$app->request->post('campaign_id');
        $configId = (int)Yii::$app->request->post('asset_type_config_id');
        $targetUrl = Yii::$app->request->post('target_url');
        $utmParams = Yii::$app->request->post('utm'); // array containing utm details

        $campaign = $this->findModel($campaignId);
        if (!$campaign->isEditable()) {
            return ['success' => false, 'error' => 'Campaign is not in editable status.'];
        }

        $file = UploadedFile::getInstanceByName('creative');
        if (!$file) {
            return ['success' => false, 'error' => 'No file uploaded.'];
        }

        try {
            $asset = Yii::$app->assetService->processUpload(
                $campaignId,
                Yii::$app->user->id,
                $configId,
                $file,
                $targetUrl,
                $utmParams
            );
            return ['success' => true, 'asset_id' => $asset->id, 'filename' => $asset->original_filename];
        } catch (\Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * AJAX action to save asset destination URLs in Step 2.
     */
    public function actionSaveAssetUrls(): array
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $campaignId = (int)Yii::$app->request->post('campaign_id');
        $configId = (int)Yii::$app->request->post('asset_type_config_id');
        $targetUrl = Yii::$app->request->post('target_url');
        $utmParams = Yii::$app->request->post('utm');

        $campaign = $this->findModel($campaignId);
        if (!$campaign->isEditable()) {
            return ['success' => false, 'error' => 'Campaign is not in editable status.'];
        }

        $asset = CampaignAsset::findOne([
            'campaign_id' => $campaignId,
            'asset_type_config_id' => $configId
        ]);

        if (!$asset) {
            return ['success' => false, 'error' => 'Please upload the creative file first.'];
        }

        $asset->target_url = $targetUrl;
        $asset->utm_parameters = json_encode($utmParams);

        if ($asset->save()) {
            return ['success' => true];
        }

        return ['success' => false, 'error' => 'Failed to save URL configurations: ' . json_encode($asset->getErrors())];
    }

    /**
     * AJAX action to reuse asset.
     */
    public function actionReuseAsset(): array
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $campaignId = (int)Yii::$app->request->post('campaign_id');
        $configId = (int)Yii::$app->request->post('asset_type_config_id');
        $sourceAssetId = (int)Yii::$app->request->post('source_asset_id');
        $targetUrl = Yii::$app->request->post('target_url');
        $utmParams = Yii::$app->request->post('utm');

        $campaign = $this->findModel($campaignId);
        if (!$campaign->isEditable()) {
            return ['success' => false, 'error' => 'Campaign is not in editable status.'];
        }

        $sourceAsset = CampaignAsset::findOne($sourceAssetId);
        if (!$sourceAsset) {
            return ['success' => false, 'error' => 'Source creative asset not found.'];
        }

        $config = AssetTypeConfig::findOne($configId);
        if ($sourceAsset->width !== $config->required_width || $sourceAsset->height !== $config->required_height) {
            return ['success' => false, 'error' => 'Creative dimensions mismatch for this asset type.'];
        }

        $db = Yii::$app->db;
        $transaction = $db->beginTransaction();

        try {
            // Delete existing asset for this type if it exists
            $existing = CampaignAsset::findOne([
                'campaign_id' => $campaignId,
                'asset_type_config_id' => $configId
            ]);
            if ($existing) {
                @unlink(Yii::getAlias('@uploads') . DIRECTORY_SEPARATOR . basename($existing->file_path));
                $existing->delete();
            }

            $asset = new CampaignAsset();
            $asset->campaign_id = $campaignId;
            $asset->asset_type_config_id = $configId;
            $asset->file_path = $sourceAsset->file_path; // Reuses path
            $asset->original_filename = $sourceAsset->original_filename;
            $asset->mime_type = $sourceAsset->mime_type;
            $asset->file_size = $sourceAsset->file_size;
            $asset->width = $sourceAsset->width;
            $asset->height = $sourceAsset->height;
            $asset->target_url = $targetUrl;
            $asset->utm_parameters = json_encode($utmParams);
            $asset->reused_from_asset_id = $sourceAsset->reused_from_asset_id ?: $sourceAsset->id;
            $asset->sort_order = $config->sort_order;

            if (!$asset->save()) {
                throw new \Exception("Failed saving reused asset: " . json_encode($asset->getErrors()));
            }

            $transaction->commit();
            return ['success' => true, 'asset_id' => $asset->id, 'filename' => $asset->original_filename];
        } catch (\Exception $e) {
            $transaction->rollBack();
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Duplicate campaign.
     */
    public function actionDuplicate(int $id)
    {
        $campaign = $this->findModel($id);
        $duplicate = Yii::$app->campaignService->duplicateCampaign($campaign->id, Yii::$app->user->id);
        if ($duplicate) {
            Yii::$app->session->setFlash('success', "Campaign cloned successfully! Created code: {$duplicate->campaign_code}");
            return $this->redirect(['create', 'id' => $duplicate->id, 'step' => 1]);
        }
        Yii::$app->session->setFlash('error', 'Campaign duplication failed.');
        return $this->redirect(['view', 'id' => $campaign->id]);
    }

    /**
     * Download campaign summary PDF.
     */
    public function actionDownloadPdf(int $id)
    {
        $campaign = $this->findModel($id);
        $pdfData = Yii::$app->pdfService->generateCampaignSummary($campaign);
        
        $filename = "Campaign_Summary_{$campaign->campaign_code}.pdf";
        return Yii::$app->response->sendContentAsFile($pdfData, $filename, [
            'mimeType' => 'application/pdf',
            'inline' => false
        ]);
    }

    /**
     * Dynamic ZIP generation & download.
     */
    public function actionDownloadZip(int $id)
    {
        $campaign = $this->findModel($id);
        
        $zipName = "Campaign_Creatives_{$campaign->campaign_code}.zip";
        $zipPath = Yii::getAlias('@storage') . DIRECTORY_SEPARATOR . 'zips' . DIRECTORY_SEPARATOR . $zipName;

        // Dispatch background queue job as required
        $job = new ZipGeneratorJob();
        $job->campaignId = $campaign->id;
        $job->zipPath = $zipPath;
        
        // Execute synchronously for user convenience if queue is not running
        $job->execute(Yii::$app->queue);

        if (file_exists($zipPath)) {
            return Yii::$app->response->sendFile($zipPath, $zipName);
        }

        Yii::$app->session->setFlash('error', 'Failed generating assets package.');
        return $this->redirect(['view', 'id' => $campaign->id]);
    }

    /**
     * Find campaign model.
     * Enforces strict company ownership checks.
     */
    protected function findModel(int $id): Campaign
    {
        $model = Campaign::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('Campaign not found.');
        }

        // Allow admins/superadmins to view/interact with any company campaign
        if (Yii::$app->user->identity->isAdmin()) {
            return $model;
        }

        // Clients can only access campaigns of their company
        if ($model->company_id !== Yii::$app->user->identity->company_id) {
            throw new ForbiddenHttpException('Access denied to this campaign.');
        }

        return $model;
    }
}
