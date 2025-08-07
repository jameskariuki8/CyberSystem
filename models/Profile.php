<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * Profile model for user profile management
 */
class Profile extends Model
{
    public $current_password;
    public $new_password;
    public $confirm_password;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['current_password', 'new_password', 'confirm_password'], 'required'],
            [['current_password', 'new_password', 'confirm_password'], 'string', 'min' => 6],
            ['new_password', 'validateNewPassword'],
            ['confirm_password', 'compare', 'compareAttribute' => 'new_password', 'message' => 'Passwords do not match.'],
            ['current_password', 'validateCurrentPassword'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'current_password' => 'Current Password',
            'new_password' => 'New Password',
            'confirm_password' => 'Confirm New Password',
        ];
    }

    /**
     * Validates the current password
     */
    public function validateCurrentPassword($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $user = Yii::$app->user->identity;
            if (!$user || !$user->validatePassword($this->current_password)) {
                $this->addError($attribute, 'Current password is incorrect.');
            }
        }
    }

    /**
     * Validates the new password
     */
    public function validateNewPassword($attribute, $params)
    {
        if (!$this->hasErrors()) {
            if ($this->current_password === $this->new_password) {
                $this->addError($attribute, 'New password must be different from current password.');
            }
        }
    }

    /**
     * Updates the user's password
     */
    public function updatePassword()
    {
        if ($this->validate()) {
            $user = Yii::$app->user->identity;
            $user->password = $this->new_password;
            
            if ($user->save()) {
                return true;
            } else {
                $this->addError('new_password', 'Failed to update password.');
                return false;
            }
        }
        return false;
    }
} 