<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "activity_log".
 *
 * @property int $id
 * @property string $action
 * @property int|null $user_id
 * @property string|null $username
 * @property string|null $email
 * @property string|null $role
 * @property string|null $database_name
 * @property string|null $details
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property string $created_at
 * @property string $status
 */
class ActivityLog extends ActiveRecord
{
    const STATUS_SUCCESS = 'success';
    const STATUS_ERROR = 'error';
    const STATUS_WARNING = 'warning';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'activity_log';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['created_at'],
                ],
                'value' => function () {
                    return date('Y-m-d H:i:s');
                },
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['action'], 'required'],
            [['user_id'], 'integer'],
            [['details', 'user_agent'], 'string'],
            [['created_at'], 'safe'],
            [['action', 'username', 'email', 'role', 'database_name', 'ip_address'], 'string', 'max' => 255],
            [['status'], 'string', 'max' => 20],
            [['status'], 'in', 'range' => [self::STATUS_SUCCESS, self::STATUS_ERROR, self::STATUS_WARNING]],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'action' => 'Action',
            'user_id' => 'User ID',
            'username' => 'Username',
            'email' => 'Email',
            'role' => 'Role',
            'database_name' => 'Database Name',
            'details' => 'Details',
            'ip_address' => 'IP Address',
            'user_agent' => 'User Agent',
            'created_at' => 'Created At',
            'status' => 'Status',
        ];
    }

    /**
     * Log an activity
     * 
     * @param string $action The action being performed
     * @param array $data Additional data to log
     * @return bool Whether the log was saved successfully
     */
    public static function log($action, $data = [])
    {
        $model = new self();
        $model->action = $action;
        
        // Get current user info
        if (Yii::$app->user && !Yii::$app->user->isGuest) {
            $model->user_id = Yii::$app->user->id;
            $model->username = Yii::$app->user->identity->username ?? null;
            $model->email = Yii::$app->user->identity->email ?? null;
            $model->role = Yii::$app->user->identity->role ?? null;
        }
        
        // Get database name from session if available
        if (Yii::$app->session->has('login_admin_name')) {
            $model->database_name = 'db_' . Yii::$app->session->get('login_admin_name');
        }
        
        // Set other fields from data array
        foreach ($data as $key => $value) {
            if ($model->hasAttribute($key)) {
                $model->$key = $value;
            }
        }
        
        // Set IP address and user agent
        $model->ip_address = Yii::$app->request->userIP ?? null;
        $model->user_agent = Yii::$app->request->userAgent ?? null;
        
        // Set status if not provided
        if (!isset($data['status'])) {
            $model->status = self::STATUS_SUCCESS;
        }
        
        return $model->save();
    }

    /**
     * Clean up old activity logs (older than 3 hours)
     * 
     * @return int Number of deleted records
     */
    public static function cleanupOldLogs()
    {
        return self::deleteAll(['<', 'created_at', date('Y-m-d H:i:s', strtotime('-3 hours'))]);
    }

    /**
     * Get recent activities from the last 3 hours
     * 
     * @param int $limit Maximum number of records to return
     * @return array
     */
    public static function getRecentActivities($limit = 10)
    {
        return self::find()
            ->where(['>=', 'created_at', date('Y-m-d H:i:s', strtotime('-3 hours'))])
            ->orderBy(['created_at' => SORT_DESC])
            ->limit($limit)
            ->asArray()
            ->all();
    }
} 