<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\Employees;
use yii\helpers\ArrayHelper;

/** @var yii\web\View $this */
/** @var app\models\Expenses $model */
/** @var yii\widgets\ActiveForm $form */
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<div class="container mt-4">
    <div class="card shadow" style="border-radius: 1rem;">
        <div class="card-header text-white" style="background: linear-gradient(to right, #1d2b64, #f8cdda); border-radius: 1rem 1rem 0 0;">
            <h5 class="mb-0"> Record New Expense</h5>
        </div>

        <div class="card-body">
            <?php $form = ActiveForm::begin(); ?>

            <div class="mb-3">
                <?= $form->field($model, 'staff_name')->dropDownList(
                    ArrayHelper::map(Employees::find()->all(), 'id', 'name'),
                    ['prompt' => 'Select Employee', 'class' => 'form-select']
                )->label('Employee') ?>
            </div>

            <div class="mb-3">
                <?= $form->field($model, 'expense_type')->dropDownList([
                    'Advance to Staff' => 'Advance to Staff',
                    'Utility Bills' => 'Utility Bills',
                    'Maintenance' => 'Maintenance',
                    'Purchases' => 'Purchases',
                    'Others' => 'Others',
                ], ['prompt' => 'Select Expense Type', 'class' => 'form-select']) ?>
            </div>

            <div class="mb-3">
                <?= $form->field($model, 'amount')->textInput([
                    'maxlength' => true,
                    'placeholder' => 'Enter amount (Ksh)',
                    'class' => 'form-control'
                ]) ?>
            </div>

            <div class="mb-3">
                <?= $form->field($model, 'description')->textarea([
                    'rows' => 3,
                    'placeholder' => 'Optional description...',
                    'class' => 'form-control'
                ]) ?>
            </div>
            <?php if (!$model->isNewRecord && in_array(Yii::$app->user->identity->role,['superadmin','admin'])): ?>
            <div class="mb-4">
                <?= $form->field($model, 'status')->dropDownList([                   
                    'approved' => 'Approved',
                    'rejected' => 'Rejected',
                ], ['prompt' => 'Select Status', 'class' => 'form-select']) ?>                
            </div>
            <?php elseif (!$model->isNewRecord): ?>
                <!-- Preserve current status for non-admins during update -->
                <?= $form->field($model, 'status')->hiddenInput()->label(false) ?>
            <?php endif; ?>

            <div class="text-end">
                 <?= Html::submitButton(
                    $model->isNewRecord
                        ? '<i class="bi bi-save-fill"></i> Save Expense'
                        : '<i class="bi bi-save2-fill"></i> Update Expense',
                    ['class' => 'btn px-4',
                     'style' => 'background-color: #1d2b64; color: white; border: none;'
                    ],
                    
                ) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
