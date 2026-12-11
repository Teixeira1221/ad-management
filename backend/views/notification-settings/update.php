<?php

/** @var yii\web\View $this */
/** @var common\models\NotificationSetting $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Configure Notification: ' . str_replace('_', ' ', $model->notification_type);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= Url::to(['/site/index']) ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= Url::to(['/notification-settings/index']) ?>">Webhooks & Alerts</a></li>
                <li class="breadcrumb-item active">Configure</li>
            </ol>
        </nav>
        <h2 class="outfit-font text-dark mb-0 text-capitalize"><?= Html::encode($this->title) ?></h2>
    </div>
</div>

<div class="card border-0 glass-card p-4 shadow-sm rounded-4">
    <div class="card-body">
        <?php $form = ActiveForm::begin([
            'id' => 'notification-setting-form',
        ]); ?>

        <h5 class="border-bottom pb-2 mb-3 text-secondary outfit-font">
            <i class="fa-solid fa-users me-2"></i> Client & Admin Alert Toggles
        </h5>
        <div class="row mb-4">
            <div class="col-md-6 mb-2">
                <?= $form->field($model, 'is_client_enabled')->checkbox()->label('Enable Client Notification alerts') ?>
                <div class="text-secondary small ps-4" style="margin-top: -10px;">
                    Sends email alerts and dashboard notification items directly to the client company creators.
                </div>
            </div>
            <div class="col-md-6 mb-2">
                <?= $form->field($model, 'is_admin_enabled')->checkbox()->label('Enable Administrator Email alerts') ?>
                <div class="text-secondary small ps-4" style="margin-top: -10px;">
                    Dispatches notifications to the administration list configured below.
                </div>
            </div>
        </div>

        <h5 class="border-bottom pb-2 mb-3 mt-4 text-secondary outfit-font">
            <i class="fa-solid fa-envelope-open-text me-2"></i> Admin Recipient List
        </h5>
        <div class="mb-4">
            <?= $form->field($model, 'admin_recipients')->textarea([
                'rows' => 2,
                'placeholder' => 'admin@company.com, support@company.com'
            ])->label('Admin Emails List (Comma-separated)') ?>
            <div class="text-secondary small">
                Separate multiple administration email recipients using commas.
            </div>
        </div>

        <h5 class="border-bottom pb-2 mb-3 mt-4 text-secondary outfit-font">
            <i class="fa-solid fa-cloud-bolt me-2"></i> External Webhook Integrations
        </h5>
        <div class="row mb-4">
            <div class="col-md-6 mb-2">
                <?= $form->field($model, 'slack_enabled')->checkbox()->label('Enable Slack Webhook Alert') ?>
                <div class="text-secondary small ps-4" style="margin-top: -10px;">
                    Sends real-time event updates to the channel URL configured in your environment variable settings.
                </div>
            </div>
            <div class="col-md-6 mb-2">
                <?= $form->field($model, 'teams_enabled')->checkbox()->label('Enable MS Teams Webhook Alert') ?>
                <div class="text-secondary small ps-4" style="margin-top: -10px;">
                    Integrates message card notifications into Microsoft Teams groups channels.
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="<?= Url::to(['/notification-settings/index']) ?>" class="btn btn-outline-secondary px-4 py-2">Cancel</a>
            <?= Html::submitButton('Save Notification Configurations', [
                'class' => 'btn btn-premium px-5 py-2 shadow-sm'
            ]) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
