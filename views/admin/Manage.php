<?php


use yii\helpers\Html;
use yii\grid\GridView;
use app\models\Users;

$this->title = 'Manage All Users';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0"><?= Html::encode($this->title) ?></h1>
    <?= Html::a('Create New Admin', ['create'], ['class' => 'btn btn-success']) ?>
</div>

<?php if (isset($dataProvider) && $dataProvider): ?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'tableOptions' => ['class' => 'table table-hover table-responsive'],
        'headerRowOptions' => ['class' => 'thead-light'],
        'columns' => [
            [
                'attribute' => 'id',
                'headerOptions' => ['style' => 'width: 80px; min-width: 80px;'],
                'contentOptions' => ['class' => 'text-center'],
            ],
            [
                'attribute' => 'username',
                'format' => 'raw',
                'value' => function ($model) {
                    return '<strong>' . Html::encode($model['username']) . '</strong>';
                },
                'headerOptions' => ['style' => 'min-width: 150px;'],
            ],
            [
                'attribute' => 'email',
                'format' => 'email',
                'headerOptions' => ['style' => 'min-width: 200px;'],
            ],
            [
                'attribute' => 'role',
                'format' => 'raw',
                'value' => function ($model) {
                    $roleColors = [
                        'admin' => 'badge-primary',
                        'superadmin' => 'badge-danger',
                        'staff' => 'badge-info',
                        'user' => 'badge-secondary'
                    ];
                    $color = isset($roleColors[$model['role']]) ? $roleColors[$model['role']] : 'badge-secondary';
                    return '<span class="badge ' . $color . '">' . ucfirst(Html::encode($model['role'])) . '</span>';
                },
                'headerOptions' => ['style' => 'width: 120px; min-width: 120px;'],
                'contentOptions' => ['class' => 'text-center'],
            ],
            [
                'attribute' => 'status',
                'format' => 'raw',
                'value' => function ($model) {
                    $isActive = $model['status'] === 'active';
                    $badgeClass = $isActive ? 'badge-success' : 'badge-danger';
                    $statusText = $isActive ? 'Active' : 'Inactive';
                    
                    return '<span class="badge ' . $badgeClass . '">' . $statusText . '</span>';
                },
                'headerOptions' => ['style' => 'width: 120px; min-width: 120px;'],
                'contentOptions' => ['class' => 'text-center'],
            ],
            [
                'attribute' => 'database_name',
                'label' => 'Database',
                'format' => 'raw',
                'value' => function ($model) {
                    $dbName = $model['database_name'];
                    // Extract database name from DSN if it's a full connection string
                    if (strpos($dbName, 'dbname=') !== false) {
                        preg_match('/dbname=([^;]+)/', $dbName, $matches);
                        $dbName = $matches[1] ?? 'Main DB';
                    }
                    return '<code>' . Html::encode($dbName) . '</code>';
                },
                'headerOptions' => ['style' => 'width: 150px; min-width: 150px;'],
                'contentOptions' => ['class' => 'text-center'],
            ],

            [
                'class' => 'yii\grid\ActionColumn',
                'header' => 'Actions',
                'template' => '{actions}',
                'headerOptions' => ['style' => 'width: 180px; min-width: 180px;'],
                'contentOptions' => ['class' => 'text-center'],
                'buttons' => [
                    'actions' => function ($url, $model) {
                        $isActive = $model['status'] === 'active';
                        $toggleLabel = $isActive ? 'Disable' : 'Enable';
                        $toggleClass = $isActive ? 'btn-danger' : 'btn-success';
                        $toggleIcon = $isActive ? 'fa-ban' : 'fa-check';
                        
                        return '
                        <div class="btn-group-vertical btn-group-sm" role="group">
                            ' . Html::a(
                                '<i class="fas fa-edit"></i> Edit',
                                ['edit-user', 'id' => $model['id'], 'db' => $model['database_name']],
                                [
                                    'class' => 'btn btn-info btn-sm mb-1',
                                    'title' => 'Edit User',
                                    'style' => 'width: 100%; font-size: 12px; padding: 6px 10px;'
                                ]
                            ) . '
                            ' . Html::a(
                                '<i class="fas ' . $toggleIcon . '"></i> ' . $toggleLabel,
                                ['toggle-user-status', 'id' => $model['id'], 'db' => $model['database_name']],
                                [
                                    'class' => "btn btn-sm $toggleClass mb-1",
                                    'data-method' => 'post',
                                    'data-confirm' => "Are you sure you want to $toggleLabel user '" . Html::encode($model['username']) . "'?",
                                    'title' => $toggleLabel . ' User',
                                    'style' => 'width: 100%; font-size: 12px; padding: 6px 10px;'
                                ]
                            ) . '
                            ' . Html::a(
                                '<i class="fas fa-trash"></i> Delete',
                                ['delete-user', 'id' => $model['id'], 'db' => $model['database_name']],
                                [
                                    'class' => 'btn btn-danger btn-sm',
                                    'data-method' => 'post',
                                    'data-confirm' => "Are you sure you want to delete user '" . Html::encode($model['username']) . "'?",
                                    'title' => 'Delete User',
                                    'style' => 'width: 100%; font-size: 12px; padding: 6px 10px;'
                                ]
                            ) . '
                        </div>';
                    },
                ],
            ],
        ],
        'pager' => [
            'options' => ['class' => 'pagination justify-content-center'],
            'linkContainerOptions' => ['class' => 'page-item'],
            'linkOptions' => ['class' => 'page-link'],
            'disabledListItemSubTagOptions' => ['tag' => 'a', 'class' => 'page-link'],
            'maxButtonCount' => 5,
        ],
        'layout' => "{summary}\n{items}\n{pager}",
        'summary' => 'Showing <b>{begin}-{end}</b> of <b>{totalCount}</b> users.',
    ]) ?>
<?php else: ?>
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle mr-2"></i> No users found in any database.
    </div>
<?php endif; ?>

<!-- Summary Card -->
<div class="card mt-4">
    <div class="card-header">
        <h6 class="mb-0"><i class="fas fa-chart-bar mr-2"></i>User Summary</h6>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3 col-6 text-center mb-3">
                <div class="border-right">
                    <h4 class="text-primary mb-1"><?= isset($dataProvider) ? $dataProvider->getTotalCount() : 0 ?></h4>
                    <small class="text-muted">Total Users</small>
                </div>
            </div>
            <div class="col-md-3 col-6 text-center mb-3">
                <div class="border-right">
                    <h4 class="text-success mb-1">
                        <?= isset($dataProvider) ? count(array_filter($dataProvider->allModels, function($user) { return $user['status'] === 'active'; })) : 0 ?>
                    </h4>
                    <small class="text-muted">Active Users</small>
                </div>
            </div>
            <div class="col-md-3 col-6 text-center mb-3">
                <div class="border-right">
                    <h4 class="text-info mb-1">
                        <?= isset($dataProvider) ? count(array_filter($dataProvider->allModels, function($user) { return $user['role'] === 'admin'; })) : 0 ?>
                    </h4>
                    <small class="text-muted">Admin Users</small>
                </div>
            </div>
            <div class="col-md-3 col-6 text-center mb-3">
                <div>
                    <h4 class="text-warning mb-1">
                        <?= isset($dataProvider) ? count(array_unique(array_column($dataProvider->allModels, 'database_name'))) : 0 ?>
                    </h4>
                    <small class="text-muted">Databases</small>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Responsive table styles */
@media (max-width: 1200px) {
    .table-responsive {
        font-size: 13px;
    }
    
    .btn-group-vertical .btn {
        font-size: 11px !important;
        padding: 3px 6px !important;
    }
    
    .badge {
        font-size: 11px;
    }
}

@media (max-width: 992px) {
    .table-responsive {
        font-size: 12px;
    }
    
    .btn-group-vertical .btn {
        font-size: 10px !important;
        padding: 2px 4px !important;
    }
    
    .badge {
        font-size: 10px;
    }
    
    .table td, .table th {
        padding: 0.4rem 0.2rem;
    }
}

@media (max-width: 768px) {
    .table-responsive {
        font-size: 11px;
    }
    
    .btn-group-vertical .btn {
        font-size: 9px !important;
        padding: 2px 3px !important;
        margin-bottom: 1px !important;
    }
    
    .badge {
        font-size: 9px;
    }
    
    .table td, .table th {
        padding: 0.3rem 0.15rem;
    }
    
    /* Keep buttons horizontal on mobile */
    .btn-group-vertical {
        flex-direction: row;
        flex-wrap: nowrap;
        gap: 1px;
    }
    
    .btn-group-vertical .btn {
        flex: 1;
        min-width: 50px;
    }
}

@media (max-width: 576px) {
    .table-responsive {
        font-size: 10px;
    }
    
    .btn-group-vertical .btn {
        font-size: 8px !important;
        padding: 1px 2px !important;
    }
    
    .badge {
        font-size: 8px;
    }
    
    .table td, .table th {
        padding: 0.2rem 0.1rem;
    }
    
    /* Make table scrollable horizontally on very small screens */
    .table-responsive {
        overflow-x: auto;
    }
    
    .table {
        min-width: 600px;
    }
}

/* Action buttons styling */
.btn-group-vertical {
    display: flex;
    flex-direction: row;
    gap: 2px;
    flex-wrap: nowrap;
}

.btn-group-vertical .btn {
    border-radius: 4px !important;
    margin-bottom: 0;
    white-space: nowrap;
    flex: 1;
    min-width: 80px;
}

/* Improve table responsiveness */
.table-responsive {
    border: 0;
}

.table {
    margin-bottom: 0;
}

/* Ensure proper spacing for mobile */
@media (max-width: 768px) {
    .card-body {
        padding: 0.75rem;
    }
    
    .card-header {
        padding: 0.75rem;
    }
    
    h1 {
        font-size: 1.5rem;
    }
    
    .btn-success {
        font-size: 0.875rem;
        padding: 0.375rem 0.75rem;
    }
}
</style> 