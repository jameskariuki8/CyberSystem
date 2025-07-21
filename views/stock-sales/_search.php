<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\StockSalesSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="stock-sales-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'stock_item_name')->label('Item Name') ?>

    <?= $form->field($model, 'quantity_sold') ?>

     <?= $form->field($model, 'selling_price') ?>

     <?= $form->field($model, 'total_price') ?>

    <?= $form->field($model, 'selling_date') ?>

    <?= $form->field($model, 'employee_id') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
