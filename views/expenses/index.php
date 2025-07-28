<?php

use app\models\Expenses;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\ExpensesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Expenses';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="expenses-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Expenses', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'expense_type',
            'amount',
            'description',               
           
            [
                'attribute' => 'status',
                'format' => 'html',
                'value' => function ($model) {
                    switch ($model->status) {
                        case 'Pending':
                            return '<span class="badge bg-warning text-dark">Pending</span>';
                        case 'Approved':
                            return '<span class="badge bg-success">Approved</span>';
                        case 'Rejected':
                            return '<span class="badge bg-danger">Rejected</span>';
                        default:
                            return '<span class="badge bg-secondary">' . $model->status . '</span>';
                    }
                },
                'contentOptions' => ['style' => 'text-align: center;'],
            ],
             'created_at',

            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Expenses $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>
        <div class="card mt-4 shadow-sm border-0">
        <div class="card-body d-flex justify-content-between align-items-center" style="background: linear-gradient(to right, #343a40, #6c757d); color: #fff; border-radius: 8px;">
            <h5 class="mb-0"> Total Expenses</h5>
            <h4 class="mb-0">KES <?= number_format($totalExpenses, 2) ?></h4>
        </div>
    </div>



</div>
