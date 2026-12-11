<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\CampaignAssets $model */

$this->title = 'Create Campaign Assets';
$this->params['breadcrumbs'][] = ['label' => 'Campaign Assets', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="campaign-assets-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
