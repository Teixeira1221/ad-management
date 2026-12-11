<?php

/** @var yii\web\View $this */
/** @var common\models\Campaign $campaign */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = $campaign->id ? 'Edit Campaign - Step 1' : 'New Campaign Wizard - Step 1';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="outfit-font text-dark mb-0"><?= Html::encode($this->title) ?></h2>
        <p class="text-secondary small mb-0">Step 1: Fill in general campaign settings and creative requirements type.</p>
    </div>
    <div id="autosave-status" class="text-success small font-monospace">
        <!-- JS updates this status -->
    </div>
</div>

<!-- Wizard Step Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="wizard-stepper">
            <div class="wizard-step-item active">
                <span class="wizard-step-circle">1</span>
                <span class="wizard-step-title">Campaign Settings</span>
            </div>
            <div class="wizard-step-item">
                <span class="wizard-step-circle">2</span>
                <span class="wizard-step-title">Creative Assets</span>
            </div>
            <div class="wizard-step-item">
                <span class="wizard-step-circle">3</span>
                <span class="wizard-step-title">Verification Summary</span>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 glass-card p-4 shadow-sm rounded-4">
    <div class="card-body">
        <?php $form = ActiveForm::begin([
            'id' => 'wizard-step1-form',
            'enableClientValidation' => true,
        ]); ?>

        <div class="row">
            <div class="col-md-6 mb-3">
                <?= $form->field($campaign, 'name')->textInput([
                    'placeholder' => 'Enter a friendly name for the campaign',
                    'id' => 'campaign-name'
                ]) ?>
            </div>
            <div class="col-md-6 mb-3">
                <?= $form->field($campaign, 'campaign_code')->textInput([
                    'disabled' => true,
                    'placeholder' => 'Generated automatically on save',
                    'id' => 'campaign-code'
                ])->label('Campaign Code (Auto)') ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <?= $form->field($campaign, 'advertiser')->textInput([
                    'placeholder' => 'Advertiser corporate identity',
                    'id' => 'campaign-advertiser'
                ]) ?>
            </div>
            <div class="col-md-6 mb-3">
                <?= $form->field($campaign, 'brand')->textInput([
                    'placeholder' => 'Brand name / Product category',
                    'id' => 'campaign-brand'
                ]) ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <?= $form->field($campaign, 'start_date')->textInput([
                    'type' => 'date',
                    'id' => 'campaign-start-date'
                ]) ?>
            </div>
            <div class="col-md-6 mb-3">
                <?= $form->field($campaign, 'end_date')->textInput([
                    'type' => 'date',
                    'id' => 'campaign-end-date'
                ]) ?>
            </div>
        </div>

        <!-- Campaign Type Cards Selector -->
        <div class="mb-4">
            <label class="form-label fw-semibold text-dark"><i class="fa-solid fa-tags me-1"></i> Select Campaign Creative Category</label>
            <div class="row mt-2">
                <!-- Medium Rectangle -->
                <div class="col-md-3 mb-3">
                    <label class="w-100 h-100 cursor-pointer">
                        <input type="radio" name="Campaign[campaign_type]" value="MR" class="d-none type-radio" <?= $campaign->campaign_type === 'MR' ? 'checked' : '' ?> />
                        <div class="card border border-light-subtle rounded-4 p-3 text-center h-100 type-card hover-lift">
                            <i class="fa-regular fa-square fa-2x text-indigo mb-2"></i>
                            <div class="fw-bold text-dark">Medium Rectangle</div>
                            <span class="text-secondary small font-monospace mt-1">MR (300×250)</span>
                        </div>
                    </label>
                </div>
                <!-- Leaderboard -->
                <div class="col-md-3 mb-3">
                    <label class="w-100 h-100 cursor-pointer">
                        <input type="radio" name="Campaign[campaign_type]" value="LB" class="d-none type-radio" <?= $campaign->campaign_type === 'LB' ? 'checked' : '' ?> />
                        <div class="card border border-light-subtle rounded-4 p-3 text-center h-100 type-card hover-lift">
                            <i class="fa-solid fa-grip-lines fa-2x text-indigo mb-2"></i>
                            <div class="fw-bold text-dark">Leaderboard</div>
                            <span class="text-secondary small font-monospace mt-1">LB (up to 4 sizes)</span>
                        </div>
                    </label>
                </div>
                <!-- Newsletter -->
                <div class="col-md-3 mb-3">
                    <label class="w-100 h-100 cursor-pointer">
                        <input type="radio" name="Campaign[campaign_type]" value="NL" class="d-none type-radio" <?= $campaign->campaign_type === 'NL' ? 'checked' : '' ?> />
                        <div class="card border border-light-subtle rounded-4 p-3 text-center h-100 type-card hover-lift">
                            <i class="fa-regular fa-envelope fa-2x text-indigo mb-2"></i>
                            <div class="fw-bold text-dark">Newsletter</div>
                            <span class="text-secondary small font-monospace mt-1">NL (up to 2 sizes)</span>
                        </div>
                    </label>
                </div>
                <!-- Headline -->
                <div class="col-md-3 mb-3">
                    <label class="w-100 h-100 cursor-pointer">
                        <input type="radio" name="Campaign[campaign_type]" value="HL" class="d-none type-radio" <?= $campaign->campaign_type === 'HL' || empty($campaign->campaign_type) ? 'checked' : '' ?> />
                        <div class="card border border-light-subtle rounded-4 p-3 text-center h-100 type-card hover-lift">
                            <i class="fa-solid fa-rectangle-list fa-2x text-indigo mb-2"></i>
                            <div class="fw-bold text-dark">Headline / Large</div>
                            <span class="text-secondary small font-monospace mt-1">HL (up to 4 sizes)</span>
                        </div>
                    </label>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end mt-4">
            <?= Html::submitButton('Continue to Upload Assets <i class="fa-solid fa-arrow-right ms-2"></i>', [
                'class' => 'btn btn-premium px-5 py-2.5 shadow-sm'
            ]) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>

<style>
    .cursor-pointer {
        cursor: pointer;
    }
    
    .type-card {
        position: relative;
        transition: all 0.2s ease;
        border-width: 2px !important;
    }
    
    .type-radio:checked + .type-card {
        border-color: var(--primary-color) !important;
        background-color: rgba(190, 0, 22, 0.05) !important;
        box-shadow: 0 0 0 3px rgba(190, 0, 22, 0.15) !important;
    }

    .type-radio:checked + .type-card::before {
        content: "\f058"; /* FontAwesome circle-check */
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        position: absolute;
        top: 10px;
        right: 10px;
        color: var(--primary-color);
        font-size: 1.25rem;
    }
    
    .hover-lift:hover {
        transform: translateY(-3px);
    }
</style>

<!-- Auto-Save Javascript Block -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const campaignId = <?= $campaign->id ?: 'null' ?>;
        
        // Custom styling helper for clicked cards
        const cards = document.querySelectorAll('.type-card');
        const radios = document.querySelectorAll('.type-radio');
        
        // 30 Seconds Autosave timer
        setInterval(function() {
            // Gather form values
            const name = document.getElementById('campaign-name').value;
            const advertiser = document.getElementById('campaign-advertiser').value;
            const brand = document.getElementById('campaign-brand').value;
            const startDate = document.getElementById('campaign-start-date').value;
            const endDate = document.getElementById('campaign-end-date').value;
            
            let campaignType = 'HL';
            radios.forEach(radio => {
                if (radio.checked) campaignType = radio.value;
            });

            // Prevent empty autosaves
            if (!name) return;

            const data = {
                'campaign_id': campaignId,
                'Campaign[name]': name,
                'Campaign[advertiser]': advertiser,
                'Campaign[brand]': brand,
                'Campaign[start_date]': startDate,
                'Campaign[end_date]': endDate,
                'Campaign[campaign_type]': campaignType,
                '<?= Yii::$app->request->csrfParam ?>': '<?= Yii::$app->request->csrfToken ?>'
            };

            const statusLabel = document.getElementById('autosave-status');
            statusLabel.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Auto-saving draft...';

            fetch('<?= Url::to(['/campaign/autosave']) ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams(data)
            })
            .then(res => res.json())
            .then(res => {
                if (res.success) {
                    const time = new Date().toLocaleTimeString();
                    statusLabel.innerHTML = `<i class="fa-regular fa-circle-check me-1"></i> Saved draft at ${time}`;
                    if (res.campaign_code) {
                        const codeInput = document.getElementById('campaign-code');
                        if (codeInput) codeInput.value = res.campaign_code;
                    }
                } else {
                    statusLabel.innerHTML = '<span class="text-danger"><i class="fa-solid fa-circle-xmark me-1"></i> Auto-save failed</span>';
                }
            })
            .catch(() => {
                statusLabel.innerHTML = '<span class="text-danger"><i class="fa-solid fa-circle-xmark me-1"></i> Network error during draft save</span>';
            });
        }, 30000);
    });
</script>
