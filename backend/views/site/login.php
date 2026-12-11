<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var common\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Administrative Login';
?>
<div class="row justify-content-center my-5">
    <div class="col-md-5">
        <div class="card border-0 glass-card p-4 shadow shadow-lg bg-dark text-white">
            <div class="card-body">
                <div class="text-center mb-4">
                    <i class="fa-solid fa-user-shield text-indigo fa-3x mb-3 text-warning"></i>
                    <h2 class="card-title text-light font-outfit">Administrative Login</h2>
                    <p class="text-secondary small">Access to campaign processing workflows and parameters configurations.</p>
                </div>

                <?php if (Yii::$app->session->hasFlash('error')): ?>
                    <div class="alert alert-danger border-0 shadow-sm text-center" role="alert">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i>
                        <?= Html::encode(Yii::$app->session->getFlash('error')) ?>
                    </div>
                <?php endif; ?>

                <?php $form = ActiveForm::begin([
                    'id' => 'admin-login-form',
                ]); ?>

                <?= $form->field($model, 'username', [
                    'inputTemplate' => '<div class="input-group"><span class="input-group-text bg-secondary border-0 text-white"><i class="fa-solid fa-user"></i></span>{input}</div>',
                ])->textInput([
                    'autofocus' => true,
                    'class' => 'form-control bg-secondary border-0 text-white placeholder-light',
                    'placeholder' => 'Admin username'
                ])->label(false) ?>

                <?= $form->field($model, 'password', [
                    'inputTemplate' => '<div class="input-group"><span class="input-group-text bg-secondary border-0 text-white"><i class="fa-solid fa-key"></i></span>{input}</div>',
                ])->passwordInput([
                    'class' => 'form-control bg-secondary border-0 text-white',
                    'placeholder' => 'Admin password'
                ])->label(false) ?>

                <div class="form-group mb-3 mt-4">
                    <?= Html::submitButton('Authorize Administration Space', [
                        'class' => 'btn btn-warning w-100 py-2.5 shadow-sm fw-bold',
                        'name' => 'login-button'
                    ]) ?>
                </div>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>
