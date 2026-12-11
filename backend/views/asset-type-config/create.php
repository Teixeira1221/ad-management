<?php

/** @var yii\web\View $this */
/** @var common\models\AssetTypeConfig $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Add Creative Slot Configuration';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= Url::to(['/site/index']) ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= Url::to(['/asset-type-config/index']) ?>">Asset Configurations</a></li>
                <li class="breadcrumb-item active">New Config</li>
            </ol>
        </nav>
        <h2 class="outfit-font text-dark mb-0"><?= Html::encode($this->title) ?></h2>
    </div>
</div>

<div class="card border-0 glass-card p-4 shadow-sm rounded-4">
    <div class="card-body">
        <?php $form = ActiveForm::begin(); ?>

        <div class="row">
            <div class="col-md-6 mb-3">
                <?= $form->field($model, 'campaign_type')->dropDownList([
                    'MR' => 'Medium Rectangle (MR)',
                    'LB' => 'Leaderboard (LB)',
                    'NL' => 'Newsletter (NL)',
                    'HL' => 'Headline / Half Page (HL)'
                ], ['prompt' => 'Select flight campaign type...']) ?>
            </div>
            <div class="col-md-6 mb-3">
                <?= $form->field($model, 'asset_label')->textInput([
                    'placeholder' => 'e.g., Mobile Leaderboard Banner'
                ]) ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <?= $form->field($model, 'required_width')->textInput([
                    'type' => 'number',
                    'placeholder' => '320'
                ]) ?>
            </div>
            <div class="col-md-4 mb-3">
                <?= $form->field($model, 'required_height')->textInput([
                    'type' => 'number',
                    'placeholder' => '50'
                ]) ?>
            </div>
            <div class="col-md-4 mb-3">
                <?= $form->field($model, 'max_file_size_kb')->textInput([
                    'type' => 'number',
                    'placeholder' => '2048'
                ]) ?>
            </div>
        </div>

        <!-- Allowed MIME Types Checkboxes -->
        <div class="mb-4">
            <label class="form-label fw-semibold text-secondary">Allowed MIME Types</label>
            <div class="d-flex flex-wrap gap-3 mt-1">
                <?php 
                    $currentMimes = $model->getAllowedMimesList();
                    $allOptions = [
                        'image/jpeg' => 'JPG (image/jpeg)',
                        'image/png'  => 'PNG (image/png)',
                        'image/gif'  => 'GIF (image/gif)',
                        'image/webp' => 'WEBP (image/webp)',
                    ];
                    foreach ($allOptions as $mime => $label):
                ?>
                    <label class="form-check-label d-flex align-items-center">
                        <input type="checkbox" name="allowed_mimes[]" value="<?= $mime ?>" class="form-check-input me-2" <?= in_array($mime, $currentMimes, true) ? 'checked' : '' ?> />
                        <?= Html::encode($label) ?>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <?= $form->field($model, 'is_required')->checkbox() ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'is_active')->checkbox() ?>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="<?= Url::to(['/asset-type-config/index']) ?>" class="btn btn-outline-secondary px-4 py-2">Cancel</a>
            <?= Html::submitButton('Save Creative Slot Configuration', [
                'class' => 'btn btn-premium px-5 py-2 shadow-sm'
            ]) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
