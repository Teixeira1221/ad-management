<?php

/** @var yii\web\View $this */
/** @var common\models\Campaign $model */

use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Evaluate Campaign: ' . $model->name;
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= Url::to(['/site/index']) ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= Url::to(['/campaign/index']) ?>">Campaigns</a></li>
                <li class="breadcrumb-item active">Evaluation</li>
            </ol>
        </nav>
        <h2 class="outfit-font text-dark mb-0"><?= Html::encode($model->name) ?></h2>
        <span class="text-secondary small font-monospace">Code: <?= Html::encode($model->campaign_code) ?></span>
    </div>

    <!-- Transition Actions -->
    <div class="d-flex gap-2">
        <?php if ($model->status === \common\models\Campaign::STATUS_SUBMITTED): ?>
            <a href="<?= Url::to(['/campaign/transition', 'id' => $model->id, 'status' => \common\models\Campaign::STATUS_IN_REVIEW]) ?>" class="btn btn-outline-info" data-method="post">
                <i class="fa-solid fa-spinner me-1"></i> Start Review
            </a>
        <?php endif; ?>

        <?php if ($model->status === \common\models\Campaign::STATUS_IN_REVIEW): ?>
            <!-- Approved trigger -->
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#approveModal">
                <i class="fa-solid fa-circle-check me-1"></i> Approve Campaign
            </button>
            
            <!-- Changes Requested trigger -->
            <button type="button" class="btn btn-warning text-dark" data-bs-toggle="modal" data-bs-target="#changesModal">
                <i class="fa-solid fa-comment-medical me-1"></i> Request Changes
            </button>

            <!-- Reject trigger -->
            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">
                <i class="fa-solid fa-circle-xmark me-1"></i> Reject Campaign
            </button>
        <?php endif; ?>

        <?php if ($model->status === \common\models\Campaign::STATUS_APPROVED): ?>
            <a href="<?= Url::to(['/campaign/transition', 'id' => $model->id, 'status' => \common\models\Campaign::STATUS_LIVE]) ?>" class="btn btn-success" data-method="post">
                <i class="fa-solid fa-circle-play me-1"></i> Publish Live
            </a>
        <?php endif; ?>

        <?php if (Yii::$app->user->identity->isSuperAdmin() && in_array($model->status, [\common\models\Campaign::STATUS_REJECTED, \common\models\Campaign::STATUS_EXPIRED], true)): ?>
            <a href="<?= Url::to(['/campaign/transition', 'id' => $model->id, 'status' => \common\models\Campaign::STATUS_ARCHIVED]) ?>" class="btn btn-dark" data-method="post" onclick="return confirm('Are you sure you want to permanently archive this campaign? This is an irreversible terminal action.')">
                <i class="fa-solid fa-box-archive me-1"></i> Archive Campaign
            </a>
        <?php endif; ?>

        <?php if ($model->canTransitionTo(\common\models\Campaign::STATUS_CANCELLED)): ?>
            <a href="<?= Url::to(['/campaign/transition', 'id' => $model->id, 'status' => \common\models\Campaign::STATUS_CANCELLED]) ?>" class="btn btn-outline-danger" data-method="post" onclick="return confirm('Are you sure you want to cancel this campaign?')">
                <i class="fa-solid fa-ban me-1"></i> Cancel Campaign
            </a>
        <?php endif; ?>
    </div>
</div>

<?php if (Yii::$app->session->hasFlash('success')): ?>
    <div class="alert alert-success border-0 shadow-sm mb-4">
        <i class="fa-solid fa-circle-check me-2"></i>
        <?= Html::encode(Yii::$app->session->getFlash('success')) ?>
    </div>
<?php endif; ?>

<?php if (Yii::$app->session->hasFlash('error')): ?>
    <div class="alert alert-danger border-0 shadow-sm mb-4">
        <i class="fa-solid fa-circle-exclamation me-2"></i>
        <?= Html::encode(Yii::$app->session->getFlash('error')) ?>
    </div>
<?php endif; ?>

<div class="row">
    <!-- Creatives List details -->
    <div class="col-lg-8 mb-4">
        <div class="card border-0 glass-card shadow-sm rounded-4 mb-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="card-title text-dark mb-0 outfit-font"><i class="fa-solid fa-circle-info me-2 text-indigo"></i> General Information</h5>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="row text-secondary">
                    <div class="col-sm-6 col-md-4 mb-3">
                        <small class="text-uppercase text-muted">Client Company</small>
                        <div class="text-dark fw-semibold"><?= Html::encode($model->company->name) ?></div>
                    </div>
                    <div class="col-sm-6 col-md-4 mb-3">
                        <small class="text-uppercase text-muted">Advertiser / Brand</small>
                        <div class="text-dark fw-semibold"><?= Html::encode($model->advertiser) ?> &bull; <?= Html::encode($model->brand) ?></div>
                    </div>
                    <div class="col-sm-6 col-md-4 mb-3">
                        <small class="text-uppercase text-muted">Campaign Type</small>
                        <div class="text-dark fw-semibold"><?= Html::encode($model->getTypeLabel()) ?> (<?= Html::encode($model->campaign_type) ?>)</div>
                    </div>
                    <div class="col-sm-6 col-md-4 mb-3">
                        <small class="text-uppercase text-muted">Flight Schedule</small>
                        <div class="text-dark fw-semibold"><i class="fa-regular fa-calendar me-1"></i> <?= Html::encode($model->start_date) ?> &rarr; <?= Html::encode($model->end_date) ?></div>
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
                        <small class="text-uppercase text-muted">Submitter</small>
                        <div class="text-dark fw-semibold"><i class="fa-regular fa-user me-1"></i> <?= Html::encode($model->creator->username) ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 glass-card shadow-sm rounded-4 mb-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="card-title text-dark mb-0 outfit-font"><i class="fa-solid fa-photo-film me-2 text-indigo"></i> Creative Assets Packages</h5>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Creative Slot</th>
                                <th>MIME / Dimensions</th>
                                <th>File Size</th>
                                <th>Target URL & UTMs</th>
                                <th class="text-center">Preview</th>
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
                                            <div class="text-indigo text-truncate" style="max-width: 200px;" title="<?= Html::encode($asset->target_url) ?>">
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
                                        <?php if (str_starts_with($asset->mime_type, 'image/')): ?>
                                            <img src="<?= Url::to('/' . $asset->file_path) ?>" class="img-thumbnail" style="max-width: 100px; max-height: 60px;" alt="preview" />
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

        <!-- Audit log upload history -->
        <div class="card border-0 glass-card shadow-sm rounded-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="card-title text-dark mb-0 outfit-font"><i class="fa-solid fa-receipt me-2 text-indigo"></i> Asset Upload Log History</h5>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Date / Time</th>
                                <th>Actor</th>
                                <th>Filename</th>
                                <th>Status</th>
                                <th>Errors Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($model->uploadLogs as $ul): ?>
                                <tr>
                                    <td class="small text-secondary font-monospace"><?= Html::encode($ul->created_at) ?></td>
                                    <td class="small text-secondary"><?= Html::encode($ul->uploader->username) ?></td>
                                    <td class="small fw-semibold"><?= Html::encode($ul->original_filename) ?></td>
                                    <td>
                                        <span class="badge bg-<?= $ul->status === 'success' ? 'success' : 'danger' ?> text-uppercase small" style="font-size: 0.65rem;">
                                            <?= Html::encode($ul->status) ?>
                                        </span>
                                    </td>
                                    <td class="small text-danger"><?= Html::encode($ul->error_message ?? '') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Checklists, Notes and History Logs -->
    <div class="col-lg-4 mb-4">
        <!-- Checklist Panel -->
        <div class="card border-0 glass-card shadow-sm rounded-4 mb-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="card-title text-dark mb-0 outfit-font"><i class="fa-solid fa-list-check me-2 text-indigo"></i> Verification Checklist</h5>
            </div>
            <div class="card-body px-4 pb-4">
                <?php if (empty($model->checklistItems)): ?>
                    <div class="text-center py-3 text-secondary small">
                        <i class="fa-solid fa-clipboard-question fa-2x mb-2 text-muted"></i>
                        <p class="mb-0">Checklists are generated automatically upon campaign approval.</p>
                    </div>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($model->checklistItems as $item): ?>
                            <li class="list-group-item bg-transparent px-0 border-0 d-flex align-items-start">
                                <input type="checkbox" class="form-check-input me-2 mt-1 checklist-toggle" 
                                       data-id="<?= $item->id ?>" <?= $item->is_checked ? 'checked' : '' ?> />
                                <div>
                                    <span class="small fw-semibold text-dark <?= $item->is_checked ? 'text-decoration-line-through text-muted' : '' ?>" id="label-<?= $item->id ?>">
                                        <?= Html::encode($item->label) ?>
                                    </span>
                                    <?php if ($item->is_checked): ?>
                                        <div class="text-secondary font-monospace mt-1" style="font-size: 0.65rem;" id="actor-<?= $item->id ?>">
                                            Checked by: <?= Html::encode($item->checkedByUser->username ?? 'System') ?> &bull; <?= Html::encode($item->checked_at) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>

        <!-- Internal admin notes -->
        <div class="card border-0 glass-card p-4 shadow-sm rounded-4 mb-4">
            <h5 class="outfit-font text-dark mb-3"><i class="fa-solid fa-clipboard me-2 text-indigo"></i> Administrative Notes</h5>
            
            <?= Html::beginForm(['view', 'id' => $model->id], 'post') ?>
            <div class="mb-3">
                <textarea name="admin_notes" class="form-control form-control-sm" rows="4" placeholder="Input internal reviews checklist notes..."><?= Html::encode($model->admin_notes) ?></textarea>
            </div>
            <button type="submit" class="btn btn-outline-indigo btn-sm w-100 fw-semibold">
                <i class="fa-solid fa-save me-1"></i> Save Internal Notes
            </button>
            <?= Html::endForm() ?>
        </div>

        <!-- Activity History logs -->
        <div class="card border-0 glass-card shadow-sm rounded-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="card-title text-dark mb-0 outfit-font"><i class="fa-solid fa-clock-rotate-left me-2 text-indigo"></i> Status Log History</h5>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="position-relative ps-4 border-start border-light-subtle">
                    <?php foreach ($model->statusHistory as $hist): ?>
                        <div class="position-relative mb-4">
                            <span class="position-absolute bg-white rounded-circle border border-primary-subtle text-primary d-flex align-items-center justify-content-center" style="left: -33px; top: 2px; width: 18px; height: 18px; z-index: 2;">
                                <i class="fa-solid fa-circle fa-2xs" style="font-size: 0.5rem;"></i>
                            </span>
                            <div class="small fw-bold text-dark">
                                Status: <?= Html::encode(\common\models\Campaign::getStatusLabels()[$hist->to_status] ?? $hist->to_status) ?>
                            </div>
                            <div class="text-secondary small">
                                <i class="fa-regular fa-user me-1"></i> <?= Html::encode($hist->changedByUser->username ?? 'System') ?>
                            </div>
                            <div class="text-muted small mt-1 font-monospace" style="font-size: 0.75rem;">
                                <i class="fa-regular fa-clock me-1"></i> <?= Html::encode($hist->created_at) ?>
                            </div>
                            <?php if (!empty($hist->note)): ?>
                                <div class="p-2 bg-light rounded-3 mt-2 text-secondary small" style="font-style: italic;">
                                    <?= Html::encode($hist->note) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Evaluation Modals (Approve / Request changes) -->

<!-- Approve Modal -->
<div class="modal fade" id="approveModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <?= Html::beginForm(['/campaign/transition', 'id' => $model->id, 'status' => \common\models\Campaign::STATUS_APPROVED], 'post') ?>
            <div class="modal-header border-bottom py-3">
                <h5 class="modal-title outfit-font text-dark"><i class="fa-solid fa-circle-check text-success me-2"></i> Approve Campaign Creative</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-secondary">
                    Approving this campaign will trigger automatic synchronization with Google Ad Manager. 
                    Ensure all creatives satisfy sizes and click landing destination standards.
                </p>
                <div class="mb-3">
                    <label class="form-label small text-secondary">Decision details (optional)</label>
                    <textarea name="transition_note" class="form-control" rows="2" placeholder="Ready for GAM publication..."></textarea>
                </div>
            </div>
            <div class="modal-footer border-top py-2">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-success">Confirm Approval</button>
            </div>
            <?= Html::endForm() ?>
        </div>
    </div>
</div>

<!-- Changes Requested Modal -->
<div class="modal fade" id="changesModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <?= Html::beginForm(['/campaign/transition', 'id' => $model->id, 'status' => \common\models\Campaign::STATUS_CHANGES_REQUESTED], 'post') ?>
            <div class="modal-header border-bottom py-3">
                <h5 class="modal-title outfit-font text-dark"><i class="fa-solid fa-comment-medical text-warning me-2"></i> Request Changes / Corrections</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-secondary">
                    Provide detailed feedback on what assets require correction. 
                    This campaign status will set to "Changes Requested" and client creator will be notified automatically.
                </p>
                <div class="mb-3">
                    <label class="form-label small text-secondary">Correction checklist instructions (required)</label>
                    <textarea name="transition_note" class="form-control" rows="4" placeholder="Slot Medium Rectangle image is blurred. Upload a new creative with dimensions 300x250..." required></textarea>
                </div>
            </div>
            <div class="modal-footer border-top py-2">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-warning text-dark fw-bold">Send Feedback to Client</button>
            </div>
            <?= Html::endForm() ?>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <?= Html::beginForm(['/campaign/transition', 'id' => $model->id, 'status' => \common\models\Campaign::STATUS_REJECTED], 'post') ?>
            <div class="modal-header border-bottom py-3">
                <h5 class="modal-title outfit-font text-dark"><i class="fa-solid fa-circle-xmark text-danger me-2"></i> Reject Campaign</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-secondary">
                    Please provide a mandatory reason for rejecting this campaign. The client will see this message.
                </p>
                <div class="mb-3">
                    <label class="form-label small text-secondary">Rejection Reason (required)</label>
                    <textarea name="transition_note" class="form-control" rows="4" placeholder="This campaign is rejected because..." required></textarea>
                </div>
            </div>
            <div class="modal-footer border-top py-2">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-danger">Confirm Rejection</button>
            </div>
            <?= Html::endForm() ?>
        </div>
    </div>
</div>

<!-- Checklist toggling JavaScript -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const checkInputs = document.querySelectorAll('.checklist-toggle');
        
        checkInputs.forEach(input => {
            input.addEventListener('change', function() {
                const itemId = this.getAttribute('data-id');
                const label = document.getElementById('label-' + itemId);
                
                const data = {
                    'item_id': itemId,
                    '<?= Yii::$app->request->csrfParam ?>': '<?= Yii::$app->request->csrfToken ?>'
                };

                fetch('<?= Url::to(['/campaign/toggle-checklist']) ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: new URLSearchParams(data)
                })
                .then(res => res.json())
                .then(res => {
                    if (res.success) {
                        // Reload page to refresh check timestamps and users
                        window.location.reload();
                    } else {
                        alert(res.error || 'Failed to toggle checklist item.');
                        this.checked = !this.checked; // Revert checkbox state
                    }
                })
                .catch(() => {
                    alert('Connection error during checklist toggle.');
                    this.checked = !this.checked;
                });
            });
        });
    });
</script>
