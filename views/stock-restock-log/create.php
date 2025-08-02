<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\StockRestockLog $model */

$this->title = 'Create Stock Restock Log';
$this->params['breadcrumbs'][] = ['label' => 'Stock Restock Logs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="stock-restock-log-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
