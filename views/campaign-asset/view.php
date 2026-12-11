<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\CampaignAssets $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Campaign Assets', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="campaign-assets-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'campaign_id',
            'asset_type',
            'label',
            'width',
            'height',
            'file_path',
            'original_filename',
            'file_size',
            'mime_type',
            'target_url:url',
            'status',
            'gam_creative_id',
            'gam_creative_name',
            'created_at',
            'updated_at',
        ],
    ]) ?>

</div>
