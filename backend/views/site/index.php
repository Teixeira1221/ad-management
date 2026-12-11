<?php

/** @var yii\web\View $this */
/** @var int $pendingCompanies */
/** @var int $inReviewCampaigns */
/** @var int $activeCompanies */
/** @var int $liveCampaigns */
/** @var common\models\Campaign[] $recentCampaigns */
/** @var common\models\Company[] $recentCompanies */

use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Administrative Dashboard';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="outfit-font text-dark mb-1">Administrative Dashboard</h2>
        <p class="text-secondary small mb-0">Overview of creative submissions, client profile registrations, and configuration toggles.</p>
    </div>
</div>

<!-- Stats Grid -->
<div class="row mb-4">
    <div class="col-sm-6 col-xl-3 mb-3">
        <div class="card border-0 glass-card p-3 shadow-sm rounded-4 h-100">
            <div class="d-flex align-items-center">
                <div class="p-3 rounded-3 bg-warning-subtle text-warning me-3">
                    <i class="fa-solid fa-hotel fa-2x"></i>
                </div>
                <div>
                    <h6 class="text-secondary mb-1">Pending Clients</h6>
                    <h3 class="mb-0 outfit-font fw-bold text-warning-emphasis"><?= $pendingCompanies ?></h3>
                </div>
            </div>
            <a href="<?= Url::to(['/company/index']) ?>" class="stretched-link"></a>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3 mb-3">
        <div class="card border-0 glass-card p-3 shadow-sm rounded-4 h-100">
            <div class="d-flex align-items-center">
                <div class="p-3 rounded-3 bg-primary-subtle text-primary me-3">
                    <i class="fa-solid fa-hourglass-start fa-2x"></i>
                </div>
                <div>
                    <h6 class="text-secondary mb-1">Campaigns In Review</h6>
                    <h3 class="mb-0 outfit-font fw-bold text-primary-emphasis"><?= $inReviewCampaigns ?></h3>
                </div>
            </div>
            <a href="<?= Url::to(['/campaign/index']) ?>" class="stretched-link"></a>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3 mb-3">
        <div class="card border-0 glass-card p-3 shadow-sm rounded-4 h-100">
            <div class="d-flex align-items-center">
                <div class="p-3 rounded-3 bg-success-subtle text-success me-3">
                    <i class="fa-solid fa-users fa-2x"></i>
                </div>
                <div>
                    <h6 class="text-secondary mb-1">Active Companies</h6>
                    <h3 class="mb-0 outfit-font fw-bold text-success-emphasis"><?= $activeCompanies ?></h3>
                </div>
            </div>
            <a href="<?= Url::to(['/company/index']) ?>" class="stretched-link"></a>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3 mb-3">
        <div class="card border-0 glass-card p-3 shadow-sm rounded-4 h-100">
            <div class="d-flex align-items-center">
                <div class="p-3 rounded-3 bg-info-subtle text-info me-3">
                    <i class="fa-solid fa-bullseye fa-2x"></i>
                </div>
                <div>
                    <h6 class="text-secondary mb-1">Live Campaigns</h6>
                    <h3 class="mb-0 outfit-font fw-bold text-info-emphasis"><?= $liveCampaigns ?></h3>
                </div>
            </div>
            <a href="<?= Url::to(['/campaign/index']) ?>" class="stretched-link"></a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Campaigns -->
    <div class="col-lg-6 mb-4">
        <div class="card border-0 glass-card shadow-sm rounded-4 h-100">
            <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h5 class="card-title text-dark mb-0 outfit-font"><i class="fa-solid fa-clock-rotate-left me-2 text-indigo"></i> Recent Campaign Submissions</h5>
                <a href="<?= Url::to(['/campaign/index']) ?>" class="btn btn-link text-indigo btn-sm fw-semibold text-decoration-none">View All</a>
            </div>
            <div class="card-body px-4 pb-4">
                <?php if (empty($recentCampaigns)): ?>
                    <div class="text-center py-5 text-secondary">
                        No submissions received yet.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Name</th>
                                    <th>Status</th>
                                    <th class="text-end">Review</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentCampaigns as $rc): ?>
                                    <tr>
                                        <td><code class="text-dark small font-monospace"><?= Html::encode($rc->campaign_code) ?></code></td>
                                        <td>
                                            <div class="fw-bold small"><?= Html::encode($rc->name) ?></div>
                                            <span class="text-secondary small" style="font-size: 0.75rem;"><?= Html::encode($rc->company->name) ?></span>
                                        </td>
                                        <td>
                                            <span class="badge badge-custom <?= $rc->getStatusBadgeClass() ?>" style="font-size: 0.65rem;">
                                                <?= Html::encode($rc->getStatusLabel()) ?>
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <a href="<?= Url::to(['/campaign/view', 'id' => $rc->id]) ?>" class="btn btn-sm btn-outline-indigo">
                                                <i class="fa-solid fa-magnifying-glass"></i>
                                            </a>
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

    <!-- Recent Registrations -->
    <div class="col-lg-6 mb-4">
        <div class="card border-0 glass-card shadow-sm rounded-4 h-100">
            <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h5 class="card-title text-dark mb-0 outfit-font"><i class="fa-solid fa-building-circle-check me-2 text-indigo"></i> Recent Company Registrations</h5>
                <a href="<?= Url::to(['/company/index']) ?>" class="btn btn-link text-indigo btn-sm fw-semibold text-decoration-none">View All</a>
            </div>
            <div class="card-body px-4 pb-4">
                <?php if (empty($recentCompanies)): ?>
                    <div class="text-center py-5 text-secondary">
                        No registration profiles found.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Company Name</th>
                                    <th>Status</th>
                                    <th class="text-end">Evaluate</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentCompanies as $comp): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold small"><?= Html::encode($comp->name) ?></div>
                                            <span class="text-secondary font-monospace" style="font-size: 0.75rem;">Tax ID: <?= Html::encode($comp->tax_id ?? 'N/A') ?></span>
                                        </td>
                                        <td>
                                            <span class="badge badge-custom <?= $comp->getStatusBadgeClass() ?>" style="font-size: 0.65rem;">
                                                <?= Html::encode(strtoupper($comp->status)) ?>
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <a href="<?= Url::to(['/company/view', 'id' => $comp->id]) ?>" class="btn btn-sm btn-outline-indigo">
                                                <i class="fa-solid fa-user-check"></i>
                                            </a>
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
</div>
