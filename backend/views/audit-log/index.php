<?php

/** @var yii\web\View $this */
/** @var common\models\AuditLog[] $logs */

use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'System Audit Logs';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="outfit-font text-dark mb-1">System Audit Logs</h2>
        <p class="text-secondary small mb-0">Full track trace logs of configurations edits, client profiles updates, and campaign status transitions.</p>
    </div>
</div>

<div class="card border-0 glass-card shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>Actor</th>
                        <th>Action</th>
                        <th>Entity Type</th>
                        <th>Entity ID</th>
                        <th>IP Address</th>
                        <th class="text-end">Compare Changes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($logs as $log): ?>
                        <tr>
                            <td class="font-monospace text-secondary small"><?= Html::encode($log->created_at) ?></td>
                            <td>
                                <div class="fw-semibold text-dark"><?= Html::encode($log->user->username ?? 'System / Anonymous') ?></div>
                                <span class="text-secondary small font-monospace" style="font-size: 0.7rem;"><?= Html::encode($log->user->role ?? 'system') ?></span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark font-monospace text-uppercase"><?= Html::encode($log->action) ?></span>
                            </td>
                            <td><?= Html::encode($log->entity_type) ?></td>
                            <td class="font-monospace text-secondary small">#<?= $log->entity_id ?></td>
                            <td class="font-monospace text-secondary small"><?= Html::encode($log->ip_address ?? 'N/A') ?></td>
                            <td class="text-end">
                                <a href="<?= Url::to(['/audit-log/view', 'id' => $log->id]) ?>" class="btn btn-sm btn-outline-indigo">
                                    <i class="fa-solid fa-code-compare me-1"></i> Diff Log
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
