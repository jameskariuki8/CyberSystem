<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Employees $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="container mt-5">
    <div class="card shadow-lg" style="border-radius: 1rem;">
        <div class="card-header text-white" style="background: linear-gradient(to right, #1d2b64, #f8cdda); border-radius: 1rem 1rem 0 0;">
            <h5 class="mb-0"> Add New Staff</h5>
        </div>

        <div class="card-body">
            <?php $form = ActiveForm::begin([
                'options' => ['class' => 'needs-validation'],
            ]); ?>

            <div class="mb-3">
                <?= $form->field($model, 'name', [
                    'inputOptions' => ['class' => 'form-control', 'placeholder' => 'Enter employee name']
                ])->label('Employee Name') ?>
            </div>

            <div class="text-end">
                <?= Html::submitButton('<i class="bi bi-check-circle-fill"></i> Save Employee', ['class' => 'btn btn-primary px-4']) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
