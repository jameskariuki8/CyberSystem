<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Select Login Type';
?>

<div class="site-set-database">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>Please select how you want to login:</p>

    <?php $form = ActiveForm::begin([
        'id' => 'role-selection-form',
        'action' => ['site/login'],
        'method' => 'post',
        'enableClientValidation' => false, // Disable client-side validation
    ]); ?>

    <?= $form->field($model, 'role')->dropDownList([
        'superadmin' => 'Superadmin',
        'admin' => 'Admin',
        'staff' => 'Staff',
    ], [
        'prompt' => 'Select Role',
        'id' => 'role-select',
        'required' => true
    ]) ?>

    <?= $form->field($model, 'admin_name', [
        'options' => ['id' => 'admin-name-container', 'style' => 'display: none;']
    ])->textInput([
        'placeholder' => 'Enter Admin Username',
        'id' => 'admin-name-input',
        'required' => false
    ]) ?>

    <div class="form-group">
        <?= Html::submitButton('Continue to Login', ['class' => 'btn btn-primary', 'id' => 'submit-btn']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<?php
$js = <<<JS
$(document).ready(function() {
    $('#role-select').change(function() {
        var role = $(this).val();
        var adminContainer = $('#admin-name-container');
        var adminInput = $('#admin-name-input');
        
        if (role === 'admin' || role === 'staff') {
            adminContainer.show();
            adminInput.prop('required', true);
            adminInput.removeAttr('disabled');
        } else {
            adminContainer.hide();
            adminInput.prop('required', false);
            adminInput.attr('disabled', 'disabled'); // Disable the field completely
            adminInput.val(''); // Clear the value
        }
    });
    
    // Handle form submission
    $('#role-selection-form').on('submit', function(e) {
        var role = $('#role-select').val();
        var adminInput = $('#admin-name-input');
        
        // If superadmin is selected, ensure admin_name is not required
        if (role === 'superadmin') {
            adminInput.prop('required', false);
            adminInput.attr('disabled', 'disabled');
        }
        
        // Allow form submission
        return true;
    });
    
    // Trigger change on load in case there's a selected value
    $('#role-select').trigger('change');
});
JS;

$this->registerJs($js);
?>