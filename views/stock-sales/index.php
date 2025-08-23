<?php

use app\models\StockSales;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\StockSalesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Stock Sales';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="stock-sales-index">

    <h1 style="font-family: 'Segoe UI', sans-serif; font-size: 30px">
        <?= Html::encode($this->title) ?>
    </h1>

    <p>
        <?= Html::a('<i class="bi bi-plus-circle me-1"></i> Create Stock Sale', ['create'], [
            'class' => 'btn btn-gradient-primary text-white fw-semibold shadow-sm px-4 py-2',
            'style' => 'background: #1d2b64; border: none;'
        ]) ?>
    </p>

    <div class="card shadow rounded-4 border-0">
        <div class="card-header text-white fw-semibold fs-5 rounded-top-4"
             style="background: linear-gradient(60deg, #1d2b64, #f8cdda); font-family: Segoe UI;">
            Sales Records Overview
        </div>
        <div class="card-body p-0 table-responsive">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'tableOptions' => ['class' => 'table table-striped table-hover mb-0 align-middle'],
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

                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    [
                        'attribute' => 'item_name',
                        'label' => 'Item Name',
                        'value' => fn($model) => $model->stock->item_name ?? 'N/A',
                        'contentOptions' => ['class' => 'text-dark'],
                    ],
                    [
                        'attribute' => 'description',
                        'label' => 'Description',
                        'value' => fn($model) => $model->stock->description ?? 'No description',
                        'contentOptions' => ['class' => 'text-muted'],
                    ],
                    [
                        'attribute' => 'quantity_sold',
                        'label' => 'Qty Sold',
                        'contentOptions' => ['class' => 'fw-semibold'],
                    ],
                    [
                        'attribute' => 'cost_price',
                        'value' => function ($model) {
                            return $model->stock ? $model->stock->cost_price : 'N/A';
                        },
                        'label' => 'Buying Price',
                        'contentOptions'=>['class'=>'fw-semibold','style'=>'color: #004d00'],
                    ],
                    [
                        'attribute' => 'selling_price',
                        'label' => 'Selling Price',
                        'format' => ['decimal', 2],
                        'contentOptions' => ['class' => 'fw-semibold','style'=>'color: #cc0000'],
                    ],
                    [
                        'attribute' => 'total_price',
                        'label' => 'Total',
                        'format' => ['decimal', 2],
                        'contentOptions' => ['class' => 'fw-semibold'],
                    ],
                    [
                        'attribute' => 'profit',
                        'label' => 'Profit',
                        'value' => function ($model) {
                            $cost = $model->stock ? $model->stock->cost_price : 0;
                            return ($model->selling_price - $cost) * $model->quantity_sold;
                        },
                        'format' => ['decimal', 2],
                        'contentOptions' => ['class' => 'fw-semibold','style' => 'color: #001a4d;'],
                    ],

                    [
                        'attribute' => 'employee_id',
                        'label' => 'Sold By',
                        'value' => fn($model) => $model->employee->name ?? 'N/A',
                    ],
                    [
                        'attribute' => 'payment_mode',
                        'label' => 'Payment Mode',
                        'value' => fn($model) => $model->payment_mode ?? 'N/A',
                        'contentOptions' => ['class' => 'fw-semibold','style'=>'color:  #66194d;'],
                    ],
                     [
                        'attribute' => 'transaction_code',
                        'label' => 'Transaction Code',
                        'contentOptions' => ['class' => 'fw-semibold'],
                    ],
                    [
                        'attribute' => 'selling_date',
                        'label' => 'Date Sold',
                        'format' => ['datetime', 'php:Y-m-d H:i'],
                        'contentOptions' => ['class' => 'text-muted'],
                    ],
                    [
                        'class' => ActionColumn::class,
                        'template' => in_array(Yii::$app->user->identity->role, ['superadmin', 'admin']) 
                            ? '{view} {update} {delete}' 
                            : (Yii::$app->user->identity->role === 'staff' 
                                ? '{view} {update}' : '{view}'),
                                
                        'urlCreator' => function ($action, StockSales $model) {
                            return Url::toRoute([$action, 'id' => $model->id]);
                        },
                        'contentOptions' => ['style' => 'white-space: nowrap'],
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
<!-- Bootstrap Icons (if not already included globally) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">