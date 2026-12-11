<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var common\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Login';
?>
<div class="row justify-content-center my-5">
    <div class="col-md-5">
        <div class="card border-0 glass-card p-4 shadow shadow-lg">
            <div class="card-body">
                <div class="text-center mb-4">
                    <i class="fa-solid fa-lock text-indigo fa-3x mb-3"></i>
                    <h2 class="card-title text-dark">Portal Authorization</h2>
                    <p class="text-muted small">Sign in to manage advertising campaigns and creatives.</p>
                </div>

                <?php if (Yii::$app->session->hasFlash('warning')): ?>
                    <div class="alert alert-warning border-0 shadow-sm" role="alert">
                        <i class="fa-solid fa-circle-exclamation me-2"></i>
                        <?= Html::encode(Yii::$app->session->getFlash('warning')) ?>
                    </div>
                <?php endif; ?>

                <?php $form = ActiveForm::begin([
                    'id' => 'login-form',
                ]); ?>

                <?= $form->field($model, 'username', [
                    'inputTemplate' => '<div class="input-group"><span class="input-group-text bg-light border-end-0"><i class="fa-regular fa-user text-secondary"></i></span>{input}</div>',
                ])->textInput([
                    'autofocus' => true, 
                    'class' => 'form-control border-start-0', 
                    'placeholder' => 'Enter your username'
                ]) ?>

                <?= $form->field($model, 'password', [
                    'inputTemplate' => '<div class="input-group"><span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-key text-secondary"></i></span>{input}</div>',
                ])->passwordInput([
                    'class' => 'form-control border-start-0',
                    'placeholder' => 'Enter your password'
                ]) ?>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <?= $form->field($model, 'rememberMe')->checkbox([
                        'class' => 'form-check-input',
                        'labelOptions' => ['class' => 'form-check-label small text-secondary']
                    ]) ?>
                </div>

                <div class="form-group mb-3">
                    <?= Html::submitButton('Access Account', [
                        'class' => 'btn btn-premium w-100 py-2.5 shadow-sm', 
                        'name' => 'login-button'
                    ]) ?>
                </div>

                <div class="text-center mt-3">
                    <span class="text-secondary small">Don't have an account?</span>
                    <a href="<?= \yii\helpers\Url::to(['/site/register']) ?>" class="small fw-semibold text-decoration-none ms-1">Register Company</a>
                </div>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>
