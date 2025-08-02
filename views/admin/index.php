<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Admin Dashboard';
?>

<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-tachometer-alt mr-2"></i>Dashboard Overview</h5>
    </div>
    <div class="card-body">
        <div class="alert alert-info border-0 shadow-sm">
            <i class="fas fa-info-circle mr-2"></i> Welcome back, Admin! 
        </div>
        
        <div class="row mt-4">
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card bg-primary text-white h-100 border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase">Total Users</h6>
                                <h2 class="mb-0"><?= number_format($stats['totalUsers']) ?></h2>
                            </div>
                            <i class="fas fa-users fa-3x opacity-50"></i>
                        </div>
                        <div class="mt-3">
                            <span class="badge bg-white text-primary">
                                <?= $stats['userPercentageChange'] >= 0 ? '+' : '' ?><?= $stats['userPercentageChange'] ?>% this month
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card bg-success text-white h-100 border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase">Total Admins</h6>
                                <h2 class="mb-0"><?= number_format($stats['totalAdmins']) ?></h2>
                            </div>
                            <i class="fas fa-briefcase fa-3x opacity-50"></i>
                        </div>
                        <div class="mt-3">
                            <span class="badge bg-white text-success">
                                <?= $stats['adminPercentageChange'] >= 0 ? '+' : '' ?><?= $stats['adminPercentageChange'] ?>% this month
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card bg-warning text-white h-100 border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase">New Users (This Month)</h6>
                                <h2 class="mb-0"><?= number_format($stats['currentMonthUsers']) ?></h2>
                            </div>
                            <i class="fas fa-user-plus fa-3x opacity-50"></i>
                        </div>
                        <div class="mt-3">
                            <span class="badge bg-white text-warning">Current Month</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card bg-info text-white h-100 border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase">New Admins (This Month)</h6>
                                <h2 class="mb-0"><?= number_format($stats['currentMonthAdmins']) ?></h2>
                            </div>
                            <i class="fas fa-user-shield fa-3x opacity-50"></i>
                        </div>
                        <div class="mt-3">
                            <span class="badge bg-white text-info">Current Month</span>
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
        <?php if (!empty($recentActivities)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>ID</th>
                            <th>Action</th>
                            <th>User</th>
                            <th>Role</th>
                            <th>Database</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentActivities as $activity): ?>
                            <tr>
                                <td>#<?= $activity['id'] ?></td>
                                <td><?= Html::encode($activity['action']) ?></td>
                                <td>
                                    <strong><?= Html::encode($activity['user']) ?></strong>
                                    <br><small class="text-muted"><?= Html::encode($activity['email']) ?></small>
                                </td>
                                <td>
                                    <span class="badge badge-<?= $activity['role'] === 'admin' ? 'primary' : ($activity['role'] === 'staff' ? 'info' : 'secondary') ?>">
                                        <?= ucfirst($activity['role']) ?>
                                    </span>
                                </td>
                                <td>
                                    <code><?= Html::encode($activity['database']) ?></code>
                                </td>
                                <td><?= Yii::$app->formatter->asRelativeTime($activity['time']) ?></td>
                                <td>
                                    <span class="badge badge-<?= $activity['status'] === 'Completed' ? 'success' : 'warning' ?>">
                                        <?= $activity['status'] ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?= Url::to(['admin/edit-user', 'id' => $activity['id'], 'db' => $activity['database']]) ?>" 
                                       class="btn btn-sm btn-outline-primary" title="View User">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-4">
                <i class="fas fa-info-circle fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No Recent Activities</h5>
                <p class="text-muted">No user activities found in the last 3 hours.</p>
            </div>
        <?php endif; ?>
        
        <div class="text-center mt-3">
            <a href="<?= Url::to(['admin/manage']) ?>" class="btn btn-primary">
                <i class="fas fa-list mr-2"></i>View All Activities
            </a>
        </div>
    </div>
</div>