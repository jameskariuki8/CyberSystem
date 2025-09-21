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
                'only' => ['index', 'create', 'manage', 'edit-user', 'toggle-user-status', 'delete-user', 'database-management', 'get-database-tables', 'get-table-columns', 'get-field-metadata', 'insert-data', 'update-data', 'delete-data', 'view-data', 'test-database-connection', 'debug-admin-creation'], // actions to protect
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

    public function actionLogin()
    {
        $this->layout = 'login';
        // If already logged in and superadmin, go to admin index
        if (!Yii::$app->user->isGuest && Yii::$app->user->identity->role === Users::ROLE_SUPERADMIN) {
            return $this->redirect(['admin/index']);
        }

        $model = new \app\models\LoginForm(['scenario' => 'setDatabase']);

        // Force role to superadmin for this flow
        $model->role = 'superadmin';

        if ($model->load(Yii::$app->request->post())) {
            // Set session for superadmin database
            Yii::$app->session->set('login_role', 'superadmin');
            Yii::$app->session->set('login_admin_name', null);

            // Move to credential step
            $model = new \app\models\LoginForm(['scenario' => 'login']);
            $model->role = 'superadmin';

            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->login()) {
                Yii::$app->session->remove('login_role');
                Yii::$app->session->remove('login_admin_name');
                return $this->redirect(['admin/index']);
            }
        }

        // Render dedicated admin login view
        return $this->render('login', [
            'model' => new \app\models\LoginForm(['scenario' => 'login'])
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
        try {
            // Clean up old logs first
            \app\models\ActivityLog::cleanupOldLogs();
            
            // Get recent activities from the activity log
            $recentActivities = \app\models\ActivityLog::getRecentActivities(10);
            
            $activities = [];
            foreach ($recentActivities as $activity) {
                $activities[] = [
                    'id' => $activity['id'],
                    'action' => $activity['action'],
                    'user' => $activity['username'] ?? 'System',
                    'time' => $activity['created_at'],
                    'status' => $activity['status'] === 'success' ? 'Completed' : ($activity['status'] === 'error' ? 'Failed' : 'Warning'),
                    'database' => $activity['database_name'] ?? 'System',
                    'role' => $activity['role'] ?? 'system',
                    'email' => $activity['email'] ?? ''
                ];
            }
            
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
        
        Yii::info("Starting admin creation process for user: {$model->username}, database: $dbName");

        try {
            // 1. Create the new database
            Yii::$app->db->createCommand("CREATE DATABASE IF NOT EXISTS `$dbName`")->execute();
            Yii::info("Database created successfully: $dbName");

            // 2. Load clean schema.sql
            $schemaFile = Yii::getAlias('@app/sql/schema_clean.sql');
            if (!file_exists($schemaFile)) {
                // Fallback to original schema file
                $schemaFile = Yii::getAlias('@app/sql/schema.sql');
                if (!file_exists($schemaFile)) {
                    Yii::$app->session->setFlash('error', 'Schema file not found.');
                    return $this->redirect(['index']);
                }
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
            
            // Import schema with better error handling
            try {
                // Split SQL into individual statements and execute them separately
                $statements = array_filter(array_map('trim', explode(';', $sql)));
                
                foreach ($statements as $statement) {
                    $statement = trim($statement);
                    if (!empty($statement) && !preg_match('/^--/', $statement)) {
                        try {
                            $newDb->createCommand($statement)->execute();
                        } catch (\Exception $e) {
                            // Log the error but continue with other statements
                            Yii::warning("Failed to execute statement: " . substr($statement, 0, 100) . "... Error: " . $e->getMessage());
                        }
                    }
                }
                Yii::info("Schema imported successfully for database: $dbName");
            } catch (\Exception $e) {
                Yii::error("Schema import failed for database $dbName: " . $e->getMessage());
                throw $e;
            }

            // Check if users table exists before trying to insert
            try {
                $tables = $newDb->createCommand("SHOW TABLES")->queryColumn();
                Yii::info("Tables in database $dbName: " . implode(', ', $tables));
                
                if (!in_array('users', $tables)) {
                    throw new \Exception("Users table not found in database $dbName. Available tables: " . implode(', ', $tables));
                }
                
                // Check users table structure
                $columns = $newDb->createCommand("DESCRIBE users")->queryAll();
                Yii::info("Users table columns: " . json_encode(array_column($columns, 'Field')));
                
            } catch (\Exception $e) {
                Yii::error("Database verification failed: " . $e->getMessage());
                throw $e;
            }
            
            // Insert admin user with better error handling
            try {
                $insertResult = $newDb->createCommand()->insert('users', [
                    'username' => $model->username,
                    'password' => $model->password,
                    'email' => $model->email,
                    'created_at' => date('Y-m-d H:i:s'),
                    'role' => 'admin',
                    'auth_key' => Yii::$app->security->generateRandomString(),
                    'status' => 'active',
                ])->execute();
                
                Yii::info("Admin user inserted successfully in database $dbName. Insert ID: " . $newDb->getLastInsertID());
            } catch (\Exception $e) {
                Yii::error("Failed to insert admin user in database $dbName: " . $e->getMessage());
                throw $e;
            }

            Yii::$app->session->setFlash('success', "Admin created and database `$dbName` initialized.");
            
            // Log the activity
            \app\models\ActivityLog::log('Admin Created', [
                'username' => $model->username,
                'email' => $model->email,
                'role' => $model->role,
                'database_name' => $dbName,
                'details' => "Admin user created with database $dbName"
            ]);

        } catch (\Throwable $e) {
            Yii::error($e->getMessage());
            Yii::$app->session->setFlash('error', 'Admin created, but database setup failed: ' . $e->getMessage());
            
            // Log the error
            \app\models\ActivityLog::log('Admin Creation Failed', [
                'username' => $model->username,
                'email' => $model->email,
                'role' => $model->role,
                'database_name' => $dbName,
                'details' => 'Database setup failed: ' . $e->getMessage(),
                'status' => \app\models\ActivityLog::STATUS_ERROR
            ]);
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

    /**
     * Debug action to test admin creation process
     */
    public function actionDebugAdminCreation()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        try {
            $testDbName = 'db_debug_test_' . time();
            
            // 1. Create test database
            Yii::$app->db->createCommand("CREATE DATABASE IF NOT EXISTS `$testDbName`")->execute();
            
            // 2. Load schema
            $schemaFile = Yii::getAlias('@app/sql/schema_clean.sql');
            if (!file_exists($schemaFile)) {
                $schemaFile = Yii::getAlias('@app/sql/schema.sql');
            }
            
            $sql = file_get_contents($schemaFile);
            
            // 3. Connect and import schema
            $newDb = new \yii\db\Connection([
                'dsn' => "mysql:host=localhost;dbname=$testDbName",
                'username' => Yii::$app->db->username,
                'password' => Yii::$app->db->password,
                'charset' => 'utf8mb4',
            ]);
            $newDb->open();
            
            // Import schema
            $statements = array_filter(array_map('trim', explode(';', $sql)));
            $successfulStatements = 0;
            $failedStatements = 0;
            
            foreach ($statements as $statement) {
                $statement = trim($statement);
                if (!empty($statement) && !preg_match('/^--/', $statement)) {
                    try {
                        $newDb->createCommand($statement)->execute();
                        $successfulStatements++;
                    } catch (\Exception $e) {
                        $failedStatements++;
                        Yii::warning("Failed statement: " . substr($statement, 0, 100) . "... Error: " . $e->getMessage());
                    }
                }
            }
            
            // Check tables
            $tables = $newDb->createCommand("SHOW TABLES")->queryColumn();
            
            // Try to insert test user
            $testUserInserted = false;
            $insertError = null;
            
            if (in_array('users', $tables)) {
                try {
                    $newDb->createCommand()->insert('users', [
                        'username' => 'testadmin',
                        'password' => 'testpassword',
                        'email' => 'test@example.com',
                        'created_at' => date('Y-m-d H:i:s'),
                        'role' => 'admin',
                        'auth_key' => Yii::$app->security->generateRandomString(),
                        'status' => 'active',
                    ])->execute();
                    $testUserInserted = true;
                } catch (\Exception $e) {
                    $insertError = $e->getMessage();
                }
            }
            
            $newDb->close();
            
            // Clean up
            Yii::$app->db->createCommand("DROP DATABASE IF EXISTS `$testDbName`")->execute();
            
            return [
                'success' => true,
                'database_created' => true,
                'schema_file' => $schemaFile,
                'successful_statements' => $successfulStatements,
                'failed_statements' => $failedStatements,
                'tables_created' => $tables,
                'users_table_exists' => in_array('users', $tables),
                'test_user_inserted' => $testUserInserted,
                'insert_error' => $insertError
            ];
            
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ];
        }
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
        
        // Log the activity
        \app\models\ActivityLog::log('User Status Toggled', [
            'database_name' => $db,
            'details' => "User ID $id status changed to $newStatus"
        ]);
        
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
        
        // Log the activity
        \app\models\ActivityLog::log('User Deleted', [
            'username' => $user['username'],
            'database_name' => $db,
            'details' => "User '{$user['username']}' deleted from database $db"
        ]);
        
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
            
            // Log the activity
            \app\models\ActivityLog::log('Data Inserted', [
                'database_name' => $database,
                'details' => "Inserted data into table '$table' with ID $lastInsertId"
            ]);
            
            return ['success' => true, 'message' => 'Data inserted successfully', 'id' => $lastInsertId];
        } catch (\Exception $e) {
            // Log the error
            \app\models\ActivityLog::log('Data Insert Failed', [
                'database_name' => $database,
                'details' => "Failed to insert data into table '$table': " . $e->getMessage(),
                'status' => \app\models\ActivityLog::STATUS_ERROR
            ]);
            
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
            
            // Log the activity
            \app\models\ActivityLog::log('Data Updated', [
                'database_name' => $database,
                'details' => "Updated data in table '$table', affected rows: $result"
            ]);
            
            return ['success' => true, 'message' => 'Data updated successfully', 'affected_rows' => $result];
        } catch (\Exception $e) {
            // Log the error
            \app\models\ActivityLog::log('Data Update Failed', [
                'database_name' => $database,
                'details' => "Failed to update data in table '$table': " . $e->getMessage(),
                'status' => \app\models\ActivityLog::STATUS_ERROR
            ]);
            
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
            
            // Log the activity
            \app\models\ActivityLog::log('Data Deleted', [
                'database_name' => $database,
                'details' => "Deleted data from table '$table', affected rows: $result"
            ]);
            
            return ['success' => true, 'message' => 'Data deleted successfully', 'affected_rows' => $result];
        } catch (\Exception $e) {
            // Log the error
            \app\models\ActivityLog::log('Data Delete Failed', [
                'database_name' => $database,
                'details' => "Failed to delete data from table '$table': " . $e->getMessage(),
                'status' => \app\models\ActivityLog::STATUS_ERROR
            ]);
            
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

    public function actionGetFieldMetadata()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $database = Yii::$app->request->get('database');
        $table = Yii::$app->request->get('table');
        
        if (!$database || !$table) {
            return ['error' => 'Database and table names are required'];
        }

        try {
            $dbConnection = $this->getDatabaseConnection($database);
            $dbConnection->open();
            
            // Get column information
            $columns = $dbConnection->createCommand("DESCRIBE `$table`")->queryAll();
            
            // Get enum values if any
            $enumValues = [];
            foreach ($columns as $column) {
                if (strpos($column['Type'], 'enum') === 0) {
                    // Extract enum values
                    preg_match('/enum\((.*)\)/', $column['Type'], $matches);
                    if (isset($matches[1])) {
                        $values = str_getcsv($matches[1], ',', "'");
                        $enumValues[$column['Field']] = $values;
                    }
                }
            }
            
            // Define auto-fill fields based on table
            $autoFillFields = [];
            $hiddenFields = [];
            
            if ($table === 'users') {
                $autoFillFields = [
                    'created_at' => date('Y-m-d H:i:s'),
                    'auth_key' => Yii::$app->security->generateRandomString(),
                    'status' => 'active'
                ];
                $hiddenFields = ['id']; // Hide auto-increment fields
            } elseif ($table === 'employees') {
                $autoFillFields = [
                    'created_at' => date('Y-m-d H:i:s')
                ];
                $hiddenFields = ['id'];
            } elseif ($table === 'stock') {
                $autoFillFields = [
                    'added_date' => date('Y-m-d H:i:s')
                ];
                $hiddenFields = ['id'];
            } elseif ($table === 'stock_restock_log') {
                $autoFillFields = [
                    'restocked_at' => date('Y-m-d H:i:s')
                ];
                $hiddenFields = ['id'];
            } elseif ($table === 'stock_sales') {
                $autoFillFields = [
                    'selling_date' => date('Y-m-d H:i:s')
                ];
                $hiddenFields = ['id'];
            } elseif ($table === 'expenses') {
                $autoFillFields = [
                    'created_at' => date('Y-m-d H:i:s')
                ];
                $hiddenFields = ['id'];
            } elseif ($table === 'reports') {
                $autoFillFields = [
                    'generated_at' => date('Y-m-d H:i:s')
                ];
                $hiddenFields = ['id'];
            } elseif ($table === 'services') {
                $autoFillFields = [
                    'service_date' => date('Y-m-d H:i:s')
                ];
                $hiddenFields = ['id'];
            }
            
            $dbConnection->close();
            
            return [
                'columns' => $columns,
                'enumValues' => $enumValues,
                'autoFillFields' => $autoFillFields,
                'hiddenFields' => $hiddenFields
            ];
        } catch (\Exception $e) {
            return ['error' => 'Error fetching field metadata: ' . $e->getMessage()];
        }
    }

    public function actionCreateTable()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $database = Yii::$app->request->post('database');
        $tableName = Yii::$app->request->post('table_name');
        $columns = Yii::$app->request->post('columns');
        
        // Debug logging
        Yii::info('Create table request data: ' . json_encode([
            'database' => $database,
            'table_name' => $tableName,
            'columns' => $columns
        ]), 'debug');
        
        if (!$database || !$tableName || !$columns) {
            return ['error' => 'Database, table name, and columns are required'];
        }

        try {
            $dbConnection = $this->getDatabaseConnection($database);
            $dbConnection->open();
            
            // Validate table name (alphanumeric and underscores only)
            if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $tableName)) {
                return ['error' => 'Table name can only contain letters, numbers, and underscores, and must start with a letter or underscore'];
            }
            
            // Build CREATE TABLE SQL
            $sql = "CREATE TABLE `$tableName` (\n";
            $columnDefinitions = [];
            
            $primaryKeys = [];
            
            foreach ($columns as $column) {
                $name = $column['name'];
                $type = $column['type'];
                $length = $column['length'];
                $null = ($column['null'] === true || $column['null'] === 'true' || $column['null'] === '1') ? 'NULL' : 'NOT NULL';
                $default = $column['default'] ? "DEFAULT '{$column['default']}'" : '';
                $autoIncrement = ($column['auto_increment'] === true || $column['auto_increment'] === 'true' || $column['auto_increment'] === '1') ? 'AUTO_INCREMENT' : '';
                $primaryKey = ($column['primary_key'] === true || $column['primary_key'] === 'true' || $column['primary_key'] === '1') ? true : false;
                
                // Validate column name
                if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $name)) {
                    return ['error' => "Column name '$name' can only contain letters, numbers, and underscores, and must start with a letter or underscore"];
                }
                
                $columnDef = "`$name` $type";
                if ($length && in_array(strtolower($type), ['varchar', 'char', 'decimal', 'float', 'double'])) {
                    $columnDef .= "($length)";
                }
                $columnDef .= " $null";
                if ($default) {
                    $columnDef .= " $default";
                }
                if ($autoIncrement) {
                    $columnDef .= " $autoIncrement";
                }
                
                $columnDefinitions[] = $columnDef;
                
                // Collect primary keys separately
                if ($primaryKey) {
                    $primaryKeys[] = "`$name`";
                }
            }
            
            // Add PRIMARY KEY constraint if any primary keys were specified
            if (!empty($primaryKeys)) {
                $columnDefinitions[] = "PRIMARY KEY (" . implode(', ', $primaryKeys) . ")";
            }
            
            $sql .= implode(",\n", $columnDefinitions);
            $sql .= "\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
            
            // Debug logging
            Yii::info('Generated SQL: ' . $sql, 'debug');
            
            // Execute the CREATE TABLE statement
            $dbConnection->createCommand($sql)->execute();
            $dbConnection->close();
            
            // Log the activity
            \app\models\ActivityLog::log('Table Created', [
                'database_name' => $database,
                'details' => "Created table '$tableName' with " . count($columns) . " columns"
            ]);
            
            return [
                'success' => true,
                'message' => "Table '$tableName' created successfully in database '$database'",
                'sql' => $sql
            ];
            
        } catch (\Exception $e) {
            // Log the error
            \app\models\ActivityLog::log('Table Creation Failed', [
                'database_name' => $database,
                'details' => "Failed to create table '$tableName': " . $e->getMessage(),
                'status' => \app\models\ActivityLog::STATUS_ERROR
            ]);
            
            return ['error' => 'Error creating table: ' . $e->getMessage()];
        }
    }
    
}
