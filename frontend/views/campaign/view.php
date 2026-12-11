<?php

/** @var yii\web\View $this */
/** @var common\models\Campaign $model */

use yii\bootstrap5\Html;
use yii\helpers\Url;
use common\models\Campaign;

$this->title = 'Campaign: ' . $model->name;
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= Url::to(['/site/index']) ?>">Dashboard</a></li>
                <li class="breadcrumb-item active">Campaign Details</li>
            </ol>
        </nav>
        <h2 class="outfit-font text-dark mb-0">Campaign: <?= Html::encode($model->name) ?></h2>
        <span class="text-secondary small font-monospace">Code: <?= Html::encode($model->campaign_code) ?></span>
    </div>
    
    <!-- Action buttons -->
    <div class="d-flex gap-2">
        <a href="<?= Url::to(['/campaign/download-pdf', 'id' => $model->id]) ?>" class="btn btn-outline-danger">
            <i class="fa-solid fa-file-pdf me-1"></i> PDF Summary
        </a>
        <a href="<?= Url::to(['/campaign/download-zip', 'id' => $model->id]) ?>" class="btn btn-outline-dark">
            <i class="fa-solid fa-file-archive me-1"></i> Creative Bundle (ZIP)
        </a>
        <?php if ($model->isEditable()): ?>
            <a href="<?= Url::to(['/campaign/create', 'id' => $model->id, 'step' => 1]) ?>" class="btn btn-primary">
                <i class="fa-solid fa-edit me-1"></i> Edit Campaign
            </a>
        <?php endif; ?>
        <a href="<?= Url::to(['/campaign/duplicate', 'id' => $model->id]) ?>" class="btn btn-premium shadow-sm">
            <i class="fa-solid fa-clone me-1"></i> Duplicate
        </a>
    </div>
</div>

<?php if ($model->status === Campaign::STATUS_CHANGES_REQUESTED): ?>
    <?php
        // Get changes requested reason: prefer admin_notes, fallback to status history note
        $changesReason = $model->admin_notes;
        if (empty($changesReason)) {
            $changesHistory = \common\models\CampaignStatusHistory::find()
                ->where(['campaign_id' => $model->id, 'to_status' => Campaign::STATUS_CHANGES_REQUESTED])
                ->orderBy(['created_at' => SORT_DESC])
                ->one();
            $changesReason = $changesHistory ? $changesHistory->note : null;
        }
    ?>
    <?php if (!empty($changesReason)): ?>
    <div class="alert alert-warning border-0 shadow-sm p-4 rounded-4 mb-4">
        <div class="d-flex">
            <div class="me-3">
                <i class="fa-solid fa-circle-exclamation fa-2x text-warning"></i>
            </div>
            <div>
                <h5 class="outfit-font mb-1 text-warning-emphasis">Modifications Requested by Administrator</h5>
                <p class="mb-0 text-secondary"><?= Html::encode($changesReason) ?></p>
                <div class="mt-3">
                    <a href="<?= Url::to(['/campaign/create', 'id' => $model->id, 'step' => 2]) ?>" class="btn btn-warning btn-sm fw-semibold text-dark">
                        <i class="fa-solid fa-upload me-1"></i> Re-upload Creatives
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
<?php endif; ?>

<?php if ($model->status === Campaign::STATUS_REJECTED): ?>
    <?php
        // Get rejection reason: prefer admin_notes, fallback to status history note
        $rejectionReason = $model->admin_notes;
        if (empty($rejectionReason)) {
            $rejectionHistory = \common\models\CampaignStatusHistory::find()
                ->where(['campaign_id' => $model->id, 'to_status' => Campaign::STATUS_REJECTED])
                ->orderBy(['created_at' => SORT_DESC])
                ->one();
            $rejectionReason = $rejectionHistory ? $rejectionHistory->note : null;
        }
    ?>
    <?php if (!empty($rejectionReason)): ?>
    <div class="alert alert-danger border-0 shadow-sm p-4 rounded-4 mb-4">
        <div class="d-flex">
            <div class="me-3">
                <i class="fa-solid fa-circle-xmark fa-2x text-danger"></i>
            </div>
            <div>
                <h5 class="outfit-font mb-1 text-danger-emphasis">Campaign Rejected</h5>
                <p class="mb-0 text-secondary"><?= Html::encode($rejectionReason) ?></p>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="alert alert-danger border-0 shadow-sm p-4 rounded-4 mb-4">
        <div class="d-flex align-items-center">
            <i class="fa-solid fa-circle-xmark fa-2x text-danger me-3"></i>
            <div>
                <h5 class="outfit-font mb-0 text-danger-emphasis">Campaign Rejected</h5>
                <p class="mb-0 text-secondary small">This campaign has been rejected. Please contact the administrator for details.</p>
            </div>
        </div>
    </div>
    <?php endif; ?>
<?php endif; ?>

<div class="row">
    <!-- Creatives List and Details -->
    <div class="col-lg-8 mb-4">
        <div class="card border-0 glass-card shadow-sm rounded-4 mb-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="card-title text-dark mb-0"><i class="fa-solid fa-circle-info me-2 text-indigo"></i> General Information</h5>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="row text-secondary">
                    <div class="col-sm-6 col-md-4 mb-3">
                        <small class="text-uppercase text-muted">Advertiser / Brand</small>
                        <div class="text-dark fw-semibold"><?= Html::encode($model->advertiser) ?> &bull; <?= Html::encode($model->brand) ?></div>
                    </div>
                    <div class="col-sm-6 col-md-4 mb-3">
                        <small class="text-uppercase text-muted">Campaign Type</small>
                        <div class="text-dark fw-semibold"><?= Html::encode($model->getTypeLabel()) ?> (<?= Html::encode($model->campaign_type) ?>)</div>
                    </div>
                    <div class="col-sm-6 col-md-4 mb-3">
                        <small class="text-uppercase text-muted">Workflow Status</small>
                        <div>
                            <span class="badge badge-custom <?= $model->getStatusBadgeClass() ?>">
                                <?= Html::encode($model->getStatusLabel()) ?>
                            </span>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-4 mb-3">
                        <small class="text-uppercase text-muted">Start Flight Date</small>
                        <div class="text-dark fw-semibold"><i class="fa-regular fa-calendar me-1"></i> <?= Html::encode($model->start_date) ?></div>
                    </div>
                    <div class="col-sm-6 col-md-4 mb-3">
                        <small class="text-uppercase text-muted">End Flight Date</small>
                        <div class="text-dark fw-semibold"><i class="fa-regular fa-calendar me-1"></i> <?= Html::encode($model->end_date) ?></div>
                    </div>
                    <div class="col-sm-6 col-md-4 mb-3">
                        <small class="text-uppercase text-muted">Created By</small>
                        <div class="text-dark fw-semibold"><i class="fa-regular fa-user me-1"></i> <?= Html::encode($model->creator->username) ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 glass-card shadow-sm rounded-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h5 class="card-title text-dark mb-0"><i class="fa-solid fa-photo-film me-2 text-indigo"></i> Creative Assets</h5>
                <span class="text-secondary small"><?= count($model->assets) ?> creatives uploaded</span>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light border-0">
                            <tr>
                                <th class="border-0">Creative Slot</th>
                                <th class="border-0">MIME / Dimensions</th>
                                <th class="border-0">File Size</th>
                                <th class="border-0">Target URL & UTMs</th>
                                <th class="border-0 text-center">Preview</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($model->assets as $asset): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold"><?= Html::encode($asset->assetTypeConfig->asset_label) ?></div>
                                        <div class="text-secondary small font-monospace"><?= Html::encode($asset->original_filename) ?></div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark font-monospace"><?= Html::encode($asset->getDimensions()) ?></span>
                                        <div class="text-secondary small font-monospace mt-1"><?= Html::encode($asset->mime_type) ?></div>
                                    </td>
                                    <td class="font-monospace text-secondary small">
                                        <?= Html::encode($asset->getFileSizeFormatted()) ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($asset->target_url)): ?>
                                            <div class="text-indigo text-truncate" style="max-width: 250px;" title="<?= Html::encode($asset->target_url) ?>">
                                                <a href="<?= Html::encode($asset->target_url) ?>" target="_blank" class="text-decoration-none">
                                                    <i class="fa-solid fa-link me-1"></i> <?= Html::encode($asset->target_url) ?>
                                                </a>
                                            </div>
                                            
                                            <?php 
                                                $utms = json_decode($asset->utm_parameters, true);
                                                if (!empty($utms)):
                                            ?>
                                                <div class="mt-1 d-flex flex-wrap gap-1">
                                                    <?php foreach ($utms as $key => $val): ?>
                                                        <?php if (!empty($val)): ?>
                                                            <span class="badge bg-light text-secondary font-monospace" style="font-size: 0.65rem;">
                                                                <?= Html::encode(str_replace('utm_', '', $key)) ?>: <?= Html::encode($val) ?>
                                                            </span>
                                                        <?php endif; ?>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted small">No target URL set</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if (!empty($asset->mime_type) && str_starts_with($asset->mime_type, 'image/')): ?>
                                            <img src="<?= Url::to(ltrim($asset->file_path, '/'), true) ?>" class="img-thumbnail" style="max-width: 100px; max-height: 60px;" alt="preview" />
                                        <?php else: ?>
                                            <span class="text-muted small font-monospace">No preview</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Sidebar Status Log -->
    <div class="col-lg-4 mb-4">
        <!-- GAM Sync details (Phase 2 Prep) -->
        <div class="card border-0 glass-card shadow-sm rounded-4 mb-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="card-title text-dark mb-0"><i class="fa-brands fa-google me-2 text-indigo"></i> GAM Line Items</h5>
            </div>
            <div class="card-body px-4 pb-4">
                <?php if (empty($model->lineItems)): ?>
                    <div class="text-center py-3 text-secondary">
                        <i class="fa-solid fa-cloud-arrow-up fa-2x text-muted mb-2"></i>
                        <p class="small mb-0">GAM synchronization is initialized automatically upon campaign approval.</p>
                    </div>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($model->lineItems as $item): ?>
                            <li class="list-group-item bg-transparent px-0 border-0 d-flex justify-content-between align-items-center">
                                <div class="text-truncate me-2" style="max-width: 70%;">
                                    <div class="fw-semibold text-dark text-truncate small" title="<?= Html::encode($item->name) ?>"><?= Html::encode($item->name) ?></div>
                                    <span class="font-monospace text-secondary" style="font-size: 0.7rem;"><?= Html::encode($item->gam_line_item_id ?? 'No GAM sync ID') ?></span>
                                </div>
                                <span class="badge bg-<?= $item->status === 'synced' ? 'success' : ($item->status === 'error' ? 'danger' : 'warning') ?> font-monospace text-uppercase" style="font-size: 0.65rem;">
                                    <?= Html::encode($item->status) ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>

        <div class="card border-0 glass-card shadow-sm rounded-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="card-title text-dark mb-0"><i class="fa-solid fa-clock-rotate-left me-2 text-indigo"></i> Activity History</h5>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="position-relative ps-4 border-start border-light-subtle">
                    <?php foreach ($model->statusHistory as $index => $history): ?>
                        <div class="position-relative mb-4">
                            <span class="position-absolute bg-white rounded-circle border border-primary-subtle text-primary d-flex align-items-center justify-content-center" style="left: -33px; top: 2px; width: 18px; height: 18px; z-index: 2;">
                                <i class="fa-solid fa-circle fa-2xs" style="font-size: 0.5rem;"></i>
                            </span>
                            <div class="small fw-bold text-dark">
                                Status: <?= Html::encode(Campaign::getStatusLabels()[$history->to_status] ?? $history->to_status) ?>
                            </div>
                            <div class="text-secondary small">
                                <i class="fa-regular fa-user me-1"></i> <?= Html::encode($history->changedByUser->username ?? 'System') ?>
                            </div>
                            <div class="text-muted small mt-1 font-monospace" style="font-size: 0.75rem;">
                                <i class="fa-regular fa-clock me-1"></i> <?= Html::encode($history->created_at) ?>
                            </div>
                            <?php if (!empty($history->note)): ?>
                                <div class="p-2 bg-light rounded-3 mt-2 text-secondary small" style="font-style: italic;">
                                    <?= Html::encode($history->note) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
