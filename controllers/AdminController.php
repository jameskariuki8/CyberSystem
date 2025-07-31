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
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'create', 'toggle-status'], // actions to protect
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

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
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
        return $this->redirect(['index']);
    }

    public function actionAssignDb($id)
{
    $user = Users::findOne($id);
    if (!$user || $user->role !== 'admin') {
        Yii::$app->session->setFlash('error', 'Invalid admin user.');
        return $this->redirect(['index']);
    }

    // Check if the corresponding DB exists
    $dbName = 'db_' . $user->username;
    $dbList = Yii::$app->db->createCommand('SHOW DATABASES')->queryColumn();

    if (!in_array($dbName, $dbList)) {
        Yii::$app->session->setFlash('error', "Database '$dbName' not found.");
    } else {
        // Save db name in session for testing (or just redirect to simulate assignment)
        Yii::$app->session->setFlash('success', "Database '$dbName' assigned to '{$user->username}'.");
    }

    return $this->redirect(['index']);
}

}
