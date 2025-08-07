<?php

/** @var yii\web\View $this */
/** @var app\models\Profile $model */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Alert;

$this->title = 'Update Password';
$this->params['breadcrumbs'][] = ['label' => 'My Profile', 'url' => ['profile/index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="profile-update-password">
    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-key me-2"></i>
                        <?= Html::encode($this->title) ?>
                    </h3>
                </div>
                <div class="card-body">
                    <?php if (Yii::$app->session->hasFlash('error')): ?>
                        <?= Alert::widget([
                            'options' => ['class' => 'alert-danger'],
                            'body' => Yii::$app->session->getFlash('error'),
                        ]) ?>
                    <?php endif; ?>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Password Requirements:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Minimum 6 characters long</li>
                            <li>Must be different from current password</li>
                        </ul>
                    </div>

                    <?php $form = ActiveForm::begin([
                        'id' => 'update-password-form',
                        'options' => ['class' => 'form-horizontal'],
                        'fieldConfig' => [
                            'template' => "{label}\n{input}\n{error}",
                            'labelOptions' => ['class' => 'col-form-label'],
                            'inputOptions' => ['class' => 'form-control'],
                            'errorOptions' => ['class' => 'invalid-feedback'],
                        ],
                    ]); ?>

                    <?= $form->field($model, 'current_password')->passwordInput([
                        'placeholder' => 'Enter your current password'
                    ]) ?>

                    <?= $form->field($model, 'new_password')->passwordInput([
                        'placeholder' => 'Enter your new password'
                    ]) ?>

                    <?= $form->field($model, 'confirm_password')->passwordInput([
                        'placeholder' => 'Confirm your new password'
                    ]) ?>

                    <div class="form-group">
                        <div class="d-grid gap-2 d-md-block">
                            <?= Html::submitButton(
                                '<i class="fas fa-save me-2"></i>Update Password',
                                ['class' => 'btn btn-primary', 'name' => 'update-password-button']
                            ) ?>
                            
                            <?= Html::a(
                                '<i class="fas fa-arrow-left me-2"></i>Back to Profile',
                                ['profile/index'],
                                ['class' => 'btn btn-secondary']
                            ) ?>
                        </div>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div> 