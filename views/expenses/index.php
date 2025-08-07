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
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<style>
    .custom-create-btn {
        background: linear-gradient(to right,  #1d2b64,  #61707d);
        color: white;
        border: none;
        padding: 8px 16px;
        font-weight: 500;
        border-radius: 6px;
        transition: background 0.3s ease;
    }
    .custom-create-btn:hover {
        background: linear-gradient(to right,  #1d2b64, #1d2b64);
        color: #fff;
    }

    .expenses-table thead th {
        background-color: #1d2b64;
        color: white !important;
        font-weight: bold;
        text-align: center;
        
    }
    .expenses-table thead th a {
        color: white;
        text-decoration: none;
        font-weight: bold;
    }

    .expenses-table td {
        vertical-align: middle;
        text-align: center;
    }

    .expenses-summary-card {
        background: linear-gradient(to right, #1d2b64, #61707d);
        color: white;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    th, td {
        padding: 13px 11px !important;
    }
</style>

<div class="expenses-index">

    <h1 style="color: black; font-weight: bold; font-size: 30px;"><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('<i class="bi bi-plus-circle-fill"></i> Create Expense', ['create'], ['class' => 'custom-create-btn']) ?>
    </p>

  <div class="card shadow border-0 mb-4">
    <div class="card-body p-3 table-responsive">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'tableOptions' => ['class' => 'table table-hover table-striped expenses-table'],
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],
               
               
                'expense_type',
                [
                    'attribute' => 'amount',
                    'format' => ['decimal', 2],
                    'contentOptions' => ['style' => 'color: #1d2b64; font-weight: bold;'],
                ],
                [
                    'attribute' => 'description',
                    'value' => function ($model) {
                        return $model->description ?: '<span class="text-muted">N/A</span>';
                    },
                    'format' => 'html'
                ],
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
                                return '<span class="badge bg-secondary">' . Html::encode($model->status) . '</span>';
                        }
                    },
                ],
                [
                    'attribute' => 'created_at',
                    'format' => ['date', 'php:d M Y'],
                ],
                 [
                        'class' => ActionColumn::class,
                        'template' => in_array(Yii::$app->user->identity->role, ['superadmin', 'admin']) 
                            ? '{view} {update} {delete}' 
                            : (Yii::$app->user->identity->role === 'staff' 
                                ? '{view}' : '{view}'),
                        'urlCreator' => function ($action, Expenses $model, $key, $index, $column) {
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


    <!-- Total Expenses Card -->
    <div class="card mt-4 shadow-sm border-0 expenses-summary-card">
        <div class="card-body d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-cash-stack"></i> Total Expenses</h5>
            <h4 class="mb-0">KES <?= number_format($totalExpenses, 2) ?></h4>
        </div>
    </div>

</div>
