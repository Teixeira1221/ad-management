<?php

/** @var yii\web\View $this */
/** @var common\models\NotificationSetting[] $settings */

use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Webhooks & Alerts';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="outfit-font text-dark mb-1">Webhooks & Alerts Settings</h2>
        <p class="text-secondary small mb-0">Configure event triggers, email notification recipients lists, and Slack/Teams integrations.</p>
    </div>
</div>

<?php if (Yii::$app->session->hasFlash('success')): ?>
    <div class="alert alert-success border-0 shadow-sm mb-4">
        <i class="fa-solid fa-circle-check me-2"></i>
        <?= Html::encode(Yii::$app->session->getFlash('success')) ?>
    </div>
<?php endif; ?>

<div class="card border-0 glass-card shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Notification Event</th>
                        <th>Client Alerts</th>
                        <th>Admin Alerts</th>
                        <th>Admin Recipients List</th>
                        <th>Slack Webhook</th>
                        <th>Teams Webhook</th>
                        <th class="text-end">Configure</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($settings as $setting): ?>
                        <tr>
                            <td class="fw-bold text-dark text-capitalize">
                                <?= Html::encode(str_replace('_', ' ', $setting->notification_type)) ?>
                            </td>
                            <td>
                                <span class="badge bg-<?= $setting->is_client_enabled ? 'success' : 'secondary' ?>">
                                    <?= $setting->is_client_enabled ? 'ENABLED' : 'DISABLED' ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-<?= $setting->is_admin_enabled ? 'success' : 'secondary' ?>">
                                    <?= $setting->is_admin_enabled ? 'ENABLED' : 'DISABLED' ?>
                                </span>
                            </td>
                            <td class="small text-secondary font-monospace" style="max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                <?= Html::encode(implode(', ', $setting->getAdminRecipientsList())) ?>
                            </td>
                            <td>
                                <span class="badge bg-<?= $setting->slack_enabled ? 'indigo' : 'light text-secondary' ?>">
                                    <?= $setting->slack_enabled ? 'ACTIVE' : 'OFF' ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-<?= $setting->teams_enabled ? 'indigo' : 'light text-secondary' ?>">
                                    <?= $setting->teams_enabled ? 'ACTIVE' : 'OFF' ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="<?= Url::to(['/notification-settings/update', 'id' => $setting->id]) ?>" class="btn btn-sm btn-outline-indigo">
                                    <i class="fa-solid fa-gears me-1"></i> Edit Rule
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
