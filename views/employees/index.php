<?php

use app\models\Employees;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\EmployeesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Employees';
$this->params['breadcrumbs'][] = $this->title;
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<div class="container mt-5 employees-index">
    <div class="card shadow-sm">
        <div class="card-header text-white d-flex justify-content-between align-items-center"
             style="background: linear-gradient(to right, #1d2b64, #f8cdda);">
            <h5 class="mb-0"> <?= Html::encode($this->title) ?></h5>
            <?= Html::a('<i class="bi bi-plus-circle-fill"></i> Add Employee', ['create'], ['class' => 'btn btn-light btn-sm']) ?>
        </div>

        <div class="card-body p-3 table-responsive">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'tableOptions' => ['class' => 'table table-hover table-bordered table-striped mb-0'],
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

               
                    [
                        'attribute' => 'name',
                        'label' => 'Employee Name',
                        'contentOptions' => ['style' => 'font-weight: 500;']
                    ],
                    [
                        'attribute' => 'created_at',
                        'format' => ['date', 'php:Y-m-d H:i'],
                        'label' => 'Joined On'
                    ],
                    [
                        'class' => ActionColumn::class,
                        'template' => in_array(Yii::$app->user->identity->role,['superadmin','admin'])
                            ? '{view} {update} {delete}'
                            : (Yii::$app->user->identity->role === 'staff' ? '{view} {update}' : '{view}'),
                        'urlCreator' => function ($action, Employees $model, $key, $index, $column) {
                            return Url::toRoute([$action, 'id' => $model->id]);
                        },
                        'header' => '⚙️ Actions',
                        'buttons' => [
                            'view' => fn($url) => Html::a('<i class="bi bi-eye"></i>', $url, ['title' => 'View']),
                            'update' => fn($url) => Html::a('<i class="bi bi-pencil-square"></i>', $url, ['title' => 'Update']),
                            'delete' => fn($url) => Html::a('<i class="bi bi-trash-fill"></i>', $url, [
                                'title' => 'Delete',
                                'data-confirm' => 'Are you sure you want to delete this employee?',
                                'data-method' => 'post',
                            ]),
                        ],
                        'contentOptions' => ['style' => 'min-width:100px; text-align:center;']
                    ],
                ],
            ]); ?>
        </div>
    </div>
</div>
