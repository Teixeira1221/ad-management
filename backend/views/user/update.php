<?php

/** @var yii\web\View $this */
/** @var common\models\User $model */
/** @var common\models\Company[] $companies */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;

$this->title = 'Edit User Profile: ' . $model->username;
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= Url::to(['/site/index']) ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= Url::to(['/user/index']) ?>">User Manager</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
        <h2 class="outfit-font text-dark mb-0"><?= Html::encode($this->title) ?></h2>
    </div>
</div>

<div class="card border-0 glass-card p-4 shadow-sm rounded-4">
    <div class="card-body">
        <?php $form = ActiveForm::begin([
            'id' => 'user-update-form',
        ]); ?>

        <div class="row">
            <div class="col-md-6 mb-3">
                <?= $form->field($model, 'username')->textInput(['disabled' => true])->label('Username (Immutable)') ?>
            </div>
            <div class="col-md-6 mb-3">
                <?= $form->field($model, 'email')->textInput([
                    'type' => 'email',
                    'placeholder' => 'Enter user email address'
                ]) ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <?= $form->field($model, 'company_id')->dropDownList(
                    ArrayHelper::map($companies, 'id', 'name'),
                    ['prompt' => 'Select client company association...']
                )->label('Company Association') ?>
            </div>
            <div class="col-md-6 mb-3">
                <?= $form->field($model, 'role')->dropDownList([
                    \common\models\User::ROLE_CLIENT => 'Client User (Standard)',
                    \common\models\User::ROLE_ADMIN => 'Administrator (Admin Reviewer)',
                    \common\models\User::ROLE_SUPERADMIN => 'Super Administrator (Full System)'
                ], ['prompt' => 'Select system authorization role...']) ?>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <?= $form->field($model, 'status')->dropDownList([
                    \common\models\User::STATUS_ACTIVE => 'Active (Access Granted)',
                    \common\models\User::STATUS_PENDING => 'Pending Review',
                    \common\models\User::STATUS_DELETED => 'Deleted (Disabled)'
                ], ['prompt' => 'Select account profile status...']) ?>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="<?= Url::to(['/user/index']) ?>" class="btn btn-outline-secondary px-4 py-2">Cancel</a>
            <?= Html::submitButton('Save User Modifications', [
                'class' => 'btn btn-premium px-5 py-2 shadow-sm'
            ]) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
