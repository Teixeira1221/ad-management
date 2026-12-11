<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\LineItems $model */

$this->title = 'Update Line Items: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Line Items', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="line-items-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
