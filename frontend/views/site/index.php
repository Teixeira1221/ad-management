<?php

/** @var yii\web\View $this */
/** @var int $totalCampaigns */
/** @var int $liveCount */
/** @var int $pendingCount */
/** @var int $draftCount */
/** @var common\models\Campaign[] $campaigns */

use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Dashboard';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="outfit-font text-dark mb-1">Welcome back, <?= Html::encode(Yii::$app->user->identity->username) ?>!</h2>
        <p class="text-secondary small mb-0">Manage and upload your advertising campaigns and assets.</p>
    </div>
    <div>
        <a href="<?= Url::to(['/campaign/create']) ?>" class="btn btn-premium shadow-sm">
            <i class="fa-solid fa-plus me-1"></i> New Campaign Wizard
        </a>
    </div>
</div>

<?php if (Yii::$app->user->identity->isAdmin()): ?>
    <div class="alert alert-info border-0 shadow-sm p-4 rounded-4 mb-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center">
                <i class="fa-solid fa-user-shield fa-2x text-info me-3 d-none d-sm-block"></i>
                <div>
                    <h5 class="outfit-font mb-1 text-info-emphasis">Administrative Access Detected</h5>
                    <p class="mb-0 text-secondary small">You are logged in with the <strong><?= strtoupper(Html::encode(Yii::$app->user->identity->role)) ?></strong> role. To evaluate campaigns, manage users, set webhooks, or view audit logs, please use the Administrative Portal.</p>
                </div>
            </div>
            <div>
                <a href="<?= Html::encode(Yii::$app->params['backendUrl']) ?>" class="btn btn-info btn-sm fw-semibold text-white px-3 py-2" target="_blank">
                    <i class="fa-solid fa-gauge me-1"></i> Open Admin Panel
                </a>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Stats Dashboard Grids -->
<div class="row mb-4">
    <div class="col-sm-6 col-xl-3 mb-3">
        <div class="card border-0 glass-card p-3 shadow-sm rounded-4 h-100">
            <div class="d-flex align-items-center">
                <div class="p-3 rounded-3 bg-light text-primary me-3">
                    <i class="fa-solid fa-layer-group fa-2x"></i>
                </div>
                <div>
                    <h6 class="text-secondary mb-1">Total Campaigns</h6>
                    <h3 class="mb-0 outfit-font fw-bold"><?= $totalCampaigns ?></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3 mb-3">
        <div class="card border-0 glass-card p-3 shadow-sm rounded-4 h-100">
            <div class="d-flex align-items-center">
                <div class="p-3 rounded-3 bg-light text-success me-3">
                    <i class="fa-solid fa-toggle-on fa-2x"></i>
                </div>
                <div>
                    <h6 class="text-secondary mb-1">Live/Active</h6>
                    <h3 class="mb-0 outfit-font fw-bold"><?= $liveCount ?></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3 mb-3">
        <div class="card border-0 glass-card p-3 shadow-sm rounded-4 h-100">
            <div class="d-flex align-items-center">
                <div class="p-3 rounded-3 bg-light text-warning me-3">
                    <i class="fa-solid fa-hourglass-start fa-2x"></i>
                </div>
                <div>
                    <h6 class="text-secondary mb-1">Submitted/Pending</h6>
                    <h3 class="mb-0 outfit-font fw-bold"><?= $pendingCount ?></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3 mb-3">
        <div class="card border-0 glass-card p-3 shadow-sm rounded-4 h-100">
            <div class="d-flex align-items-center">
                <div class="p-3 rounded-3 bg-light text-secondary me-3">
                    <i class="fa-solid fa-file-pen fa-2x"></i>
                </div>
                <div>
                    <h6 class="text-secondary mb-1">Drafts</h6>
                    <h3 class="mb-0 outfit-font fw-bold"><?= $draftCount ?></h3>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Campaigns List Table -->
<div class="card border-0 glass-card shadow-sm rounded-4">
    <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
        <h5 class="card-title text-dark mb-0"><i class="fa-solid fa-list me-2"></i> Recent Campaigns</h5>
    </div>
    <div class="card-body px-4 pb-4">
        <?php if (empty($campaigns)): ?>
            <div class="text-center py-5">
                <i class="fa-regular fa-folder-open text-muted fa-3x mb-3"></i>
                <h6>No campaigns created yet</h6>
                <p class="text-secondary small mb-3">Get started by creating your first advertising campaign wizard.</p>
                <a href="<?= Url::to(['/campaign/create']) ?>" class="btn btn-outline-primary btn-sm">
                    <i class="fa-solid fa-plus me-1"></i> Start Wizard
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light border-0">
                        <tr>
                            <th class="border-0">Campaign Code</th>
                            <th class="border-0">Campaign Name</th>
                            <th class="border-0">Type</th>
                            <th class="border-0">Flight Schedule</th>
                            <th class="border-0 text-center">Status</th>
                            <th class="border-0 text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($campaigns as $camp): ?>
                            <tr>
                                <td><code class="fw-semibold text-dark"><?= Html::encode($camp->campaign_code) ?></code></td>
                                <td>
                                    <div class="fw-bold"><?= Html::encode($camp->name) ?></div>
                                    <div class="text-secondary small"><?= Html::encode($camp->advertiser) ?> &bull; <?= Html::encode($camp->brand) ?></div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark font-monospace"><?= Html::encode($camp->campaign_type) ?></span>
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
                                    <a href="<?= Url::to(['/campaign/view', 'id' => $camp->id]) ?>" class="btn btn-sm btn-outline-secondary me-1" title="View details">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="<?= Url::to(['/campaign/duplicate', 'id' => $camp->id]) ?>" class="btn btn-sm btn-outline-primary" title="Clone Campaign">
                                        <i class="fa-solid fa-clone"></i>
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
