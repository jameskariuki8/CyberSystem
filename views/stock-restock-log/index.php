<?php

use yii\helpers\Html;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\StockRestockLogSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Restock History';
$this->params['breadcrumbs'][] = $this->title;
?>

<!-- Full Width Page Container -->
<div class="container-fluid px-4">

    <!-- Section Header Card -->
    <div class="card shadow-lg mt-4 mb-3" style="border-radius: 1rem; overflow: hidden;">
        <div class="card-header d-flex align-items-center text-white" style="background: linear-gradient(to right, #1d2b64, #f8cdda);">
            <i class="bi bi-clock-history me-2" style="font-size: 1.3rem;"></i>
            <h5 class="mb-0"> <?= Html::encode($this->title) ?> </h5>
        </div>        
    </div>

    <!-- Table Card -->
    <div class="card shadow" style="border-radius: 1rem; overflow: hidden;">
        <div class="card-body pt-3 table-responsive">           
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'summaryOptions' => ['class' => 'text-muted mb-2'],
                'tableOptions' => ['class' => 'table table-bordered table-hover table-striped table-sm align-middle'],
                'rowOptions' => ['style' => 'vertical-align: middle;'],
                'columns' => [
                    [
                        'class' => 'yii\grid\SerialColumn',
                        'headerOptions' => ['style' => 'width: 50px; text-align: center;'],
                        'contentOptions' => ['style' => 'text-align: center;'],
                    ],
                    [
                        'label' => 'Item Name',
                        'attribute' => 'stock_id',
                        'value' => fn($model) => $model->stock->item_name ?? 'Unknown',
                        'contentOptions' => ['style' => 'min-width: 180px; font-weight: 500;'],
                    ],
                    [
                        'attribute' => 'quantity_restocked',
                        'contentOptions' => ['style' => 'text-align: center;'],
                        'headerOptions' => ['style' => 'text-align: center'],
                    ],
                    [
                        'attribute' => 'restock_price',
                        'format' => ['currency', 'KES'],
                        'contentOptions' => ['style' => 'text-align: right; text-align: center;'],
                        'headerOptions' => ['style' => 'text-align: center'],
                        
                    ],
                    [
                        'label' => 'Total Cost',
                        'format' => ['currency', 'KES'],
                        'value' => fn($model) => $model->restock_price * $model->quantity_restocked,
                        'contentOptions' => ['style' => 'text-align: center; font-weight: bold; width: 120px; color: #006666'],
                        'headerOptions' => ['style' => 'color: #006666; text-align: center'],
                        
                    ],
                    [
                        'attribute' => 'restocked_at',
                        'format' => ['date', 'php:d M Y H:i'],
                        'contentOptions' => ['style' => 'white-space: nowrap;'],
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{view}{update}{delete}',
                        'header' => 'View',
                        'headerOptions' => ['style' => 'color:  #004de6;'],
                        'contentOptions' => ['style' => 'text-align: center;'],
                        'buttons' => [
                            'view' => function ($url, $model) {
                                return Html::a('<i class="bi bi-eye-fill"></i>', $url, [
                                    'title' => 'View Log',
                                    'class' => 'btn btn-sm btn-outline-dark rounded-circle'
                                ]);
                            },
                            'update' => function ($url, $model) {
                                return Html::a('<i class="bi bi-pencil-fill"></i>', $url, [
                                    'title' => 'Edit',
                                    'class' => 'btn btn-sm btn-outline-dark rounded-circle me-1'
                                ]);
                            },
                            'delete' => function ($url, $model) {
                                return Html::a('<i class="bi bi-trash-fill"></i>', $url, [
                                    'title' => 'Delete',
                                    'class' => 'btn btn-sm btn-outline-dark rounded-circle',
                                    'data' => [
                                        'confirm' => 'Are you sure you want to delete this item?',
                                        'method' => 'post',
                                    ],
                                ]);
                            },
                        ],
                    ],
                ],
            ]); ?>         

        </div>
    </div>
</div>


<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
