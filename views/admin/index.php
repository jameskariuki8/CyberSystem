<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap4\Nav;
use yii\bootstrap4\NavBar;
 $this->context->layout = 'admin'; 

$this->title = 'Admin Dashboard';
$this->registerCssFile("https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css");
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

.navbar {
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    padding: 0.8rem 1rem;
    background: linear-gradient(135deg, var(--secondary-color), var(--dark-color)) !important;
}

.navbar-brand {
    font-weight: 600;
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

/* Hover effects */
.nav-link {
    transition: all 0.3s ease;
}

.nav-link:hover {
    transform: translateY(-2px);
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
CSS);
?>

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
            'label' => '<div class="d-flex align-items-center"><i class="fas fa-user-circle fa-lg mr-2"></i> <span>Admin User</span></div>',
            'encode' => false,
            'items' => [
                ['label' => '<i class="fas fa-user mr-2"></i> Profile', 'url' => ['#'], 'encode' => false],
                ['label' => '<i class="fas fa-cog mr-2"></i> Settings', 'url' => ['#'], 'encode' => false],
                '<div class="dropdown-divider"></div>',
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
                <a href="#" class="list-group-item list-group-item-action active">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="#" class="list-group-item list-group-item-action">
                    <i class="fas fa-user-plus text-success"></i> Create User
                </a>
                <a href="#" class="list-group-item list-group-item-action">
                    <i class="fas fa-users-cog text-info"></i> Manage Users
                </a>
                <a href="#" class="list-group-item list-group-item-action">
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
                <a href="#" class="list-group-item list-group-item-action">
                    <i class="fas fa-cogs text-dark"></i> System Settings
                </a>
                <a href="#" class="list-group-item list-group-item-action">
                    <i class="fas fa-bell text-purple"></i> Notifications
                </a>
            </div>
            
            <!-- Quick Stats Card -->
            <div class="card mt-4 border-0 shadow-sm">
                <div class="card-header bg-white border-0">
                    <h6 class="mb-0 font-weight-bold"><i class="fas fa-chart-pie mr-2"></i>Quick Stats</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <span>Users</span>
                        <span class="badge badge-primary">1,234</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Active Jobs</span>
                        <span class="badge badge-success">56</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Pending</span>
                        <span class="badge badge-warning">12</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <div class="col-lg-9 col-md-8 main-content">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-tachometer-alt mr-2"></i>Dashboard Overview</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info border-0 shadow-sm">
                        <i class="fas fa-info-circle mr-2"></i> Welcome back, Admin! You have <strong>5 new notifications</strong> and <strong>3 pending tasks</strong> to review.
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-md-6 col-lg-3 mb-4">
                            <div class="card bg-primary text-white h-100 border-0">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-uppercase">Total Users</h6>
                                            <h2 class="mb-0">1,234</h2>
                                        </div>
                                        <i class="fas fa-users fa-3x opacity-50"></i>
                                    </div>
                                    <div class="mt-3">
                                        <span class="badge bg-white text-primary">+12% this month</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 col-lg-3 mb-4">
                            <div class="card bg-success text-white h-100 border-0">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-uppercase">Active Jobs</h6>
                                            <h2 class="mb-0">56</h2>
                                        </div>
                                        <i class="fas fa-briefcase fa-3x opacity-50"></i>
                                    </div>
                                    <div class="mt-3">
                                        <span class="badge bg-white text-success">+5% this week</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 col-lg-3 mb-4">
                            <div class="card bg-warning text-white h-100 border-0">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-uppercase">Pending Tasks</h6>
                                            <h2 class="mb-0">12</h2>
                                        </div>
                                        <i class="fas fa-tasks fa-3x opacity-50"></i>
                                    </div>
                                    <div class="mt-3">
                                        <span class="badge bg-white text-warning">3 new today</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 col-lg-3 mb-4">
                            <div class="card bg-danger text-white h-100 border-0">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-uppercase">Issues</h6>
                                            <h2 class="mb-0">4</h2>
                                        </div>
                                        <i class="fas fa-exclamation-triangle fa-3x opacity-50"></i>
                                    </div>
                                    <div class="mt-3">
                                        <span class="badge bg-white text-danger">1 critical</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-2">
                        <div class="col-md-8 mb-4">
                            <div class="card h-100">
                                <div class="card-header bg-white">
                                    <h6 class="mb-0"><i class="fas fa-chart-line mr-2"></i>Activity Overview</h6>
                                </div>
                                <div class="card-body">
                                    <div class="text-center py-4">
                                        <img src="https://via.placeholder.com/400x200?text=Activity+Chart" alt="Activity Chart" class="img-fluid rounded">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-header bg-white">
                                    <h6 class="mb-0"><i class="fas fa-bell mr-2"></i>Recent Notifications</h6>
                                </div>
                                <div class="card-body p-0">
                                    <div class="list-group list-group-flush">
                                        <a href="#" class="list-group-item list-group-item-action border-0">
                                            <div class="d-flex align-items-center">
                                                <div class="mr-3 text-success">
                                                    <i class="fas fa-user-plus"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted">10 min ago</small>
                                                    <p class="mb-0">New user registered</p>
                                                </div>
                                            </div>
                                        </a>
                                        <a href="#" class="list-group-item list-group-item-action border-0">
                                            <div class="d-flex align-items-center">
                                                <div class="mr-3 text-warning">
                                                    <i class="fas fa-tasks"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted">1 hour ago</small>
                                                    <p class="mb-0">New job submission</p>
                                                </div>
                                            </div>
                                        </a>
                                        <a href="#" class="list-group-item list-group-item-action border-0">
                                            <div class="d-flex align-items-center">
                                                <div class="mr-3 text-danger">
                                                    <i class="fas fa-exclamation-circle"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted">2 hours ago</small>
                                                    <p class="mb-0">System warning detected</p>
                                                </div>
                                            </div>
                                        </a>
                                        <a href="#" class="list-group-item list-group-item-action border-0">
                                            <div class="d-flex align-items-center">
                                                <div class="mr-3 text-info">
                                                    <i class="fas fa-database"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted">5 hours ago</small>
                                                    <p class="mb-0">Backup completed</p>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Activity Section -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-history mr-2"></i>Recent Activity</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Action</th>
                                    <th>User</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#1234</td>
                                    <td>User Creation</td>
                                    <td>john.doe</td>
                                    <td>2 minutes ago</td>
                                    <td><span class="badge badge-success">Completed</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#1233</td>
                                    <td>Job Assignment</td>
                                    <td>jane.smith</td>
                                    <td>15 minutes ago</td>
                                    <td><span class="badge badge-warning">Pending</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#1232</td>
                                    <td>Database Update</td>
                                    <td>system</td>
                                    <td>1 hour ago</td>
                                    <td><span class="badge badge-success">Completed</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#1231</td>
                                    <td>Payment Processed</td>
                                    <td>mike.jones</td>
                                    <td>3 hours ago</td>
                                    <td><span class="badge badge-success">Completed</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center mt-3">
                        <button class="btn btn-primary">View All Activities</button>
                    </div>
                </div>
            </div>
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