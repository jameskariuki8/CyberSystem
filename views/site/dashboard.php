<?php
use yii\helpers\Html;


//$this->title = 'Cyber Dashboard';
//$this->params['breadcrumbs'][] = $this->title;

// Register Chart.js via CDN
$this->registerJsFile('https://cdn.jsdelivr.net/npm/chart.js', ['depends' => [\yii\web\JqueryAsset::class]]);
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<?php
// Count low stock items
$lowStockCount = \app\models\Stock::find()
    ->where(['<', 'quantity', 10])
    ->count();

if ($lowStockCount > 0): ?>
    <div class="alert shadow-sm" style="background-color: #424c74ff; color: #fff; border-left: 6px solid #ff5555;">
        <h5 class="mb-1"><i class="bi bi-exclamation-triangle-fill"></i> Low Stock Alert</h5>
        <p><?= $lowStockCount ?> item(s) are running low (less than 10 in quantity).</p>
        <?= Html::a('🔍 View Low Stock Items', ['stock/low-stock'], ['class' => 'btn btn-outline-light btn-sm']) ?>
       <!--button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button-->
    </div>
<?php endif; ?>

<style>
.card-summary {
    border-radius: 1rem;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    transition: 0.3s ease-in-out;
}
.card-summary:hover {
    transform: translateY(-5px);
}
.card-header {
    font-weight: bold;
    font-size: 1.2rem;
    background: #1d2b64;
    color: white;
    border-radius: 1rem 1rem 0 0;
}
.card-body {
    font-size: 1.5rem;
    color: #333;
}
</style>

<div class="container mt-5">
    <h1 class="mb-4 text-center text-primary"><?= Html::encode($this->title) ?></h1>

    <div class="row">
        <?php
        $cards = [
            'Today\'s Income' => $todayIncome,
            'Weekly Income' => $weeklyIncome,
            'Monthly Income' => $monthlyIncome,
            'Stationery Income' => $stationeryIncome,
            'Cyber Services Income' => $serviceIncome,
            'Total Revenue' => $totalRevenue,
            'Net Income'=>$netIncome //
        ];

        foreach ($cards as $title => $amount): ?>
            <div class="col-md-4 mb-3">
                <div class="card card-summary 
                    <?= ($title === 'Total Revenue') ? 'total-income-card' : (($title === 'Net Income') ? 'net-income-card' : '') ?>">
                    <div class="card-header"><?= Html::encode($title) ?></div>
                    <div class="card-body">Ksh <?= number_format($amount, 2) ?></div>
                </div>
            </div>
        <?php endforeach; ?>       
        
    </div>

    <hr class="my-5">

    <div class="row">
        <div class="col-md-6">
            <h5 class="text-center">Income Overview (Bar)</h5>
            <canvas id="barChart" style="width:100%; max-width:400px; height:250px;"></canvas>
            
        </div>
        <div class="col-md-6">
            <h5 class="text-center">Profit Chart</h5>
            <canvas id="profitChart" style="width:100%; max-width:350px; height:200px;"></canvas>

        </div>
    </div>

    <hr class="my-5">

    <div class="card shadow">
        <div class="card-header custom-header text-white">
            <h5 class="mb-0">Top 5 Best-Selling Items</h5>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover table-striped table-compact  mb-0">
                <thead class="custom-table-head">
                    <tr>
                        <th>#</th>
                        <th>Item Name</th>
                        <th>Total Sold</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bestSellingItems as $index => $item): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= Html::encode($item['item_name']) ?></td>
                            <td><?= Html::encode($item['total_sold']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($bestSellingItems)): ?>
                        <tr>
                            <td colspan="3" class="text-center text-muted">No sales data available.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.table-compact th, .table-compact td {
        padding: 0.45rem 0.75rem;
        font-size: 0.95rem;
        vertical-align: middle;
    }

    .table-compact thead th {
        font-weight: 600;
    }

    .table-compact {
        margin-bottom: 0;
    }

         
        /*Styling the All time Revenue*/
    .total-income-card {
        background: linear-gradient(135deg, #2d5986, #538cc6);
        color: white;
    }
    .total-income-card .card-header {
        background: transparent;
        color: #fff;
        font-size: 1.1rem;
        font-weight: bold;
        border-bottom: 1px solid rgba(255,255,255,0.2);
    }
    .total-income-card .card-body {
        font-size: 1.7rem;
        color: #fff;
    }  

    .net-income-card {
    background: linear-gradient(135deg, #3a6073, #16222a); /* green-teal blend */
    color: white;
    }
    .net-income-card .card-header {
        background: transparent;
        color: #fff;
        font-size: 1.1rem;
        font-weight: bold;
        border-bottom: 1px solid rgba(255,255,255,0.2);
    }
    .net-income-card .card-body {
        font-size: 1.7rem;
        color: #fff;
    }

</style>


<?php

// Pass PHP data to JS safely
$this->registerJs("
    const barCtx = document.getElementById('barChart').getContext('2d');
    const barChart = new Chart(barCtx, {
        type: 'bar',
        data: {
            labels: ['Today', 'This Week', 'This Month'],
            datasets: [{
                label: 'Ksh',
                data: [{$todayIncome}, {$weeklyIncome}, {$monthlyIncome}],
                backgroundColor: ['#F7CAC9', '#A3C9A8', '#92A8D1'],
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                title: { display: true, text: 'Income Summary' }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: value => 'Ksh ' + value
                    }
                }
            }
        }
    });

    const profitCtx = document.getElementById('profitChart').getContext('2d');
    new Chart(profitCtx, {
        type: 'bar',
        data: {
            labels: ['Existing Stock Value', 'Total Sales Value'],
            datasets: [{
                label: 'Ksh',
                data: [{$totalStockValue}, {$totalSalesValue}],
                backgroundColor: ['#61707dff', '#00c0ef'],
                borderColor: ['#5a6268', '#00acc1'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                title: { display: true, text: 'Stock Value vs Sales (Profit Insight)' },
                tooltip: {
                    callbacks: {
                        label: context => 'Ksh ' + context.raw.toLocaleString()
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: value => 'Ksh ' + value.toLocaleString()
                    }
                }
            }
        }
    });
");
?>
