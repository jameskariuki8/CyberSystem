<?php
namespace app\components;

use Yii;
use yii\web\Controller;
use app\models\LoginForm;

class BaseController extends Controller
{
    public function init()
    {
        parent::init();

        if (!Yii::$app->user->isGuest && Yii::$app->user->identity->role === 'admin') {
            $username = Yii::$app->session->get('admin_db_user');
            if ($username) {
                LoginForm::switchToUserDatabase($username);
            }
        }
    }
}
