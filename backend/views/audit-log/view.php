<?php

/** @var yii\web\View $this */
/** @var common\models\AuditLog $model */
/** @var array $changes */

use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Audit Diff Record: #' . $model->id;
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= Url::to(['/site/index']) ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= Url::to(['/audit-log/index']) ?>">Audit Logs</a></li>
                <li class="breadcrumb-item active">Diff</li>
            </ol>
        </nav>
        <h2 class="outfit-font text-dark mb-0"><?= Html::encode($this->title) ?></h2>
    </div>
</div>

<div class="row">
    <!-- Log metadata card -->
    <div class="col-lg-4 mb-4">
        <div class="card border-0 glass-card p-4 shadow-sm rounded-4 h-100">
            <h5 class="outfit-font text-dark mb-3"><i class="fa-solid fa-circle-info me-2 text-indigo"></i> Event Details</h5>
            <table class="table align-middle mb-0">
                <tbody>
                    <tr>
                        <td class="text-secondary border-0 ps-0 w-35 small">Trigger Date:</td>
                        <td class="font-monospace border-0 text-dark small"><?= Html::encode($model->created_at) ?></td>
                    </tr>
                    <tr>
                        <td class="text-secondary border-bottom ps-0 small">Actor:</td>
                        <td class="border-bottom text-dark fw-semibold"><?= Html::encode($model->user->username ?? 'System/Cron') ?></td>
                    </tr>
                    <tr>
                        <td class="text-secondary border-bottom ps-0 small">Action:</td>
                        <td class="border-bottom"><span class="badge bg-light text-dark font-monospace text-uppercase"><?= Html::encode($model->action) ?></span></td>
                    </tr>
                    <tr>
                        <td class="text-secondary border-bottom ps-0 small">Entity:</td>
                        <td class="border-bottom text-dark"><?= Html::encode($model->entity_type) ?> #<?= $model->entity_id ?></td>
                    </tr>
                    <tr>
                        <td class="text-secondary border-bottom ps-0 small">IP Address:</td>
                        <td class="border-bottom font-monospace text-dark small"><?= Html::encode($model->ip_address ?? 'N/A') ?></td>
                    </tr>
                    <tr>
                        <td class="text-secondary border-0 ps-0 small">User Agent:</td>
                        <td class="border-0 text-secondary small" style="word-break: break-all; max-width: 150px;"><?= Html::encode($model->user_agent ?? 'N/A') ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Side-by-side JSON Diff card -->
    <div class="col-lg-8 mb-4">
        <div class="card border-0 glass-card p-4 shadow-sm rounded-4 h-100">
            <h5 class="outfit-font text-dark mb-3"><i class="fa-solid fa-code-compare me-2 text-indigo"></i> Modifications Diff</h5>
            
            <?php if (empty($changes)): ?>
                <div class="text-center py-5 text-secondary">
                    <i class="fa-solid fa-square-minus fa-3x mb-3 text-muted"></i>
                    <h6>No property modifications recorded</h6>
                    <p class="small">The record was created or no parameters values changed.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="20%">Attribute Key</th>
                                <th width="40%" class="text-danger-emphasis"><i class="fa-solid fa-square-minus me-1"></i> Original State (Old)</th>
                                <th width="40%" class="text-success-emphasis"><i class="fa-solid fa-square-plus me-1"></i> Updated State (New)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($changes as $key => $diff): ?>
                                <tr>
                                    <td class="font-monospace fw-bold text-dark small"><?= Html::encode($key) ?></td>
                                    <td class="bg-danger-subtle text-danger-emphasis font-monospace small" style="word-break: break-all;">
                                        <?= Html::encode($diff['old'] ?? 'NULL') ?>
                                    </td>
                                    <td class="bg-success-subtle text-success-emphasis font-monospace small" style="word-break: break-all;">
                                        <?= Html::encode($diff['new'] ?? 'NULL') ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
