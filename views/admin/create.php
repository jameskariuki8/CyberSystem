<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Create New Admin';
?>

<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-user-plus mr-2"></i>Create New Admin</h5>
    </div>
    <div class="card-body">
        <div class="alert alert-info border-0 shadow-sm">
            <i class="fas fa-info-circle mr-2"></i> Create a new admin user. A new database will be automatically created for this admin.
        </div>

        <?php $form = ActiveForm::begin([
            'options' => ['class' => 'needs-validation'],
            'fieldConfig' => [
                'template' => "{label}\n{input}\n{hint}\n{error}",
                'labelOptions' => ['class' => 'form-label font-weight-bold'],
                'inputOptions' => ['class' => 'form-control'],
                'errorOptions' => ['class' => 'invalid-feedback'],
            ],
        ]); ?>

        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'username')->textInput([
                    'placeholder' => 'Enter username',
                    'required' => true
                ])->hint('Username will be used to create the database name (e.g., db_username)') ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'email')->input('email', [
                    'placeholder' => 'Enter email address',
                    'required' => true
                ]) ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'password')->passwordInput([
                    'placeholder' => 'Enter password',
                    'required' => true
                ])->hint('Password should be at least 6 characters long') ?>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label font-weight-bold">Confirm Password</label>
                    <input type="password" class="form-control" placeholder="Confirm password" required>
                    <div class="form-text">Please confirm your password</div>
                </div>
            </div>
        </div>

        <div class="form-group mt-4">
            <?= Html::submitButton('<i class="fas fa-save mr-2"></i>Create Admin', [
                'class' => 'btn btn-primary btn-lg',
                'style' => 'min-width: 200px;'
            ]) ?>
            
            <?= Html::a('<i class="fas fa-arrow-left mr-2"></i>Back to Dashboard', ['index'], [
                'class' => 'btn btn-secondary btn-lg ml-2',
                'style' => 'min-width: 200px;'
            ]) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>

<!-- Additional Info Card -->
<div class="card">
    <div class="card-header">
        <h6 class="mb-0"><i class="fas fa-info-circle mr-2"></i>What happens when you create an admin?</h6>
    </div>
    <div class="card-body">
        <ul class="list-unstyled mb-0">
            <li class="mb-2"><i class="fas fa-check text-success mr-2"></i>A new admin user account will be created</li>
            <li class="mb-2"><i class="fas fa-check text-success mr-2"></i>A dedicated database will be created (db_username)</li>
            <li class="mb-2"><i class="fas fa-check text-success mr-2"></i>Database schema will be automatically imported</li>
            <li class="mb-2"><i class="fas fa-check text-success mr-2"></i>Admin user will be added to the new database</li>
            <li class="mb-0"><i class="fas fa-check text-success mr-2"></i>Admin will have full access to their dedicated system</li>
        </ul>
    </div>
</div>
