<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Stock;
use app\models\Employees;

/** @var yii\web\View $this */
/** @var app\models\StockSales $model */
/** @var yii\widgets\ActiveForm $form */
/** @var array $stockPrices */
/** @var array $stockQuantities */


// Get list of stock items and employees for dropdowns
$stockList = ArrayHelper::map(Stock::find()->all(), 'id', 'item_name');
$employeeList = ArrayHelper::map(Employees::find()->all(), 'id', 'name');

// Get stock quantities keyed by stock ID
$stocks = Stock::find()->all();
$stockQuantities = [];
$stockPrices =[];
foreach ($stocks as $stock) {
    $stockQuantities[$stock->id] = $stock->quantity;
    $stockPrices[$stock->id]= $stock->selling_price;
}

?>

<div class="stock-sales-form">

    <?php $form = ActiveForm::begin(); ?>

    <!-- Stock dropdown -->
    <?= $form->field($model, 'stock_id')->dropDownList(
        $stockList,
        ['prompt' => 'Select Stock Item', 'id' => 'stock-select']
    ) ?>

    <!-- Show available stock quantity dynamically -->
    <div class="form-group">
        <label><strong>Available Quantity:</strong></label>
        <div id="stock-quantity-display" style="font-weight:bold; color:#1d3557;">Select a stock item</div>
    </div>

    <!-- Quantity sold -->
    <?= $form->field($model, 'quantity_sold')->textInput(['id'=>'quantity-sold']) ?>
    
    <!-- Selling Price (auto-filled and read-only) -->
    <?= $form->field($model, 'selling_price')->textInput(['id' => 'selling-price', 'readonly' => true]) ?>

    <!-- Total Price (auto-calculated) -->
    <?= $form->field($model, 'total_price')->textInput(['id' => 'total-price', 'readonly' => true]) ?>
    <!-- Employee dropdown -->

     <?= $form->field($model, 'payment_mode')->dropDownList([
        'Till'=>'Till',
        'Cash'=>'Cash'
     ],        
        ['prompt' => 'Select mode']
    ) ?>

    <?= $form->field($model, 'employee_id')->dropDownList(
        $employeeList,
        ['prompt' => 'Select Employee']
    ) ?>

    <!-- Hidden selling date (autofilled via JS) -->
    <?= $form->field($model, 'selling_date')->hiddenInput(['id' => 'selling-date'])->label(false) ?>

    <div class="form-group mt-3">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

 <?php
        $stockPricesJson = json_encode($stockPrices ?? []);
        $stockQuantitiesJson = json_encode($stockQuantities ?? []);
        $this->registerJs(<<<JS
        var stockPrices = $stockPricesJson;
        var stockQuantities = $stockQuantitiesJson;

        function updatePriceAndTotal() {
            var stockId = document.getElementById('stock-select').value;
            var quantity = parseInt(document.getElementById('quantity-sold').value) || 0;
            var priceField = document.getElementById('selling-price');
            var totalField = document.getElementById('total-price');

            if (stockId && stockPrices[stockId] !== undefined) {
                var price = parseFloat(stockPrices[stockId]);
                priceField.value = price.toFixed(2);
                totalField.value = (price * quantity).toFixed(2);
            } else {
                priceField.value = '';
                totalField.value = '';
            }
        }

        document.getElementById('stock-select').addEventListener('change', function () {
            var stockId = this.value;

            // Show available quantity
            var display = document.getElementById('stock-quantity-display');
            if (stockId && stockQuantities[stockId] !== undefined) {
                display.innerText = stockQuantities[stockId] + " items available";
            } else {
                display.innerText = "Select a stock item";
            }

            updatePriceAndTotal();
        });

        document.getElementById('quantity-sold').addEventListener('input', function () {
            updatePriceAndTotal();
        });

        // Auto set selling date when form is loaded
        document.getElementById('selling-date').value = new Date().toISOString().slice(0, 19).replace('T', ' ');
    JS);
?>


