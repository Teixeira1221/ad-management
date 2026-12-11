<?php

/** @var yii\web\View $this */
/** @var common\models\Campaign[] $campaigns */

use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Campaigns Review';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="outfit-font text-dark mb-1">Campaigns Review</h2>
        <p class="text-secondary small mb-0">Review creative packages and sync campaign details with Google Ad Manager.</p>
    </div>
    <div>
        <a href="<?= Url::to(['/campaign/export-csv']) ?>" class="btn btn-outline-success">
            <i class="fa-solid fa-file-excel me-1"></i> Export list (CSV)
        </a>
    </div>
</div>

<div class="card border-0 glass-card shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Campaign Code</th>
                        <th>Campaign Name</th>
                        <th>Type</th>
                        <th>Client Company</th>
                        <th>Flight Schedule</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Evaluate</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($campaigns as $camp): ?>
                        <tr>
                            <td><code class="text-dark font-monospace fw-semibold"><?= Html::encode($camp->campaign_code) ?></code></td>
                            <td>
                                <div class="fw-bold"><?= Html::encode($camp->name) ?></div>
                                <span class="text-secondary small"><?= Html::encode($camp->advertiser) ?> &bull; <?= Html::encode($camp->brand) ?></span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark font-monospace"><?= Html::encode($camp->campaign_type) ?></span>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark"><?= Html::encode($camp->company->name) ?></div>
                                <span class="text-secondary small">Created by: <?= Html::encode($camp->creator->username) ?></span>
                            </td>
                            <td class="small">
                                <i class="fa-regular fa-calendar me-1 text-secondary"></i>
                                <?= Html::encode($camp->start_date) ?> &rarr; <?= Html::encode($camp->end_date) ?>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-custom <?= $camp->getStatusBadgeClass() ?>">
                                    <?= Html::encode($camp->getStatusLabel()) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="<?= Url::to(['/campaign/view', 'id' => $camp->id]) ?>" class="btn btn-sm btn-outline-indigo">
                                    <i class="fa-solid fa-clipboard-check me-1"></i> Evaluate Creatives
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
