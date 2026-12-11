<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\CampaignStatusHistory $model */

$this->title = 'Create Campaign Status History';
$this->params['breadcrumbs'][] = ['label' => 'Campaign Status Histories', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="campaign-status-history-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
