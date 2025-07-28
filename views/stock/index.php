<?php

use app\models\Stock;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\StockSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Stocks';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="stock-index">

    <h1><?= Html::encode($this->title) ?></h1>

   

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Stock Sales', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'item_name',
            'category',
            'quantity',
            'cost_price',
            'selling_price',
            'description',
            //'added_date',
            [
                'class' => ActionColumn::className(),
                'template'=>Yii::$app->user->identity->role=='admin' ? '{view} {update} {delete}' : '{view}',
                'urlCreator' => function ($action, Stock $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
            [
                'label' => 'Restock',
                'format' => 'raw',
                'headerOptions' => ['style' => 'color: #1a75ff;'],
                'value' => function ($model) {
                    return Html::a('Restock', ['stock/restock', 'item_name' => $model->item_name], [
                        'class' => 'btn btn-sm btn-warning',
                        'title' => 'Restock this item',
                        
                        
                    ]);
                },
            ],

            
        ],
    ]); ?>


<?php
$this->registerCss("
    .table {
        border: 1px solid #ddd;
        border-radius: 12px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 1);
    }
    .table th {
        background-color: #0004ff28;
        color: white;
        text-align: center;
    }
    .table td {
        text-align: center;
    }
");
?>



</div>
