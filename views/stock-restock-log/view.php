<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\StockRestockLog $model */

$this->title = 'Restock Log #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Restock History', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="stock-restock-log-view card mt-4 shadow-lg" style="max-width: 600px; margin: auto; border-radius: 1rem;">

    <div class="card-header bg-dark text-white text-center" style="border-radius: 1rem 1rem 0 0;">
        <h5><?= Html::encode($this->title) ?></h5>
    </div>

    <div class="card-body">
        <?= DetailView::widget([
            'model' => $model,
            'attributes' => [
                [
                    'label' => 'Item Name',
                    'value' => $model->stock->item_name ?? 'Unknown',
                ],
                'quantity_restocked',
                [
                    'attribute' => 'restock_price',
                    'format' => ['currency', 'KES'],
                ],
                [
                    'label' => 'Total Cost',
                    'value' => 'KES ' . number_format($model->quantity_restocked * $model->restock_price, 2),
                ],
                [
                    'attribute' => 'restocked_at',
                    'format' => ['date', 'php:d M Y H:i'],
                ],
            ],
        ]) ?>
    </div>
</div>
