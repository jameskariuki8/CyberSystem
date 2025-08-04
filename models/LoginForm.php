<?php

namespace app\models;

use app\custom\DatabaseSwitcher;
use Yii;
use yii\base\Model;

/**
 * LoginForm is the model behind the login form.
 *
 * @property-read User|null $user
 *
 */
class LoginForm extends Model
{
    public $username;
    public $password;
    public $rememberMe = true;
    public $role;
    public $admin_name;
    

    private $_user = false;

    public function rules()
    {
        return [
            // For role selection
            [['role'], 'required', 'on' => 'setDatabase'],
            ['admin_name', 'required', 'when' => function($model) {
                return in_array($model->role, ['admin', 'staff']);
            }, 'on' => 'setDatabase'],
            
            // For login - FIXED: Added role and admin_name as safe attributes
            [['username', 'password'], 'required', 'on' => 'login'],
            [['rememberMe'], 'boolean', 'on' => 'login'],
            [['role', 'admin_name'], 'safe', 'on' => 'login'], // Allow these from session
            ['password', 'validatePassword', 'on' => 'login'],
        ];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        // FIXED: Include role and admin_name in login scenario
        $scenarios['login'] = ['username', 'password', 'rememberMe', 'role', 'admin_name'];
        $scenarios['setDatabase'] = ['role', 'admin_name'];
        return $scenarios;
    }

    /**
     * Validates the password.
     * This method serves as the inline validation for password.
     *
     * @param string $attribute the attribute currently being validated
     * @param array $params the additional name-value pairs given in the rule
     */
    public function validatePassword($attribute, $params)
    {
        if (!$this->hasErrors()) {
            // Switch to the correct database before looking up user
            if ($this->role === 'superadmin') {
                \app\custom\DatabaseSwitcher::switchToDatabase('cms');
            } else {
                $dbName = 'db_' . $this->admin_name;
                try {
                    \app\custom\DatabaseSwitcher::switchToDatabase($dbName);
                } catch (\Exception $e) {
                    $this->addError('admin_name', 'Failed to connect to admin database.');
                    return;
                }
            }
             
            /** @var Users|false $user */
            $user = $this->getUser();
            if (!$user || !$user->validatePassword($this->password)) {
                $this->addError($attribute, 'Incorrect username or password.');
                return;
            }
            
            // Check if user is disabled (for admin and staff roles)
            if (in_array($this->role, ['admin', 'staff']) && $user->status === Users::STATUS_INACTIVE) {
                $this->addError($attribute, 'Make payments to access your system.');
                return;
            }
        }
    }

    public function login()
    {
        Yii::info("Login attempt started for role: {$this->role}, username: {$this->username}", 'login');
        
        if (!$this->validate()) {
            Yii::error("Login validation failed: " . json_encode($this->errors), 'login');
            return false;
        }

        // Determine database based on role
        if ($this->role === 'superadmin') {
            Yii::info("Switching to cms database for superadmin", 'login');
            DatabaseSwitcher::switchToDatabase('cms');
        } else {
            $dbName = 'db_' . $this->admin_name;
            Yii::info("Switching to database: {$dbName} for {$this->role}", 'login');
            try {
                DatabaseSwitcher::switchToDatabase($dbName);
            } catch (\Exception $e) {
                $this->addError('admin_name', 'Failed to connect to admin database.');
                Yii::error("Database switch failed: " . $e->getMessage(), __METHOD__);
                return false;
            }
        }

        // Find user in the selected database
        $user = Users::findByUsername($this->username);
        Yii::info("User lookup result: " . ($user ? "Found user ID {$user->id}" : "User not found"), 'login');
        
        if (!$user || !$user->validatePassword($this->password)) {
            Yii::error("Password validation failed for user: {$this->username}", 'login');
            $this->addError('password', 'Incorrect username or password.');
            return false;
        }

        // Check if user role matches selected role
        if ($user->role !== $this->role) {
            Yii::error("Role mismatch: User role is {$user->role}, but selected role is {$this->role}", 'login');
            $this->addError('username', 'User role does not match selected role.');
            return false;
        }

        // Note: Staff validation is handled by database isolation - staff users are in their admin's database
        // No need to check admin_id since it doesn't exist in the schema

        // Store database info in session for later use
        $currentDb = $this->role === 'superadmin' ? 'cms' : $dbName;
        Yii::$app->session->set('current_admin_db', $currentDb);
        Yii::info("Stored database in session: {$currentDb}", 'login');

        $result = Yii::$app->user->login($user, $this->rememberMe ? 3600 * 24 * 30 : 0);
        Yii::info("Login result: " . ($result ? "SUCCESS" : "FAILED"), 'login');
        
        return $result;
    }

    public function getUser()
    {
        if ($this->_user === false) {
            // Don't switch database here - it should already be switched in validatePassword
            $this->_user = Users::findByUsername($this->username);
        }
        return $this->_user;
    }

    public static function switchToUserDatabase($username)
    {
        $dbName = 'db_' . $username;
        $db = Yii::$app->db;
        
        // Close current connection
        $db->close();
        
        // Modify connection parameters
        $db->dsn = "mysql:host=localhost;dbname={$dbName}";
        $db->username = 'root';
        $db->password = '';
        $db->charset = 'utf8';
        
        // Reopen connection
        $db->open();
        
        Yii::info("Switched to DB: {$dbName}", 'database');
    }
}