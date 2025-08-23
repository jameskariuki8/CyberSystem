<?php

use app\models\Services;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\ServicesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Services';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container mt-4 services-index">

    <div class="card shadow-lg" style="border-radius: 1rem;">
        <div class="card-header text-white d-flex justify-content-between align-items-center" 
             style="background: linear-gradient(to right, #1d2b64, #f8cdda); border-radius: 1rem 1rem 0 0;">
            <h5 class="mb-0"><?= Html::encode($this->title) ?></h5>
            <?= Html::a('<i class="bi bi-plus-circle"></i> Create Service', ['create'], [
                'class' => 'btn btn-light btn-sm rounded-pill',
                'style' => 'font-weight: 500;'
            ]) ?>
        </div>

        <div class="card-body p-3 table-responsive">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'tableOptions' => ['class' => 'table table-hover table-striped table-bordered'],
                'pager' => [
                    'class' => \yii\bootstrap5\LinkPager::class,
                    'options' => ['class' => 'pagination justify-content-center'], 
                    'linkContainerOptions' => ['class' => 'page-item'],
                    'linkOptions' => ['class' => 'page-link rounded-pill shadow-sm px-3 mx-1'], 
                    'disabledPageCssClass' => 'disabled',
                    'prevPageLabel' => '<i class="bi bi-arrow-left"></i>',
                    'nextPageLabel' => '<i class="bi bi-arrow-right"></i>',
                    'maxButtonCount' => 5,
                ],
                'summaryOptions' => ['class' => 'text-muted'],
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                
                    'service_name',
                    'description',
                    [
                        'attribute' => 'price',
                        'format' => ['currency', 'KES'],
                        'contentOptions' => ['style' => 'width: 120px'],
                    ],
                    [
                        'attribute' => 'service_date',
                        'format' => ['date', 'php:Y-m-d'],
                        'contentOptions' => ['style' => 'width: 130px'],
                    ],
                    [
                        'attribute' => 'employee_id',
                        'label' => 'Served By',
                        'value' => function ($model) {
                            return $model->employee ? $model->employee->name : 'Not Assigned';
                        },
                        'contentOptions' => ['style' => 'min-width: 150px'],
                    ],
                    [
                        'header' => '⚙️ Actions',
                        'class' => ActionColumn::className(),
                        'template' => in_array(Yii::$app->user->identity->role, ['superadmin', 'admin']) 
                            ? '{view} {update} {delete}' 
                            : (Yii::$app->user->identity->role === 'staff' 
                                ? '{view} {update}' : '{view}'),
                        'urlCreator' => function ($action, Services $model, $key, $index, $column) {
                            return Url::toRoute([$action, 'id' => $model->id]);
                        },
                        'contentOptions' => ['style' => 'white-space: nowrap; width: 120px;'],
                    ],
                ],
            ]); ?>
        </div>
    </div>
</div>

<!-- Bootstrap Icons (if not already included) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
