<?php

/** @var yii\web\View $this */
/** @var common\models\Company[] $companies */

use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Client Profiles';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="outfit-font text-dark mb-1">Client Profiles</h2>
        <p class="text-secondary small mb-0">Evaluate client company registration requests and statuses.</p>
    </div>
</div>

<div class="card border-0 glass-card shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Company ID</th>
                        <th>Name</th>
                        <th>Tax ID / Registry</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Registered Date</th>
                        <th class="text-end">Evaluate</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($companies as $comp): ?>
                        <tr>
                            <td class="font-monospace text-secondary small">#<?= $comp->id ?></td>
                            <td class="fw-bold text-dark"><?= Html::encode($comp->name) ?></td>
                            <td><?= Html::encode($comp->tax_id ?? 'N/A') ?></td>
                            <td><?= Html::encode($comp->phone ?? 'N/A') ?></td>
                            <td>
                                <span class="badge badge-custom <?= $comp->getStatusBadgeClass() ?>">
                                    <?= Html::encode(strtoupper($comp->status)) ?>
                                </span>
                            </td>
                            <td class="small text-secondary"><?= Html::encode($comp->created_at) ?></td>
                            <td class="text-end">
                                <a href="<?= Url::to(['/company/view', 'id' => $comp->id]) ?>" class="btn btn-sm btn-outline-indigo">
                                    <i class="fa-solid fa-user-check me-1"></i> Review Profile
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
