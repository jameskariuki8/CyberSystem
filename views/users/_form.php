<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Users $model */
/** @var yii\widgets\ActiveForm $form */
?>
<!-- Load Font Awesome from CDN if not already included -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />


<div class="users-form bg-white shadow p-4 rounded-4" style="max-width: 500px; margin: auto;">

    <h3 class="mb-4 text-center" style="color: #1d2b64; font-weight: bold;">Create User</h3>

    <?php $form = ActiveForm::begin(); ?>

    <div class="mb-3">
        <label class="form-label"><i class="fas fa-user"></i> Username</label>
        <?= $form->field($model, 'username', [
            'template' => "{input}\n{error}",
        ])->textInput(['maxlength' => true, 'class' => 'form-control']) ?>
    </div>

    <div class="mb-3">
        <label class="form-label"><i class="fas fa-lock"></i> Password</label>
        <?= $form->field($model, 'password', [
            'template' => "{input}\n{error}",
        ])->passwordInput(['maxlength' => true, 'class' => 'form-control']) ?>
    </div>

    <div class="mb-3">
        <label class="form-label"><i class="fas fa-envelope"></i> Email</label>
        <?= $form->field($model, 'email', [
            'template' => "{input}\n{error}",
        ])->textInput(['maxlength' => true, 'class' => 'form-control']) ?>
    </div>

    <div class="mb-3">
        <label class="form-label"><i class="fas fa-user-tag"></i> Role</label>
        <?= $form->field($model, 'role', [
            'template' => "{input}\n{error}",
        ])->dropDownList([
            'admin' => 'Admin',
            'staff' => 'Staff',
        ], ['prompt' => 'Select Role', 'class' => 'form-select']) ?>
    </div>

    <div class="form-group text-center mt-4">
        <?= Html::submitButton('<i class="fas fa-save me-1"></i> Save', [
            'class' => 'btn text-white px-4 py-2',
            'style' => 'background: #1d2b64; border: none; font-weight: bold;'
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
