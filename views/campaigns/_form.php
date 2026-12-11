<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Campaigns $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="campaigns-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'company_id')->textInput() ?>

    <?= $form->field($model, 'created_by')->textInput() ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'campaign_code')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'type')->dropDownList([ 'MR' => 'MR', 'LB' => 'LB', 'NL' => 'NL', 'HL' => 'HL', ], ['prompt' => '']) ?>

    <?= $form->field($model, 'status')->dropDownList([ 'draft' => 'Draft', 'submitted' => 'Submitted', 'in_review' => 'In review', 'changes_requested' => 'Changes requested', 'approved' => 'Approved', 'rejected' => 'Rejected', 'processed' => 'Processed', 'expired' => 'Expired', 'archived' => 'Archived', ], ['prompt' => '']) ?>

    <?= $form->field($model, 'start_date')->textInput() ?>

    <?= $form->field($model, 'end_date')->textInput() ?>

    <?= $form->field($model, 'default_target_url')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'use_single_url')->textInput() ?>

    <?= $form->field($model, 'admin_notes')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'rejection_reason')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'gam_order_id')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'gam_order_name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'created_at')->textInput() ?>

    <?= $form->field($model, 'updated_at')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
