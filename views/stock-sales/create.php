<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\StockSales $model */
/** @var array $stockList */
/** @var array $stockQuantities */
/** @var array $employeeList */

$this->title = 'Create Stock Sales';
$this->params['breadcrumbs'][] = ['label' => 'Stock Sales', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="stock-sales-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'stockList' => $stockList,
        'stockQuantities' => $stockQuantities,
        'employeeList' => $employeeList,
    ]) ?>

</div>
