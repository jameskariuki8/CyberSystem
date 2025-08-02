<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\StockRestockLog $model */

$this->title = 'Update Stock Restock Log: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Stock Restock Logs', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="stock-restock-log-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
