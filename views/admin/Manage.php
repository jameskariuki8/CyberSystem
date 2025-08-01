

<?php
 $this->context->layout = 'admin'; 

use yii\helpers\Html;
use yii\grid\GridView;
use app\models\Users;


$this->title = 'Manage Admins';
?>

<h1><?= Html::encode($this->title) ?></h1>
<?php $this->beginPage() ?>
<!DOCTYPE html>

<p><?= Html::a('Create New Admin', ['create'], ['class' => 'btn btn-success']) ?></p>
<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'columns' => [
        'id',
        'username',
        'email',
        'created_at',
        [
            'attribute' => 'status',
            'value' => function ($model) {
                return $model->getStatusLabel();
            },
        ],
        [
            'class' => 'yii\grid\ActionColumn',
            'template' => '{toggle-status}',
            'buttons' => [
                'toggle-status' => function ($url, $model) {
                    $isActive = $model->status === Users::STATUS_ACTIVE;
                    $label = $isActive ? 'Disable' : 'Enable';
                    $btnClass = $isActive ? 'btn-danger' : 'btn-success';

                    return Html::a(
                        $label,
                        ['toggle-status', 'id' => $model->id],
                        [
                            'class' => "btn btn-sm $btnClass",
                            'data-method' => 'post',
                            'data-confirm' => "Are you sure you want to $label this admin?",
                        ]
                    );
                },
            ],
        ],
        // ✅ Your custom "Assign DB" button should be a separate column like this:
        [
            'label' => 'Assign DB',
            'format' => 'raw',
            'value' => function ($model) {
                if ($model->role === 'admin') {
                    return Html::a('Assign DB', ['assign-db', 'id' => $model->id], [
                        'class' => 'btn btn-primary btn-sm',
                        'data-method' => 'post',
                        'data-confirm' => 'Are you sure you want to assign the DB to this admin?',
                    ]);
                }
                return '';
            },
        ],
    ],
]) ?>

<?php $this->endPage() ?>

