<?php

namespace app\models;

use Yii;
use yii\web\IdentityInterface;
/**
 * This is the model class for table "users".
 *
 * @property int $id
 * @property string $username
 * @property string $password
 * @property string|null $email
 * @property string|null $created_at
 * @property string $role
 * @property string|null $auth_key
 */
class Users extends \yii\db\ActiveRecord implements IdentityInterface
{

    /**
     * ENUM field values
     */
    const ROLE_ADMIN = 'admin';
    const ROLE_STAFF = 'staff';
    const ROLE_SUPERADMIN = 'superadmin';

    const STATUS_ACTIVE = 'active';
    const STATUS_INACTIVE = 'disabled';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'users';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['email'], 'default', 'value' => null],
            [['role'], 'default', 'value' => 'staff'],
            [['username', 'password'], 'required'],
            [['created_at'], 'safe'],
            [['role'], 'string'],
            [['username', 'password', 'email', 'auth_key'], 'string', 'max' => 255],
            ['role', 'in', 'range' => array_keys(self::optsRole())],
            [['username'], 'unique'],
            [['email'], 'email'], // Valid email format
            [['email'], 'unique'], //Prevents duplicate email entries
            [['status'], 'default', 'value' => self::STATUS_ACTIVE],
            [['status'], 'in', 'range' => [self::STATUS_ACTIVE, self::STATUS_INACTIVE]],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'username' => 'Username',
            'password' => 'Password',
            'email' => 'Email',
            'created_at' => 'Created At',
            'role' => 'Role',
            'auth_key' => 'Auth Key',
            'status' => 'Status',
        ];
    }

     public function beforeSave($insert)
    {
        if ($insert) {
            $this->created_at = date('Y-m-d H:i:s'); // current timestamp
            if (empty($this->auth_key)) {
                $this->auth_key = Yii::$app->security->generateRandomString();
            }
        }
        return parent::beforeSave($insert);
    }

    /**
     * column role ENUM value labels
     * @return string[]
     */
    public static function optsRole()
    {
        return [
            self::ROLE_SUPERADMIN => 'superadmin',
            self::ROLE_ADMIN => 'admin',
            self::ROLE_STAFF => 'staff',            
        ];
    }

    /**
     * @return string
     */
    public function displayRole()
    {
        return self::optsRole()[$this->role];
    }

    /**
     * @return bool
     */
    public function isRoleAdmin()
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function setRoleToAdmin()
    {
        $this->role = self::ROLE_ADMIN;
    }


    public function isRoleSuperadmin()
    {
        return $this->role === self::ROLE_SUPERADMIN;
    }

    public function setRoleToSuperadmin()
    {
        $this->role = self::ROLE_SUPERADMIN;
    }


    /**
     * @return bool
     */
   
    public static function findIdentity($id)
    {
        // Check if we need to switch database based on session
        if (Yii::$app->session->has('current_admin_db')) {
            $dbName = Yii::$app->session->get('current_admin_db');
            if ($dbName !== 'cms') {
                try {
                    \app\custom\DatabaseSwitcher::switchToDatabase($dbName);
                    Yii::info("Switched to database {$dbName} for user identity lookup", 'auth');
                } catch (\Exception $e) {
                    Yii::error("Failed to switch database for user identity: " . $e->getMessage(), 'auth');
                }
            }
        }
        
        return static::findOne($id);
    }
    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null; // or implement if needed
    }

    public static function findByUsername($username)
    {
        Yii::info("Finding user by username: $username", 'auth');
        Yii::info("Current database: " . Yii::$app->db->dsn, 'auth');
        
        $user = static::findOne(['username' => $username]);
        
        if ($user) {
            Yii::info("User found: ID {$user->id}, Role: {$user->role}", 'auth');
        } else {
            Yii::info("User not found in current database", 'auth');
        }
        
        return $user;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        // Handle missing auth_key gracefully
        return $this->auth_key ?? '';
    }

    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    public function validatePassword($password)
    {
        return $this->password === $password; // or use hash validation later
    }

    /*superadmin*/

    public static function getStatusOptions()
    {
        return [
            self::STATUS_ACTIVE => 'Enabled',
            self::STATUS_INACTIVE => 'Disabled',
        ];
    }

    public function getStatusLabel()
    {
        return self::getStatusOptions()[$this->status] ?? 'Unknown';
    }

    public static function getDb()
    {
        // Always use the main connection for user authentication
        // Don't let database switching affect user identity
        return \Yii::$app->get('db');
    }
}