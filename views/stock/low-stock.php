<?php

use yii\helpers\Html;

$this->title = '⚠️ Low Stock Items';
$this->params['breadcrumbs'][] = $this->title;
?>

<h3 class="mb-4"><?= Html::encode($this->title) ?></h3>

<?php if (empty($lowStockItems)): ?>
    <div class="alert alert-success">
        🎉 All stock levels are healthy. No items below 10.
    </div>
<?php else: ?>
    <div class="row">
        <?php foreach ($lowStockItems as $item): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card border-danger shadow h-100">
                    <div class="card-header bg-danger text-white">
                        🔁 <?= Html::encode($item->item_name) ?>
                    </div>
                    <div class="card-body">
                        <p><strong>Category:</strong> <?= Html::encode($item->category) ?></p>
                        <p><strong>Quantity:</strong>
                            <span class="badge bg-danger"><?= $item->quantity ?></span>
                        </p>
                        <p><strong>Description:</strong><br><?= nl2br(Html::encode($item->description)) ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
