<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/** @var yii\web\View $this */
/** @var app\models\Services $model */
/** @var yii\widgets\ActiveForm $form */
/** @var array $employees */

?>

<div class="container mt-4">
    <div class="card shadow-lg" style="border-radius: 1rem;">
        <div class="card-header text-white" style="background: linear-gradient(to right, #1d2b64, #f8cdda); border-radius: 1rem 1rem 0 0;">
            <h5 class="mb-0">Add New Service</h5>
        </div>

        <div class="card-body p-4">
            <?php $form = ActiveForm::begin(); ?>

            <div class="mb-3">
                <?= $form->field($model, 'service_name')->textInput([
                    'maxlength' => true,
                    'class' => 'form-control rounded-pill',
                    'placeholder' => 'Enter service name',
                ])->label('Service Name') ?>
            </div>
            <div class="mb-3">
                <?= $form->field($model, 'description')->textarea([
                    'rows'=>3,
                    'class' => 'form-control rounded',
                    'placeholder' => 'Describe service',
                ]) ?>
            </div>

            <div class="mb-3">
                <?= $form->field($model, 'price')->textInput([
                    'maxlength' => true,
                    'class' => 'form-control rounded-pill',
                    'placeholder' => 'Enter price (e.g. 100.00)',
                ])->label('Price (Ksh)') ?>
            </div>

            <div class="mb-4">
                <?= $form->field($model, 'employee_id')->dropDownList(
                    $employees,
                    [
                        'prompt' => 'Select Employee',
                        'class' => 'form-select rounded-pill'
                    ]
                )->label('Handled By') ?>
            </div>

            <div class="text-end">
                <?= Html::submitButton('<i class="bi bi-save2"></i> Save Service', [
                    'class' => 'btn btn-primary px-4 rounded-pill',
                    'style' => 'background: #1d2b64; border: none;'
                ]) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>

<!-- Bootstrap Icons (if not already included) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
