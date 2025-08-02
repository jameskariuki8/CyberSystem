<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Stock;
use app\models\Employees;

$stockList = ArrayHelper::map(Stock::find()->all(), 'id', 'item_name');
$employeeList = ArrayHelper::map(Employees::find()->all(), 'id', 'name');

$stocks = Stock::find()->all();
$stockQuantities = [];
$stockPrices = [];
foreach ($stocks as $stock) {
    $stockQuantities[$stock->id] = $stock->quantity;
    $stockPrices[$stock->id] = $stock->selling_price;
}
?>

<div class="container mt-4">
    <div class="card shadow-lg" style="border-radius: 1rem;">
        <div class="card-header text-white" style="background: linear-gradient(to right, #1d2b64, #f8cdda); border-radius: 1rem 1rem 0 0;">
            <h5 class="mb-0"><i class="bi bi-cart-plus-fill"></i> Record Stock Sale</h5>
        </div>

        <div class="card-body p-4">
            <?php $form = ActiveForm::begin(); ?>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'stock_id')->dropDownList(
                        $stockList,
                        ['prompt' => 'Select Stock Item', 'id' => 'stock-select', 'class' => 'form-select rounded-pill']
                    ) ?>
                </div>
                <div class="col-md-6 mb-3 d-flex align-items-end">
                    <label class="me-2 fw-bold text-primary">Available Quantity:</label>
                    <div id="stock-quantity-display" class="fw-bold">Select a stock item</div>
                </div>

                <div class="col-md-4 mb-3">
                    <?= $form->field($model, 'quantity_sold')->textInput([
                        'id' => 'quantity-sold',
                        'class' => 'form-control rounded-pill',
                        'placeholder' => 'Quantity Sold'
                    ]) ?>
                </div>

                <div class="col-md-4 mb-3">
                    <?= $form->field($model, 'selling_price')->textInput([
                        'id' => 'selling-price',
                        'readonly' => true,
                        'class' => 'form-control rounded-pill bg-light',
                        'placeholder' => 'Auto-filled'
                    ]) ?>
                </div>

                <div class="col-md-4 mb-3">
                    <?= $form->field($model, 'total_price')->textInput([
                        'id' => 'total-price',
                        'readonly' => true,
                        'class' => 'form-control rounded-pill bg-light',
                        'placeholder' => 'Auto-calculated'
                    ]) ?>
                </div>

                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'payment_mode')->dropDownList(
                        ['Till' => 'Till', 'Cash' => 'Cash'],
                        ['prompt' => 'Select Payment Mode', 'class' => 'form-select rounded-pill'],
                        
                    ) ?>
                </div>
                <!-- Transaction Code Field -->
                <div class="col-md-6 mb-3" id="transaction-code-wrapper" style="display: none;">
                    <?= $form->field($model, 'transaction_code')->textInput([
                        'placeholder' => 'CONFIRMATION CODE',
                        'class' => 'form-control rounded-pill bg-light',                        
                    ]) ?>
                </div>

                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'employee_id')->dropDownList(
                        $employeeList,
                        ['prompt' => 'Select Employee', 'class' => 'form-select rounded-pill']
                    ) ?>
                </div>
            </div>

            <?= $form->field($model, 'selling_date')->hiddenInput(['id' => 'selling-date'])->label(false) ?>

            <div class="text-end mt-4">
                <?= Html::submitButton('<i class="bi bi-save2-fill"></i> Save Sale', [
                    'class' => 'btn btn-success px-4 rounded-pill',
                    'style'=> 'background-color: #1d2b64'
                ]) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>

<!-- Bootstrap Icons (if not already included globally) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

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

    document.getElementById('selling-date').value = new Date().toISOString().slice(0, 19).replace('T', ' ');

   // Show/hide transaction_code based on payment_mode
   function toggleTransactionCode() {
    var selected = $('#stocksales-payment_mode').val();
    if (selected === 'Till') {
        $('#transaction-code-wrapper').slideDown();
    } else {
        $('#transaction-code-wrapper').slideUp();
        $('#stocksales-transaction_code').val(); // optional auto-fill
    }
}

// On page load
toggleTransactionCode();

// On change
$('#stocksales-payment_mode').on('change', function() {
    toggleTransactionCode();
});

JS);

?>
