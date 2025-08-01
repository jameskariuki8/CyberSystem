<?php


use yii\helpers\Html;
use yii\grid\GridView;
use app\models\Users;

$this->title = 'Manage All Users';
?>

<h1><?= Html::encode($this->title) ?></h1>

<p><?= Html::a('Create New Admin', ['create'], ['class' => 'btn btn-success']) ?></p>

<?php if (isset($dataProvider) && $dataProvider): ?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'tableOptions' => ['class' => 'table table-hover'],
        'headerRowOptions' => ['class' => 'thead-light'],
        'columns' => [
            [
                'attribute' => 'id',
                'headerOptions' => ['style' => 'width: 60px;'],
                'contentOptions' => ['class' => 'text-center'],
            ],
            [
                'attribute' => 'username',
                'format' => 'raw',
                'value' => function ($model) {
                    return '<strong>' . Html::encode($model['username']) . '</strong>';
                },
            ],
            [
                'attribute' => 'email',
                'format' => 'email',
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
                'headerOptions' => ['style' => 'width: 100px;'],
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
                'headerOptions' => ['style' => 'width: 100px;'],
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
                'headerOptions' => ['style' => 'width: 120px;'],
                'contentOptions' => ['class' => 'text-center'],
            ],
            [
                'attribute' => 'created_at',
                'format' => 'datetime',
                'headerOptions' => ['style' => 'width: 150px;'],
            ],
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{edit} {toggle-status} {delete}',
                'headerOptions' => ['style' => 'width: 200px;'],
                'contentOptions' => ['class' => 'text-center'],
                'buttons' => [
                    'edit' => function ($url, $model) {
                        return Html::a(
                            '<i class="fas fa-edit"></i> Edit',
                            ['edit-user', 'id' => $model['id'], 'db' => $model['database_name']],
                            [
                                'class' => 'btn btn-info btn-sm mr-1',
                                'title' => 'Edit User',
                            ]
                        );
                    },
                    'toggle-status' => function ($url, $model) {
                        $isActive = $model['status'] === 'active';
                        $label = $isActive ? 'Disable' : 'Enable';
                        $btnClass = $isActive ? 'btn-danger' : 'btn-success';
                        $icon = $isActive ? 'fa-ban' : 'fa-check';

                        return Html::a(
                            '<i class="fas ' . $icon . '"></i> ' . $label,
                            ['toggle-user-status', 'id' => $model['id'], 'db' => $model['database_name']],
                            [
                                'class' => "btn btn-sm $btnClass mr-1",
                                'data-method' => 'post',
                                'data-confirm' => "Are you sure you want to $label user '" . Html::encode($model['username']) . "'?",
                                'title' => $label . ' User',
                            ]
                        );
                    },
                    'delete' => function ($url, $model) {
                        return Html::a(
                            '<i class="fas fa-trash"></i> Delete',
                            ['delete-user', 'id' => $model['id'], 'db' => $model['database_name']],
                            [
                                'class' => 'btn btn-danger btn-sm',
                                'data-method' => 'post',
                                'data-confirm' => "Are you sure you want to delete user '" . Html::encode($model['username']) . "'?",
                                'title' => 'Delete User',
                            ]
                        );
                    },
                ],
            ],
        ],
        'pager' => [
            'options' => ['class' => 'pagination justify-content-center'],
            'linkContainerOptions' => ['class' => 'page-item'],
            'linkOptions' => ['class' => 'page-link'],
            'disabledListItemSubTagOptions' => ['tag' => 'a', 'class' => 'page-link'],
        ],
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
            <div class="col-md-3 text-center">
                <div class="border-right">
                    <h4 class="text-primary mb-1"><?= isset($dataProvider) ? $dataProvider->getTotalCount() : 0 ?></h4>
                    <small class="text-muted">Total Users</small>
                </div>
            </div>
            <div class="col-md-3 text-center">
                <div class="border-right">
                    <h4 class="text-success mb-1">
                        <?= isset($dataProvider) ? count(array_filter($dataProvider->allModels, function($user) { return $user['status'] === 'active'; })) : 0 ?>
                    </h4>
                    <small class="text-muted">Active Users</small>
                </div>
            </div>
            <div class="col-md-3 text-center">
                <div class="border-right">
                    <h4 class="text-info mb-1">
                        <?= isset($dataProvider) ? count(array_filter($dataProvider->allModels, function($user) { return $user['role'] === 'admin'; })) : 0 ?>
                    </h4>
                    <small class="text-muted">Admin Users</small>
                </div>
            </div>
            <div class="col-md-3 text-center">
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