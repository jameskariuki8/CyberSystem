<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Login';
?>

<div class="site-login">
    <h2><?= Html::encode($this->title) ?></h2>
    
    <?php if (Yii::$app->session->has('login_role')): ?>
        <!-- Show when role is already selected -->
        <div class="alert alert-info">
            Logging in as: <strong><?= ucfirst(Yii::$app->session->get('login_role')) ?></strong>
            <?php if (in_array(Yii::$app->session->get('login_role'), ['admin', 'staff'])): ?>
                | Database: <strong>db_<?= Html::encode(Yii::$app->session->get('login_admin_name')) ?></strong>
            <?php endif; ?>
            <?= Html::a('Change', ['site/clear-login-session'], ['class' => 'pull-right']) ?>

        </div>
    <?php endif; ?>

    <?php $form = ActiveForm::begin([
        'id' => 'login-form',
        'options' => ['class' => 'form-horizontal'],
    ]); ?>

    <?php if (!Yii::$app->session->has('login_role')): ?>
        <!-- Role Selection Section -->
        <div class="panel panel-default">
            <div class="panel-heading">Select Login Type</div>
            <div class="panel-body">
                <?= $form->field($model, 'role')->dropDownList([
                    'superadmin' => 'Super Admin (CMS Database)',
                    'admin' => 'Admin (Your Own Database)',
                    'staff' => 'Staff (Your Admin\'s Database)',
                ], [
                    'prompt' => '-- Select Your Role --',
                    'class' => 'form-control',
                    'required' => true
                ]) ?>

                <?= $form->field($model, 'admin_name', [
                    'options' => ['id' => 'admin-name-field', 'style' => 'display:none']
                ])->textInput([
                    'placeholder' => 'Enter your Admin username',
                    'class' => 'form-control'
                ]) ?>
            </div>
        </div>
    <?php else: ?>
        <!-- Hidden fields to maintain role info -->
        <?= $form->field($model, 'role')->hiddenInput()->label(false) ?>
        <?= $form->field($model, 'admin_name')->hiddenInput()->label(false) ?>
    <?php endif; ?>

    <!-- Standard Login Fields -->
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

    <div class="text-center" style="margin-top:15px;">
        <?= Html::a('Forgot Password?', ['site/request-password-reset']) ?>
        <?php if (Yii::$app->session->has('login_role')): ?>
            | <?= Html::a('Change Login Type', ['site/clear-login-session']) ?>
        <?php endif; ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<?php
// JavaScript to show/hide admin name field based on role selection
$js = <<<JS
$(document).ready(function() {
    $('#loginform-role').change(function() {
        var role = $(this).val();
        if (role === 'admin' || role === 'staff') {
            $('#admin-name-field').show();
            $('#loginform-admin_name').prop('required', true);
        } else {
            $('#admin-name-field').hide();
            $('#loginform-admin_name').prop('required', false);
        }
    });
    
    // Trigger change on page load if value exists
    if ($('#loginform-role').val()) {
        $('#loginform-role').trigger('change');
    }
});
JS;
$this->registerJs($js);
?>