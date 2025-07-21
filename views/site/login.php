<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Login';
?>

<h2>Login</h2>
<p>Please fill out the following fields to login:</p>

<?php $form = ActiveForm::begin(['id' => 'login-form']); ?>

<?= $form->field($model, 'username')->textInput(['autofocus' => true, 'class' => 'form-control']) ?>
<?= $form->field($model, 'password')->passwordInput(['class' => 'form-control']) ?>
<?= $form->field($model, 'rememberMe')->checkbox() ?>

<!-- Error message display -->
<?php if (Yii::$app->session->hasFlash('error')): ?>
    <div class="error-summary">
        <?= Yii::$app->session->getFlash('error') ?>
    </div>
<?php endif; ?>

<div class="form-group">
    <?= Html::submitButton('Login', ['class' => 'btn btn-primary', 'name' => 'login-button']) ?>
</div>

<!-- Forgot Password Link -->
<div style="text-align: right;">
    <?= Html::a('Forgot password?', ['site/request-password-reset']) ?>
</div>

<?php ActiveForm::end(); ?>
