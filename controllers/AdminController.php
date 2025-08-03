<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\data\ActiveDataProvider;
use app\models\Users;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;

class AdminController extends Controller
{
    public $layout = 'admin';
    
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'create', 'manage', 'edit-user', 'toggle-user-status', 'delete-user', 'database-management', 'get-database-tables', 'get-table-columns', 'insert-data', 'update-data', 'delete-data', 'view-data', 'test-database-connection'], // actions to protect
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function () {
                            return Yii::$app->user->identity->role === Users::ROLE_SUPERADMIN;
                        },
                    ],
                ],
            ],
        ];
    }

   

    public function actionIndex()
    {
        // Get statistics from all databases
        $stats = $this->getSystemStatistics();
        
        // Get recent activities
        $recentActivities = $this->getRecentActivities();
        
        return $this->render('index', [
            'stats' => $stats,
            'recentActivities' => $recentActivities
        ]);
    }

    private function getSystemStatistics()
    {
        $totalUsers = 0;
        $totalAdmins = 0;
        $currentMonthUsers = 0;
        $currentMonthAdmins = 0;
        $lastMonthUsers = 0;
        $lastMonthAdmins = 0;
        
        try {
            // Get all databases
            $dbList = Yii::$app->db->createCommand("SHOW DATABASES LIKE 'db_%'")->queryColumn();
            $dbList[] = 'cms'; // Include main database
            
            foreach ($dbList as $dbName) {
                try {
                    $db = new \yii\db\Connection([
                        'dsn' => "mysql:host=localhost;dbname=$dbName",
                        'username' => Yii::$app->db->username,
                        'password' => Yii::$app->db->password,
                        'charset' => 'utf8mb4',
                    ]);
                    $db->open();
                    
                    // Get total users in this database
                    $users = $db->createCommand("SELECT COUNT(*) as count FROM users")->queryScalar();
                    $totalUsers += $users;
                    
                    // Get total admins in this database
                    $admins = $db->createCommand("SELECT COUNT(*) as count FROM users WHERE role = 'admin'")->queryScalar();
                    $totalAdmins += $admins;
                    
                    // Get current month users
                    $currentMonth = date('Y-m');
                    $currentMonthCount = $db->createCommand("
                        SELECT COUNT(*) as count FROM users 
                        WHERE DATE_FORMAT(created_at, '%Y-%m') = :month
                    ", [':month' => $currentMonth])->queryScalar();
                    $currentMonthUsers += $currentMonthCount;
                    
                    // Get current month admins
                    $currentMonthAdminsCount = $db->createCommand("
                        SELECT COUNT(*) as count FROM users 
                        WHERE role = 'admin' AND DATE_FORMAT(created_at, '%Y-%m') = :month
                    ", [':month' => $currentMonth])->queryScalar();
                    $currentMonthAdmins += $currentMonthAdminsCount;
                    
                    // Get last month users
                    $lastMonth = date('Y-m', strtotime('-1 month'));
                    $lastMonthCount = $db->createCommand("
                        SELECT COUNT(*) as count FROM users 
                        WHERE DATE_FORMAT(created_at, '%Y-%m') = :month
                    ", [':month' => $lastMonth])->queryScalar();
                    $lastMonthUsers += $lastMonthCount;
                    
                    // Get last month admins
                    $lastMonthAdminsCount = $db->createCommand("
                        SELECT COUNT(*) as count FROM users 
                        WHERE role = 'admin' AND DATE_FORMAT(created_at, '%Y-%m') = :month
                    ", [':month' => $lastMonth])->queryScalar();
                    $lastMonthAdmins += $lastMonthAdminsCount;
                    
                    $db->close();
                } catch (\Exception $e) {
                    continue;
                }
            }
        } catch (\Exception $e) {
            Yii::error('Error fetching system statistics: ' . $e->getMessage());
        }
        
        // Calculate percentage changes
        $userPercentageChange = $lastMonthUsers > 0 ? round((($currentMonthUsers - $lastMonthUsers) / $lastMonthUsers) * 100, 1) : 0;
        $adminPercentageChange = $lastMonthAdmins > 0 ? round((($currentMonthAdmins - $lastMonthAdmins) / $lastMonthAdmins) * 100, 1) : 0;
        
        return [
            'totalUsers' => $totalUsers,
            'totalAdmins' => $totalAdmins,
            'userPercentageChange' => $userPercentageChange,
            'adminPercentageChange' => $adminPercentageChange,
            'currentMonthUsers' => $currentMonthUsers,
            'currentMonthAdmins' => $currentMonthAdmins,
        ];
    }

    private function getRecentActivities()
    {
        $activities = [];
        
        try {
            // Get all databases
            $dbList = Yii::$app->db->createCommand("SHOW DATABASES LIKE 'db_%'")->queryColumn();
            $dbList[] = 'cms'; // Include main database
            
            foreach ($dbList as $dbName) {
                try {
                    $db = new \yii\db\Connection([
                        'dsn' => "mysql:host=localhost;dbname=$dbName",
                        'username' => Yii::$app->db->username,
                        'password' => Yii::$app->db->password,
                        'charset' => 'utf8mb4',
                    ]);
                    $db->open();
                    
                    // Get recent user activities (created in last 3 hours)
                    $recentUsers = $db->createCommand("
                        SELECT id, username, email, role, created_at, status 
                        FROM users 
                        WHERE created_at >= DATE_SUB(NOW(), INTERVAL 3 HOUR)
                        ORDER BY created_at DESC
                        LIMIT 10
                    ")->queryAll();
                    
                    foreach ($recentUsers as $user) {
                        $activities[] = [
                            'id' => $user['id'],
                            'action' => 'User Created',
                            'user' => $user['username'],
                            'time' => $user['created_at'],
                            'status' => $user['status'] === 'active' ? 'Completed' : 'Pending',
                            'database' => $dbName,
                            'role' => $user['role'],
                            'email' => $user['email']
                        ];
                    }
                    
                    $db->close();
                } catch (\Exception $e) {
                    continue;
                }
            }
            
            // Sort by time (most recent first)
            usort($activities, function($a, $b) {
                return strtotime($b['time']) - strtotime($a['time']);
            });
            
            // Return only the 4 most recent activities
            return array_slice($activities, 0, 4);
            
        } catch (\Exception $e) {
            Yii::error('Error fetching recent activities: ' . $e->getMessage());
            return [];
        }
    }

    public function actionCreate()
{
    $model = new Users();
    $model->role = Users::ROLE_ADMIN;

    if ($model->load(Yii::$app->request->post()) && $model->save()) {
        $dbName = 'db_' . strtolower($model->username); // e.g., db_john

        try {
            // 1. Create the new database
            Yii::$app->db->createCommand("CREATE DATABASE IF NOT EXISTS `$dbName`")->execute();

            // 2. Load schema.sql
            $schemaFile = Yii::getAlias('@app/sql/schema.sql');
            if (!file_exists($schemaFile)) {
                Yii::$app->session->setFlash('error', 'Schema file not found.');
                return $this->redirect(['index']);
            }

            $sql = file_get_contents($schemaFile);

            // 3. Connect to the new DB and import schema
            $newDb = new \yii\db\Connection([
                'dsn' => "mysql:host=localhost;dbname=$dbName",
                'username' => Yii::$app->db->username,
                'password' => Yii::$app->db->password,
                'charset' => 'utf8mb4',
            ]);
            $newDb->open();
            $newDb->createCommand($sql)->execute();

            $newDb->createCommand()->insert('users', [
                'username' => $model->username,
                'password' => $model->password,
                'email' => $model->email,
                'created_at' => date('Y-m-d H:i:s'),
                'role' => 'admin',
                'auth_key' => Yii::$app->security->generateRandomString(),
                'status' => 'active',
            ])->execute();

            Yii::$app->session->setFlash('success', "Admin created and database `$dbName` initialized.");

        } catch (\Throwable $e) {
            Yii::error($e->getMessage());
            Yii::$app->session->setFlash('error', 'Admin created, but database setup failed: ' . $e->getMessage());
        }

        return $this->redirect(['index']);
    }

    return $this->render('create', ['model' => $model]);
}

    public function actionManage()
    {
        // Get all databases that start with 'db_'
        $databases = [];
        $allUsers = [];
        
        try {
            $dbList = Yii::$app->db->createCommand("SHOW DATABASES LIKE 'db_%'")->queryColumn();
            
            foreach ($dbList as $dbName) {
                try {
                    // Connect to each database
                    $db = new \yii\db\Connection([
                        'dsn' => "mysql:host=localhost;dbname=$dbName",
                        'username' => Yii::$app->db->username,
                        'password' => Yii::$app->db->password,
                        'charset' => 'utf8mb4',
                    ]);
                    $db->open();
                    
                    // Get users from this database
                    $users = $db->createCommand("SELECT id, username, email, role, status FROM users")->queryAll();
                    
                    foreach ($users as $user) {
                        $user['database_name'] = $dbName;
                        $allUsers[] = $user;
                    }
                    
                    $db->close();
                } catch (\Exception $e) {
                    // Skip databases that can't be accessed
                    continue;
                }
            }
            
            // Also get users from the main database
            $mainUsers = Users::find()->asArray()->all();
            foreach ($mainUsers as $user) {
                $user['database_name'] = Yii::$app->db->dsn;
                $allUsers[] = $user;
            }
            
        } catch (\Exception $e) {
            Yii::error('Error fetching databases: ' . $e->getMessage());
        }
        
        // Create a custom data provider for the combined data
        $dataProvider = new \yii\data\ArrayDataProvider([
            'allModels' => $allUsers,
            'pagination' => ['pageSize' => 10],
            'sort' => [
                'attributes' => ['id', 'username', 'email', 'role', 'status', 'database_name'],
            ],
        ]);

        return $this->render('manage', ['dataProvider' => $dataProvider]);
    }

    public function actionEditUser($id, $db)
    {
        // Connect to the specific database
        $dbConnection = $this->getDatabaseConnection($db);
        
        // Find user in the specific database
        $user = $dbConnection->createCommand("SELECT * FROM users WHERE id = :id", [':id' => $id])->queryOne();
        
        if (!$user) {
            throw new NotFoundHttpException('User not found.');
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();
            
            // Update user data
            $dbConnection->createCommand()->update('users', [
                'username' => $post['username'],
                'email' => $post['email'],
                'role' => $post['role'],
            ], ['id' => $id])->execute();
            
            Yii::$app->session->setFlash('success', 'User updated successfully.');
            return $this->redirect(['manage']);
        }

        return $this->render('edit-user', [
            'user' => $user,
            'database' => $db
        ]);
    }

    public function actionToggleUserStatus($id, $db)
    {
        // Connect to the specific database
        $dbConnection = $this->getDatabaseConnection($db);
        
        // Get current user status
        $user = $dbConnection->createCommand("SELECT status FROM users WHERE id = :id", [':id' => $id])->queryOne();
        
        if (!$user) {
            throw new NotFoundHttpException('User not found.');
        }

        // Toggle status
        $newStatus = $user['status'] === Users::STATUS_ACTIVE ? Users::STATUS_INACTIVE : Users::STATUS_ACTIVE;
        
        $dbConnection->createCommand()->update('users', [
            'status' => $newStatus
        ], ['id' => $id])->execute();
        
        $statusText = $newStatus === Users::STATUS_ACTIVE ? 'enabled' : 'disabled';
        Yii::$app->session->setFlash('success', "User has been $statusText successfully.");
        
        return $this->redirect(['manage']);
    }

    public function actionDeleteUser($id, $db)
    {
        // Connect to the specific database
        $dbConnection = $this->getDatabaseConnection($db);
        
        // Get user info before deletion
        $user = $dbConnection->createCommand("SELECT username FROM users WHERE id = :id", [':id' => $id])->queryOne();
        
        if (!$user) {
            throw new NotFoundHttpException('User not found.');
        }

        // Delete user
        $dbConnection->createCommand()->delete('users', ['id' => $id])->execute();
        
        Yii::$app->session->setFlash('success', "User '{$user['username']}' has been deleted successfully.");
        
        return $this->redirect(['manage']);
    }

    public function getQuickStats()
    {
        $totalUsers = 0;
        $totalAdmins = 0;
        $activeUsers = 0;
        $totalDatabases = 0;
        
        try {
            // Get all databases
            $dbList = Yii::$app->db->createCommand("SHOW DATABASES LIKE 'db_%'")->queryColumn();
            $dbList[] = 'cms'; // Include main database
            $totalDatabases = count($dbList);
            
            foreach ($dbList as $dbName) {
                try {
                    $db = new \yii\db\Connection([
                        'dsn' => "mysql:host=localhost;dbname=$dbName",
                        'username' => Yii::$app->db->username,
                        'password' => Yii::$app->db->password,
                        'charset' => 'utf8mb4',
                    ]);
                    $db->open();
                    
                    // Get total users in this database
                    $users = $db->createCommand("SELECT COUNT(*) as count FROM users")->queryScalar();
                    $totalUsers += $users;
                    
                    // Get total admins in this database
                    $admins = $db->createCommand("SELECT COUNT(*) as count FROM users WHERE role = 'admin'")->queryScalar();
                    $totalAdmins += $admins;
                    
                    // Get active users in this database
                    $active = $db->createCommand("SELECT COUNT(*) as count FROM users WHERE status = 'active'")->queryScalar();
                    $activeUsers += $active;
                    
                    $db->close();
                } catch (\Exception $e) {
                    continue;
                }
            }
        } catch (\Exception $e) {
            Yii::error('Error fetching quick stats: ' . $e->getMessage());
        }
        
        return [
            'totalUsers' => $totalUsers,
            'totalAdmins' => $totalAdmins,
            'activeUsers' => $activeUsers,
            'totalDatabases' => $totalDatabases,
        ];
    }

    private function getDatabaseConnection($dbName)
    {
        // Extract database name from DSN if it's a full connection string
        if (strpos($dbName, 'dbname=') !== false) {
            preg_match('/dbname=([^;]+)/', $dbName, $matches);
            $dbName = $matches[1] ?? 'cms';
        }

        Yii::info("Creating database connection for: $dbName");
        
        return new \yii\db\Connection([
            'dsn' => "mysql:host=localhost;dbname=$dbName",
            'username' => Yii::$app->db->username,
            'password' => Yii::$app->db->password,
            'charset' => 'utf8mb4',
        ]);
    }

    public function actionDatabaseManagement()
    {
        // Get all available databases
        $databases = [];
        try {
            $dbList = Yii::$app->db->createCommand("SHOW DATABASES LIKE 'db_%'")->queryColumn();
            $dbList[] = 'cms'; // Include main database
            
            Yii::info("Found databases: " . implode(', ', $dbList));
            
            foreach ($dbList as $dbName) {
                $databases[] = $dbName;
            }
        } catch (\Exception $e) {
            Yii::error('Error fetching databases: ' . $e->getMessage());
        }

        Yii::info("Rendering database management with " . count($databases) . " databases");
        return $this->render('database-management', [
            'databases' => $databases
        ]);
    }

    public function actionGetDatabaseTables()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $database = Yii::$app->request->get('database');
        
        if (!$database) {
            return ['error' => 'Database name is required'];
        }

        try {
            Yii::info("Attempting to connect to database: $database");
            $dbConnection = $this->getDatabaseConnection($database);
            $dbConnection->open();
            
            $tables = $dbConnection->createCommand("SHOW TABLES")->queryColumn();
            $dbConnection->close();
            
            Yii::info("Successfully fetched " . count($tables) . " tables from database: $database");
            return ['tables' => $tables];
        } catch (\Exception $e) {
            Yii::error("Error fetching tables from database $database: " . $e->getMessage());
            return ['error' => 'Error fetching tables: ' . $e->getMessage()];
        }
    }

    public function actionGetTableColumns()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $database = Yii::$app->request->get('database');
        $table = Yii::$app->request->get('table');
        
        if (!$database || !$table) {
            return ['error' => 'Database and table names are required'];
        }

        try {
            Yii::info("Attempting to get columns for table: $table in database: $database");
            $dbConnection = $this->getDatabaseConnection($database);
            $dbConnection->open();
            
            $columns = $dbConnection->createCommand("DESCRIBE `$table`")->queryAll();
            $dbConnection->close();
            
            Yii::info("Successfully fetched " . count($columns) . " columns from table: $table");
            return ['columns' => $columns];
        } catch (\Exception $e) {
            Yii::error("Error fetching columns from table $table in database $database: " . $e->getMessage());
            return ['error' => 'Error fetching columns: ' . $e->getMessage()];
        }
    }

    public function actionInsertData()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $database = Yii::$app->request->post('database');
        $table = Yii::$app->request->post('table');
        $data = Yii::$app->request->post('data');
        
        if (!$database || !$table || !$data) {
            return ['error' => 'Database, table, and data are required'];
        }

        try {
            $dbConnection = $this->getDatabaseConnection($database);
            $dbConnection->open();
            
            $result = $dbConnection->createCommand()->insert($table, $data)->execute();
            $lastInsertId = $dbConnection->getLastInsertID();
            $dbConnection->close();
            
            return ['success' => true, 'message' => 'Data inserted successfully', 'id' => $lastInsertId];
        } catch (\Exception $e) {
            return ['error' => 'Error inserting data: ' . $e->getMessage()];
        }
    }

    public function actionUpdateData()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $database = Yii::$app->request->post('database');
        $table = Yii::$app->request->post('table');
        $data = Yii::$app->request->post('data');
        $condition = Yii::$app->request->post('condition');
        
        if (!$database || !$table || !$data || !$condition) {
            return ['error' => 'Database, table, data, and condition are required'];
        }

        try {
            $dbConnection = $this->getDatabaseConnection($database);
            $dbConnection->open();
            
            $result = $dbConnection->createCommand()->update($table, $data, $condition)->execute();
            $dbConnection->close();
            
            return ['success' => true, 'message' => 'Data updated successfully', 'affected_rows' => $result];
        } catch (\Exception $e) {
            return ['error' => 'Error updating data: ' . $e->getMessage()];
        }
    }

    public function actionDeleteData()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $database = Yii::$app->request->post('database');
        $table = Yii::$app->request->post('table');
        $condition = Yii::$app->request->post('condition');
        
        if (!$database || !$table || !$condition) {
            return ['error' => 'Database, table, and condition are required'];
        }

        try {
            $dbConnection = $this->getDatabaseConnection($database);
            $dbConnection->open();
            
            $result = $dbConnection->createCommand()->delete($table, $condition)->execute();
            $dbConnection->close();
            
            return ['success' => true, 'message' => 'Data deleted successfully', 'affected_rows' => $result];
        } catch (\Exception $e) {
            return ['error' => 'Error deleting data: ' . $e->getMessage()];
        }
    }

    public function actionViewData()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $database = Yii::$app->request->get('database');
        $table = Yii::$app->request->get('table');
        $limit = Yii::$app->request->get('limit', 50);
        $offset = Yii::$app->request->get('offset', 0);
        
        if (!$database || !$table) {
            return ['error' => 'Database and table names are required'];
        }

        try {
            $dbConnection = $this->getDatabaseConnection($database);
            $dbConnection->open();
            
            // Get total count
            $totalCount = $dbConnection->createCommand("SELECT COUNT(*) FROM `$table`")->queryScalar();
            
            // Get data with pagination
            $data = $dbConnection->createCommand("SELECT * FROM `$table` LIMIT $limit OFFSET $offset")->queryAll();
            
            // Get column names
            $columns = $dbConnection->createCommand("DESCRIBE `$table`")->queryAll();
            $columnNames = array_column($columns, 'Field');
            
            $dbConnection->close();
            
            return [
                'data' => $data,
                'columns' => $columnNames,
                'total_count' => $totalCount,
                'limit' => $limit,
                'offset' => $offset
            ];
        } catch (\Exception $e) {
            return ['error' => 'Error fetching data: ' . $e->getMessage()];
        }
    }

    public function actionTestDatabaseConnection()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $database = Yii::$app->request->get('database');
        
        if (!$database) {
            return ['error' => 'Database name is required'];
        }

        try {
            Yii::info("Testing connection to database: $database");
            $dbConnection = $this->getDatabaseConnection($database);
            $dbConnection->open();
            
            // Test if we can query the database
            $tables = $dbConnection->createCommand("SHOW TABLES")->queryColumn();
            $dbConnection->close();
            
            return [
                'success' => true,
                'message' => "Successfully connected to database: $database",
                'tables_count' => count($tables),
                'tables' => $tables
            ];
        } catch (\Exception $e) {
            Yii::error("Failed to connect to database $database: " . $e->getMessage());
            return ['error' => 'Failed to connect to database: ' . $e->getMessage()];
        }
    }
    
}
