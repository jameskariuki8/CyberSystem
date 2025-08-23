<?php

use app\models\Stock;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\StockSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Stock Inventory';
$this->params['breadcrumbs'][] = $this->title;
?>
<!-- Include Bootstrap Icons if not yet added -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<div class="container mt-4 stock-index">

    <div class="card shadow-lg" style="border-radius: 1rem;">
        <div class="card-header d-flex justify-content-between align-items-center text-white"
             style="background: linear-gradient(to right, #1d2b64, #f8cdda); border-radius: 1rem 1rem 0 0;">
            <h5 class="mb-0"><?= Html::encode($this->title) ?></h5>
            <?= Html::a('<i class="bi bi-plus-circle"></i> Create Stock', ['create'], [
                'class' => 'btn btn-light btn-sm rounded-pill',
                'style' => 'font-weight: 500;',
                'title' => 'Add new stock item'
            ]) ?>
        </div>

        <div class="card-body p-3">
            <div class="table-responsive">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'summaryOptions' => ['class' => 'text-muted'],
                'tableOptions' => ['class' => 'table table-striped table-bordered table-hover align-middle'],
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

                    'item_name',
                    'category',
                    [
                        'attribute' => 'description',
                        'contentOptions' => ['style' => 'min-width: 180px;'],
                    ],
                    [
                        'attribute' => 'quantity',
                        'contentOptions' => ['style' => 'text-align: center;'],
                    ],
                    [
                        'label' => 'Total Buying Price',
                        'format' => ['currency', 'KES'],
                        'value' => function ($model) {
                            return $model->totalBuyingCost;
                        },
                        'contentOptions' => ['style' => 'width: 140px; text-align: right; color: #004d00; font-weight: bold; font-size: 15px'],
                         'headerOptions' => [
                            'style' => 'color: #004d00; font-weight: bold;', 
                        ],
                    ],
                    [
                        'attribute' => 'cost_price',
                        'format' => ['currency', 'KES'],
                        'contentOptions' => ['style' => 'width: 120px; text-align: right;'],
                    ],
                    [
                        'attribute' => 'selling_price',
                        'format' => ['currency', 'KES'],
                        'contentOptions' => ['style' => 'width: 120px; text-align: right;'],                       
                    ],     
                    [
                        'label' => 'Profit Returned',
                        'format' => ['currency', 'KES'],
                        'value' => function ($model) {
                            return $model->totalProfit;
                        },
                        'contentOptions' => ['style' => 'width: 140px; text-align: right; color: #002266; font-weight: bold; font-size: 15px'],
                        'headerOptions' => [
                            'style' => 'color: #002266; font-weight: bold;',
                        ],
                    ],               

                    [
                        'header' => '⚙️ Actions',
                        'class' => ActionColumn::className(),
                         'template' => in_array(Yii::$app->user->identity->role, ['superadmin', 'admin']) 
                            ? '{view} {update} {delete}' 
                            : (Yii::$app->user->identity->role === 'staff' 
                                ? '{view} {update}' : '{view}'),
                        'urlCreator' => function ($action, Stock $model, $key, $index, $column) {
                            return Url::toRoute([$action, 'id' => $model->id]);
                        },
                        'contentOptions' => ['style' => 'white-space: nowrap; width: 120px; text-align: center;'],
                    ],

                    [
                        'label' => 'Restock',
                        'format' => 'raw',
                        'headerOptions' => ['style' => 'text-align: center;'],
                        'contentOptions' => ['style' => 'text-align: center;'],
                        'value' => function ($model) {
                            return Html::a('<i class="bi bi-box-arrow-in-down"></i> Restock', 
                                ['stock/restock', 'item_name' => $model->item_name],
                                [
                                    'class' => 'btn btn-sm btn-warning rounded-pill',
                                    'title' => 'Restock this item',
                                ]
                            );
                        },
                    ],
                ],
            ]); ?>
            </div>
        </div>
    </div>
</div>

<!-- Include Bootstrap Icons if not already included -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
