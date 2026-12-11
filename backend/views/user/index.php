<?php

/** @var yii\web\View $this */
/** @var common\models\User[] $users */

use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'User Manager';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="outfit-font text-dark mb-1">User Administration Space</h2>
        <p class="text-secondary small mb-0">Manage system users roles assignments and statuses permissions.</p>
    </div>
</div>

<div class="card border-0 glass-card shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Company Name</th>
                        <th>System Role</th>
                        <th>Status</th>
                        <th>Created Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $userItem): ?>
                        <tr>
                            <td class="font-monospace text-secondary small">#<?= $userItem->id ?></td>
                            <td class="fw-bold text-dark"><?= Html::encode($userItem->username) ?></td>
                            <td><?= Html::encode($userItem->email) ?></td>
                            <td class="fw-semibold text-dark"><?= Html::encode($userItem->company->name ?? 'System Admin') ?></td>
                            <td>
                                <span class="badge bg-light text-dark font-monospace text-uppercase"><?= Html::encode($userItem->role) ?></span>
                            </td>
                            <td>
                                <span class="badge badge-custom <?= $userItem->getStatusBadgeClass() ?>">
                                    <?= Html::encode($userItem->getStatusLabel()) ?>
                                </span>
                            </td>
                            <td class="small text-secondary"><?= Html::encode($userItem->created_at) ?></td>
                            <td class="text-end">
                                <a href="<?= Url::to(['/user/update', 'id' => $userItem->id]) ?>" class="btn btn-sm btn-outline-indigo">
                                    <i class="fa-solid fa-user-gear me-1"></i> Edit User
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
