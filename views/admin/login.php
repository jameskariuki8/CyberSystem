<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Superadmin Login';
?>

<div class="site-login">
    <h2><?= Html::encode($this->title) ?></h2>

    <?php $form = ActiveForm::begin([
        'id' => 'admin-login-form',
        'options' => ['class' => 'form-horizontal'],
    ]); ?>

    <?= $form->field($model, 'role')->hiddenInput(['value' => 'superadmin'])->label(false) ?>

    <div class="panel panel-default">
        <div class="panel-heading">Login Credentials</div>
        <div class="panel-body">
            <?= $form->field($model, 'username')->textInput([
                'autofocus' => true,
                'class' => 'form-control'
            ]) ?>

            <?= $form->field($model, 'password')->passwordInput([
                'class' => 'form-control'
            ]) ?>

            <?= $form->field($model, 'rememberMe')->checkbox() ?>
        </div>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Login', [
            'class' => 'btn btn-primary btn-block',
            'name' => 'login-button'
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>


