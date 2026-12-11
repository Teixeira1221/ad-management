<?php

/** @var yii\web\View $this */
/** @var common\models\Company $model */

use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Evaluate Client Profile: ' . $model->name;
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= Url::to(['/site/index']) ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= Url::to(['/company/index']) ?>">Clients</a></li>
                <li class="breadcrumb-item active">Evaluation</li>
            </ol>
        </nav>
        <h2 class="outfit-font text-dark mb-0"><?= Html::encode($model->name) ?></h2>
        <span class="text-secondary small font-monospace">Company ID: #<?= $model->id ?></span>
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
    <!-- General Company details -->
    <div class="col-lg-6 mb-4">
        <div class="card border-0 glass-card p-4 shadow-sm rounded-4 h-100">
            <h5 class="outfit-font text-dark mb-3"><i class="fa-solid fa-circle-info me-2 text-indigo"></i> Profile Details</h5>
            <table class="table table-hover align-middle mb-0">
                <tbody>
                    <tr>
                        <td class="text-secondary border-0 ps-0 w-35 small">Company Name:</td>
                        <td class="fw-bold border-0 text-dark"><?= Html::encode($model->name) ?></td>
                    </tr>
                    <tr>
                        <td class="text-secondary border-bottom ps-0 small">Tax ID / Registry:</td>
                        <td class="border-bottom text-dark"><?= Html::encode($model->tax_id ?? 'N/A') ?></td>
                    </tr>
                    <tr>
                        <td class="text-secondary border-bottom ps-0 small">Address:</td>
                        <td class="border-bottom text-dark"><?= Html::encode($model->address ?? 'N/A') ?></td>
                    </tr>
                    <tr>
                        <td class="text-secondary border-bottom ps-0 small">Phone Number:</td>
                        <td class="border-bottom text-dark"><?= Html::encode($model->phone ?? 'N/A') ?></td>
                    </tr>
                    <tr>
                        <td class="text-secondary border-bottom ps-0 small">Current Status:</td>
                        <td class="border-bottom">
                            <span class="badge badge-custom <?= $model->getStatusBadgeClass() ?>">
                                <?= Html::encode(strtoupper($model->status)) ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-secondary border-0 ps-0 small">Registered Date:</td>
                        <td class="border-0 text-secondary"><?= Html::encode($model->created_at) ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Actions Approval workflows panel -->
    <div class="col-lg-6 mb-4">
        <div class="card border-0 glass-card p-4 shadow-sm rounded-4 h-100">
            <h5 class="outfit-font text-dark mb-3"><i class="fa-solid fa-user-shield me-2 text-indigo"></i> Approval Workflow</h5>
            
            <p class="text-secondary small">
                Evaluate this profile registration. Activating this company will automatically enable access for all pending associated users.
            </p>

            <div class="d-flex gap-2 mb-4">
                <?php if ($model->status !== \common\models\Company::STATUS_ACTIVE): ?>
                    <a href="<?= Url::to(['/company/approve', 'id' => $model->id]) ?>" class="btn btn-success fw-semibold shadow-sm" data-method="post" data-confirm="Are you sure you want to approve this profile registration?">
                        <i class="fa-solid fa-circle-check me-1"></i> Approve Registration
                    </a>
                <?php endif; ?>

                <?php if ($model->status !== \common\models\Company::STATUS_REJECTED): ?>
                    <a href="<?= Url::to(['/company/reject', 'id' => $model->id]) ?>" class="btn btn-outline-danger" data-method="post" data-confirm="Are you sure you want to reject this profile registration?">
                        <i class="fa-solid fa-circle-xmark me-1"></i> Reject Profile
                    </a>
                <?php endif; ?>
            </div>

            <!-- Request More Info form block -->
            <div class="border-top pt-3">
                <h6 class="outfit-font text-secondary mb-3"><i class="fa-solid fa-comment-dots me-1"></i> Request More Information</h6>
                
                <?= Html::beginForm(['/company/request-info', 'id' => $model->id], 'post') ?>
                
                <div class="mb-3">
                    <label class="form-label small text-secondary">Information Requested / Clarification Details</label>
                    <textarea name="message" class="form-control" rows="3" placeholder="Explain what details are missing (e.g. proof of corporate registry)..." required></textarea>
                </div>
                
                <button type="submit" class="btn btn-outline-info btn-sm fw-semibold">
                    <i class="fa-solid fa-paper-plane me-1"></i> Send Request Message
                </button>

                <?= Html::endForm() ?>
            </div>
        </div>
    </div>
</div>

<!-- Discussion / Information requested thread logs -->
<?php if (!empty($model->info_request_message)): ?>
    <div class="card border-0 glass-card p-4 shadow-sm rounded-4 mt-2">
        <h5 class="outfit-font text-dark mb-3"><i class="fa-regular fa-comments me-2 text-indigo"></i> Information Request Logs Thread</h5>
        
        <div class="p-3 bg-light rounded-4 border-start border-4 border-info">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-bold text-dark"><i class="fa-solid fa-user-shield text-secondary me-1"></i> Administrator Query</span>
                <span class="text-secondary small font-monospace"><?= Html::encode($model->updated_at) ?></span>
            </div>
            <p class="mb-0 text-secondary"><?= Html::encode($model->info_request_message) ?></p>
        </div>
    </div>
<?php endif; ?>
