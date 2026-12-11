<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\CampaignStatusHistory $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="campaign-status-history-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'campaign_id')->textInput() ?>

    <?= $form->field($model, 'user_id')->textInput() ?>

    <?= $form->field($model, 'old_status')->dropDownList([ 'draft' => 'Draft', 'submitted' => 'Submitted', 'in_review' => 'In review', 'changes_requested' => 'Changes requested', 'approved' => 'Approved', 'rejected' => 'Rejected', 'processed' => 'Processed', 'expired' => 'Expired', 'archived' => 'Archived', ], ['prompt' => '']) ?>

    <?= $form->field($model, 'new_status')->dropDownList([ 'draft' => 'Draft', 'submitted' => 'Submitted', 'in_review' => 'In review', 'changes_requested' => 'Changes requested', 'approved' => 'Approved', 'rejected' => 'Rejected', 'processed' => 'Processed', 'expired' => 'Expired', 'archived' => 'Archived', ], ['prompt' => '']) ?>

    <?= $form->field($model, 'note')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'created_at')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
