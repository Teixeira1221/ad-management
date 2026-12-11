<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\CampaignsSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="campaigns-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'company_id') ?>

    <?= $form->field($model, 'created_by') ?>

    <?= $form->field($model, 'name') ?>

    <?= $form->field($model, 'campaign_code') ?>

    <?php // echo $form->field($model, 'type') ?>

    <?php // echo $form->field($model, 'status') ?>

    <?php // echo $form->field($model, 'start_date') ?>

    <?php // echo $form->field($model, 'end_date') ?>

    <?php // echo $form->field($model, 'default_target_url') ?>

    <?php // echo $form->field($model, 'use_single_url') ?>

    <?php // echo $form->field($model, 'admin_notes') ?>

    <?php // echo $form->field($model, 'rejection_reason') ?>

    <?php // echo $form->field($model, 'gam_order_id') ?>

    <?php // echo $form->field($model, 'gam_order_name') ?>

    <?php // echo $form->field($model, 'created_at') ?>

    <?php // echo $form->field($model, 'updated_at') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
