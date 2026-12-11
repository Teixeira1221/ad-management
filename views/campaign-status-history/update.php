<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\CampaignStatusHistory $model */

$this->title = 'Update Campaign Status History: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Campaign Status Histories', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="campaign-status-history-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
