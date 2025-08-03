<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap4\NavBar;
use yii\bootstrap4\Nav;

use app\assets\AppAsset;
AppAsset::register($this);


/* @var $this \yii\web\View */
/* @var $content string */

$this->registerCssFile("https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css");

// Register base CSS variables and styles
$this->registerCss(<<<CSS
:root {
    --primary-color: #3498db;
    --secondary-color: #2c3e50;
    --accent-color: #e74c3c;
    --light-color: #ecf0f1;
    --dark-color: #2c3e50;
    --success-color: #2ecc71;
    --warning-color: #f39c12;
    --danger-color: #e74c3c;
    --sidebar-width: 250px;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f5f7fa;
    color: #333;
    line-height: 1.6;
}

/* Custom scrollbar */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

::-webkit-scrollbar-thumb {
    background: var(--primary-color);
    border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
    background: #2980b9;
}

.navbar {
    background: linear-gradient(135deg, var(--primary-color), #2980b9) !important;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    padding: 0.8rem 1rem;
}

.navbar-brand {
    font-weight: 700;
    font-size: 1.4rem;
    display: flex;
    align-items: center;
}

.navbar-brand i {
    margin-right: 10px;
    font-size: 1.6rem;
}

.navbar-nav .dropdown-menu {
    border: none;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    border-radius: 8px;
}

.list-group {
    border-radius: 10px;
    border: none;
    box-shadow: 0 2px 15px rgba(0,0,0,0.05);
}

.list-group-item {
    border: none;
    padding: 1rem 1.5rem;
    margin-bottom: 5px;
    transition: all 0.3s ease;
    border-left: 4px solid transparent;
    font-weight: 500;
}

.list-group-item:hover {
    background-color: rgba(52, 152, 219, 0.1);
    border-left-color: var(--primary-color);
    transform: translateX(5px);
}

.list-group-item i {
    width: 20px;
    margin-right: 10px;
    text-align: center;
}

.list-group-item.active {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
}

.card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    overflow: hidden;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.card-header {
    border-bottom: none;
    padding: 1.2rem 1.5rem;
    background: linear-gradient(135deg, var(--primary-color), #2980b9) !important;
}

.card-header h5 {
    margin: 0;
    font-weight: 600;
}

.card-header i {
    margin-right: 10px;
}

.card-body {
    padding: 1.5rem;
}

/* Responsive adjustments */
@media (max-width: 991.98px) {
    .sidebar {
        position: static;
        width: 100%;
        margin-bottom: 20px;
    }
    
    .main-content {
        padding-left: 0;
    }
}

/* Animation */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.card {
    animation: fadeIn 0.5s ease-out forwards;
}
CSS);
?>

<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    
 <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>

    <!-- Favicon / Tab Logo -->
    <link rel="icon" type="image/png" href="<?= Yii::getAlias('@web') ?>/images/logo.png">

    <?php $this->head() ?>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<!-- Navbar -->
<?php
NavBar::begin([
    'brandLabel' => '<i class="fas fa-shield-alt"></i> CyberTech Admin',
    'brandUrl' => Url::to(['site/index']),
    'options' => [
        'class' => 'navbar navbar-expand-lg navbar-dark sticky-top',
        'style' => 'z-index: 1030;'
    ],
]);

echo Nav::widget([
    'options' => ['class' => 'navbar-nav ml-auto'],
    'items' => [
        [
            'label' => '<div class="d-flex align-items-center"><i class="fas fa-user-circle fa-lg mr-2"></i> <span>' . (Yii::$app->user->identity ? Html::encode(Yii::$app->user->identity->username) : 'Admin') . '</span></div>',
            'encode' => false,
            'items' => [
                ['label' => '<i class="fas fa-sign-out-alt mr-2"></i> Logout', 'url' => ['/site/logout'], 'linkOptions' => ['data-method' => 'post'], 'encode' => false],
            ],
            'dropDownOptions' => ['class' => 'dropdown-menu dropdown-menu-right animate slideIn'],
        ],
    ],
]);
NavBar::end();
?>

<div class="container-fluid mt-4">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-3 col-md-4 mb-4">
            <div class="list-group sidebar">
                <a href="<?= Url::to(['admin/index']) ?>" class="list-group-item list-group-item-action <?= Yii::$app->controller->action->id === 'index' ? 'active' : '' ?>">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="<?= Url::to(['admin/create']) ?>" class="list-group-item list-group-item-action <?= Yii::$app->controller->action->id === 'create' ? 'active' : '' ?>">
                    <i class="fas fa-user-plus text-success"></i> Create User
                </a>
                <a href="<?= Url::to(['admin/manage']) ?>" class="list-group-item list-group-item-action <?= Yii::$app->controller->action->id === 'manage' ? 'active' : '' ?>">
                    <i class="fas fa-users-cog text-info"></i> Manage Users
                </a>
                <a href="<?= Url::to(['admin/database-management']) ?>" class="list-group-item list-group-item-action <?= Yii::$app->controller->action->id === 'database-management' ? 'active' : '' ?>">
                    <i class="fas fa-database text-warning"></i> Database Management
                </a>
                <a href="#" class="list-group-item list-group-item-action">
                    <i class="fas fa-briefcase text-primary"></i> Crown Jobs
                </a>
                <a href="#" class="list-group-item list-group-item-action">
                    <i class="fas fa-wallet text-danger"></i> Payment Gateway
                </a>
                <a href="#" class="list-group-item list-group-item-action">
                    <i class="fas fa-chart-line text-secondary"></i> Financial Overview
                </a>
                
            </div>
            
            <!-- Quick Stats Card -->
            <div class="card mt-4 border-0 shadow-sm">
                <div class="card-header bg-white border-0">
                    <h6 class="mb-0 font-weight-bold"><i class="fas fa-chart-pie mr-2"></i>Quick Stats</h6>
                </div>
                <div class="card-body">
                    <?php
                    // Get quick stats from all databases
                    $quickStats = $this->context->getQuickStats();
                    ?>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Total Users</span>
                        <span class="badge badge-primary"><?= number_format($quickStats['totalUsers']) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Total Admins</span>
                        <span class="badge badge-success"><?= number_format($quickStats['totalAdmins']) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Active Users</span>
                        <span class="badge badge-info"><?= number_format($quickStats['activeUsers']) ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Databases</span>
                        <span class="badge badge-warning"><?= number_format($quickStats['totalDatabases']) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <div class="col-lg-9 col-md-8 main-content">
            <?= $content ?>
        </div>
    </div>
</div>

<footer class="bg-light py-4 mt-5 border-top">
    <div class="container">
        <div class="row">
            <div class="col-md-6 text-center text-md-left">
                <p class="mb-0 text-muted">&copy; <?= date('Y') ?> CyberTech Admin Panel. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-center text-md-right">
                <p class="mb-0 text-muted">Version 2.1.0</p>
            </div>
        </div>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
