<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\StockSales $model */

$this->title = 'Update Stock Sales: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Stock Sales', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="stock-sales-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
