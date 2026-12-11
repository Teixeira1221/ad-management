<?php

/** @var yii\web\View $this */
/** @var common\models\Campaign $campaign */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Review & Submit Campaign - Step 3';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="outfit-font text-dark mb-0"><?= Html::encode($this->title) ?></h2>
        <p class="text-secondary small mb-0">Step 3: Review all settings and creatives. Submit to lock the campaign and request review.</p>
    </div>
</div>

<!-- Wizard Step Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="wizard-stepper">
            <div class="wizard-step-item completed">
                <span class="wizard-step-circle"><i class="fa-solid fa-check"></i></span>
                <span class="wizard-step-title">Campaign Settings</span>
            </div>
            <div class="wizard-step-item completed">
                <span class="wizard-step-circle"><i class="fa-solid fa-check"></i></span>
                <span class="wizard-step-title">Creative Assets</span>
            </div>
            <div class="wizard-step-item active">
                <span class="wizard-step-circle">3</span>
                <span class="wizard-step-title">Verification Summary</span>
            </div>
        </div>
    </div>
</div>

<!-- Errors display -->
<?php if (Yii::$app->session->hasFlash('error')): ?>
    <div class="alert alert-danger border-0 shadow-sm" role="alert">
        <i class="fa-solid fa-triangle-exclamation me-2"></i>
        <?= Html::encode(Yii::$app->session->getFlash('error')) ?>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-7 mb-4">
        <!-- Campaign Summary Card -->
        <div class="card border-0 glass-card p-4 shadow-sm rounded-4 mb-4">
            <h5 class="outfit-font text-dark mb-3"><i class="fa-solid fa-circle-info me-2 text-primary"></i> General Settings</h5>
            <table class="table table-hover align-middle mb-0">
                <tbody>
                    <tr>
                        <td class="text-secondary border-0 ps-0 small w-40">Campaign Name:</td>
                        <td class="fw-bold border-0 text-dark"><?= Html::encode($campaign->name) ?></td>
                    </tr>
                    <tr>
                        <td class="text-secondary border-bottom ps-0 small">Campaign Code:</td>
                        <td class="font-monospace border-bottom text-dark"><?= Html::encode($campaign->campaign_code) ?></td>
                    </tr>
                    <tr>
                        <td class="text-secondary border-bottom ps-0 small">Advertiser:</td>
                        <td class="fw-semibold border-bottom text-dark"><?= Html::encode($campaign->advertiser) ?></td>
                    </tr>
                    <tr>
                        <td class="text-secondary border-bottom ps-0 small">Brand:</td>
                        <td class="fw-semibold border-bottom text-dark"><?= Html::encode($campaign->brand) ?></td>
                    </tr>
                    <tr>
                        <td class="text-secondary border-bottom ps-0 small">Campaign Type:</td>
                        <td class="border-bottom"><span class="badge bg-light text-dark font-monospace"><?= Html::encode($campaign->getTypeLabel()) ?></span></td>
                    </tr>
                    <tr>
                        <td class="text-secondary border-0 ps-0 small">Flight Schedule:</td>
                        <td class="border-0"><i class="fa-regular fa-calendar me-1 text-secondary"></i> <?= Html::encode($campaign->start_date) ?> &rarr; <?= Html::encode($campaign->end_date) ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-lg-5 mb-4">
        <!-- Assets count summary -->
        <div class="card border-0 glass-card p-4 shadow-sm rounded-4 h-100">
            <h5 class="outfit-font text-dark mb-3"><i class="fa-solid fa-list-check me-2 text-primary"></i> Creative Checklist</h5>
            <div class="list-group">
                <?php 
                    $requirements = \common\models\AssetTypeConfig::findByType($campaign->campaign_type);
                    $allValid = true;
                    foreach ($requirements as $req):
                        $asset = \common\models\CampaignAsset::findOne([
                            'campaign_id' => $campaign->id,
                            'asset_type_config_id' => $req->id
                        ]);
                        if ($req->is_required && !$asset) $allValid = false;
                ?>
                    <div class="list-group-item bg-transparent border-0 px-0 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-bold small"><?= Html::encode($req->asset_label) ?></div>
                            <span class="text-secondary font-monospace" style="font-size: 0.75rem;"><?= Html::encode($req->getDimensions()) ?></span>
                        </div>
                        <?php if ($asset): ?>
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><i class="fa-solid fa-circle-check"></i> Uploaded</span>
                        <?php else: ?>
                            <?php if ($req->is_required): ?>
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1"><i class="fa-solid fa-circle-exclamation"></i> Required</span>
                            <?php else: ?>
                                <span class="badge bg-light text-secondary border px-2 py-1">Optional</span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($allValid): ?>
                <div class="alert alert-success border-0 p-3 mt-4 mb-0 rounded-3 text-success-emphasis small">
                    <i class="fa-solid fa-circle-check me-1"></i> All required creative slots are filled.
                </div>
            <?php else: ?>
                <div class="alert alert-danger border-0 p-3 mt-4 mb-0 rounded-3 text-danger-emphasis small">
                    <i class="fa-solid fa-circle-exclamation me-1"></i> Please go back and upload the required creatives.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="card border-0 glass-card p-4 shadow-sm rounded-4 mt-2">
    <div class="card-body">
        <h5 class="outfit-font text-dark mb-3"><i class="fa-solid fa-user-shield me-2 text-primary"></i> Submission Agreement</h5>
        <p class="text-secondary small">
            By submitting this campaign, you lock it for administrator review. 
            Once submitted, you will not be able to edit settings or change creatives unless the administrator requests corrections.
        </p>

        <?php $form = ActiveForm::begin([
            'id' => 'wizard-step3-form',
        ]); ?>

        <div class="d-flex justify-content-between mt-4">
            <a href="<?= Url::to(['/campaign/create', 'id' => $campaign->id, 'step' => 2]) ?>" class="btn btn-outline-secondary px-5 py-2.5">
                <i class="fa-solid fa-arrow-left me-2"></i> Creatives
            </a>
            
            <?= Html::submitButton('Lock & Submit Campaign <i class="fa-solid fa-circle-check ms-2"></i>', [
                'class' => 'btn btn-premium px-5 py-2.5 shadow-sm',
                'disabled' => !$allValid
            ]) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
