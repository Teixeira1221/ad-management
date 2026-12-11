<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\CampaignAssets $model */

$this->title = 'Update Campaign Assets: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Campaign Assets', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="campaign-assets-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
