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

    <h1 class="mb-4"><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Stock Sales', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <div class="card shadow rounded-4 border-0">
        <div class="card-header bg-primary text-white fw-bold fs-5 rounded-top-4">
            Sales Records
        </div>
        <div class="card-body p-0 table-responsive">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'tableOptions' => ['class' => 'table table-striped table-hover mb-0'],
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    [
                        'attribute' => 'item_name',
                        'label' => 'Item Name',
                        'value' => function($model) {
                            return $model->stock->item_name ?? 'N/A';
                        }
                    ],
                    [
                        'attribute' => 'description',
                        'label' => 'Description',
                        'value' => function($model) {
                            return $model->stock->description ?? 'No description';
                        }
                    ],
                    'quantity_sold',
                   [
                        'attribute' => 'selling_price',
                        'label' => 'Unit Price',
                        'format' => ['decimal', 2],
                    ],
                    [
                        'attribute' => 'total_price',
                        'label' => 'Total',
                        'format' => ['decimal', 2],
                    ],    
                   
                    [
                        'attribute' => 'employee_id',
                        'label' => 'Sold By',
                        'value' => function($model) {
                            return $model->employee->name ?? 'N/A';
                        },                        
                    ],
                     [
                        'attribute' => 'payment_mode',
                        'label' => 'Payment Mode',
                        'value' => function($model) {
                            return $model->payment_mode ?? 'N/A'; // Directly from StockSales
                        },                                              
                       
                    ],

                    [
                        'attribute' => 'selling_date',
                        'format' => ['datetime', 'php:Y-m-d H:i'],
                        'label' => 'Date Sold'
                    ],
                    [
                        'class' => ActionColumn::class,
                        'template'=>Yii::$app->user->identity->role=='admin' ? '{view} {update} {delete}' : '{view}',
                        'urlCreator' => function ($action, StockSales $model, $key, $index, $column) {
                            return Url::toRoute([$action, 'id' => $model->id]);
                        }
                    ],
                ],
            ]); ?>
        </div>
    </div>
</div>
