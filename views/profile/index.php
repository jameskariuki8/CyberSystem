<?php

/** @var yii\web\View $this */
/** @var app\models\Users $user */

use yii\bootstrap5\Html;
use yii\bootstrap5\Alert;

$this->title = 'My Profile';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="profile-index">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user-circle me-2"></i>
                        <?= Html::encode($this->title) ?>
                    </h3>
                </div>
                <div class="card-body">
                    <?php if (Yii::$app->session->hasFlash('success')): ?>
                        <?= Alert::widget([
                            'options' => ['class' => 'alert-success'],
                            'body' => Yii::$app->session->getFlash('success'),
                        ]) ?>
                    <?php endif; ?>

                    <?php if (Yii::$app->session->hasFlash('error')): ?>
                        <?= Alert::widget([
                            'options' => ['class' => 'alert-danger'],
                            'body' => Yii::$app->session->getFlash('error'),
                        ]) ?>
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-md-4 text-center">
                            <div class="profile-avatar mb-3">
                                <i class="fas fa-user-circle" style="font-size: 100px; color: #6c757d;"></i>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="profile-info">
                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Username:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        <?= Html::encode($user->username) ?>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Email:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        <?= Html::encode($user->email ?: 'Not provided') ?>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Role:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        <span class="badge bg-primary">
                                            <?= Html::encode(ucfirst($user->role)) ?>
                                        </span>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Status:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        <span class="badge bg-<?= $user->status === 'active' ? 'success' : 'danger' ?>">
                                            <?= Html::encode(ucfirst($user->status)) ?>
                                        </span>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Created:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        <?= Html::encode($user->created_at ? Yii::$app->formatter->asDatetime($user->created_at) : 'Not available') ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="profile-actions">
                        <h5 class="mb-3">
                            <i class="fas fa-cog me-2"></i>
                            Account Settings
                        </h5>
                        
                        <div class="d-grid gap-2 d-md-block">
                            <?= Html::a(
                                '<i class="fas fa-key me-2"></i>Update Password',
                                ['profile/update-password'],
                                ['class' => 'btn btn-primary']
                            ) ?>
                            
                            <?= Html::a(
                                '<i class="fas fa-arrow-left me-2"></i>Back to Dashboard',
                                ['site/dashboard'],
                                ['class' => 'btn btn-secondary']
                            ) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> 