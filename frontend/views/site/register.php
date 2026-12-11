<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var frontend\models\SignupForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Register Company';
?>
<div class="row justify-content-center my-4">
    <div class="col-md-8 col-lg-7">
        <div class="card border-0 glass-card p-4 shadow shadow-lg">
            <div class="card-body">
                <div class="text-center mb-4">
                    <i class="fa-solid fa-hotel text-indigo fa-3x mb-3"></i>
                    <h2 class="card-title text-dark">Portal Client Registration</h2>
                    <p class="text-muted small">Submit your corporate details to create an advertising assets portal account.</p>
                </div>

                <?php $form = ActiveForm::begin([
                    'id' => 'registration-form',
                ]); ?>

                <h5 class="border-bottom pb-2 mb-3 text-secondary outfit-font">
                    <i class="fa-solid fa-building me-2"></i> Company Information
                </h5>
                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'company_name')->textInput([
                            'placeholder' => 'e.g., Acme Corporation'
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'company_tax_id')->textInput([
                            'placeholder' => 'Tax ID / EIN'
                        ]) ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'company_phone')->textInput([
                            'placeholder' => '+1 (555) 019-2834'
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'company_address')->textInput([
                            'placeholder' => 'Street Address, Suite, City, ZIP'
                        ]) ?>
                    </div>
                </div>

                <h5 class="border-bottom pb-2 mb-3 mt-4 text-secondary outfit-font">
                    <i class="fa-solid fa-user-gear me-2"></i> Admin Account Credentials
                </h5>
                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'username')->textInput([
                            'placeholder' => 'Choose a username'
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'email')->textInput([
                            'type' => 'email',
                            'placeholder' => 'name@company.com'
                        ]) ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'password')->passwordInput([
                            'placeholder' => 'Min. 8 characters'
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'password_confirm')->passwordInput([
                            'placeholder' => 'Repeat password'
                        ]) ?>
                    </div>
                </div>

                <div class="my-4">
                    <?= $form->field($model, 'agree_terms')->checkbox([
                        'labelOptions' => ['class' => 'form-check-label small text-secondary']
                    ]) ?>
                </div>

                <div class="form-group mb-3 text-center">
                    <?= Html::submitButton('Register Account & Profile', [
                        'class' => 'btn btn-premium px-5 py-2.5 shadow-sm', 
                        'name' => 'register-button'
                    ]) ?>
                </div>

                <div class="text-center mt-3 border-top pt-3">
                    <span class="text-secondary small">Already registered?</span>
                    <a href="<?= \yii\helpers\Url::to(['/site/login']) ?>" class="small fw-semibold text-decoration-none ms-1">Sign In</a>
                </div>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>
