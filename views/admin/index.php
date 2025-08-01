<?php
$this->title = 'Admin Dashboard';
?>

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
                                <h2 class="mb-0">23</h2>
                            </div>
                            <i class="fas fa-clock fa-3x opacity-50"></i>
                        </div>
                        <div class="mt-3">
                            <span class="badge bg-white text-warning">-3% this week</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card bg-danger text-white h-100 border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase">Revenue</h6>
                                <h2 class="mb-0">$45K</h2>
                            </div>
                            <i class="fas fa-dollar-sign fa-3x opacity-50"></i>
                        </div>
                        <div class="mt-3">
                            <span class="badge bg-white text-danger">+18% this month</span>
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