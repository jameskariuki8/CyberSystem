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
                'only' => ['index', 'create', 'manage', 'toggle-status'], // actions to protect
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
        $dataProvider = new ActiveDataProvider([
            'query' => Users::find()->where(['role' => Users::ROLE_ADMIN]),
            'pagination' => ['pageSize' => 10],
        ]);

        return $this->render('index', ['dataProvider' => $dataProvider]);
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
                    $users = $db->createCommand("SELECT id, username, email, role, status, created_at FROM users")->queryAll();
                    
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
                'attributes' => ['id', 'username', 'email', 'role', 'status', 'created_at', 'database_name'],
            ],
        ]);

        return $this->render('manage', ['dataProvider' => $dataProvider]);
    }

    public function actionToggleStatus($id)
    {
        $user = Users::findOne($id);
        if (!$user || $user->role !== Users::ROLE_ADMIN) {
            throw new NotFoundHttpException('Admin not found.');
        }

        $user->status = $user->status == Users::STATUS_ACTIVE
            ? Users::STATUS_INACTIVE
            : Users::STATUS_ACTIVE;

        $user->save(false);
        return $this->redirect(['manage']);
    }

    
}
