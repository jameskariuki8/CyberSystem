<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Stock $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="container mt-4">
    <div class="card shadow-lg" style="border-radius: 1rem;">
        <div class="card-header text-white" style="background: linear-gradient(to right, #1d2b64, #f8cdda); border-radius: 1rem 1rem 0 0;">
            <h5 class="mb-0">Add / Update Stock Item</h5>
        </div>

        <div class="card-body p-4">
            <?php $form = ActiveForm::begin(); ?>

            <div class="mb-3">
                <?= $form->field($model, 'item_name')->textInput([
                    'maxlength' => true,
                    'class' => 'form-control rounded-pill',
                    'placeholder' => 'Enter item name',
                ]) ?>
            </div>

            <div class="mb-3">
                <?= $form->field($model, 'category')->dropDownList(
                    [
                        'Stationery' => 'Stationery',
                        'Computer Accessories' => 'Computer Accessories',
                    ],
                    [
                        'prompt' => 'Select Category',
                        'class' => 'form-select rounded-pill'
                    ]
                ) ?>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <?= $form->field($model, 'quantity')->textInput([
                        'class' => 'form-control rounded-pill',
                        'placeholder' => 'Quantity'
                    ]) ?>
                </div>

                <div class="col-md-4 mb-3">
                    <?= $form->field($model, 'cost_price')->textInput([
                        'maxlength' => true,
                        'class' => 'form-control rounded-pill',
                        'placeholder' => 'Cost Price'
                    ]) ?>
                </div>

                <div class="col-md-4 mb-3">
                    <?= $form->field($model, 'selling_price')->textInput([
                        'maxlength' => true,
                        'class' => 'form-control rounded-pill',
                        'placeholder' => 'Selling Price'
                    ]) ?>
                </div>
            </div>

            <div class="mb-4">
                <?= $form->field($model, 'description')->textarea([
                    'rows' => 4,
                    'class' => 'form-control',
                    'placeholder' => 'Enter item description (optional)',
                    'style' => 'border-radius: 1rem;'
                ]) ?>
            </div>

            <div class="text-end">
                <?= Html::submitButton('<i class="bi bi-check-circle-fill"></i> Save Item', [
                    'class' => 'btn btn-primary px-4 rounded-pill',
                    'style' => 'background: #1d2b64; border: none;'
                ]) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>

<!-- Include Bootstrap Icons if not yet added -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
