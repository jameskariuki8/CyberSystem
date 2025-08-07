<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\filters\VerbFilter;
use app\models\Profile;

/**
 * ProfileController handles user profile management
 */
class ProfileController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'], // authenticated users only
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'index' => ['get'],
                    'update-password' => ['get', 'post'],
                ],
            ],
        ];
    }

    /**
     * Displays the user profile page
     */
    public function actionIndex()
    {
        $user = Yii::$app->user->identity;
        
        return $this->render('index', [
            'user' => $user,
        ]);
    }

    /**
     * Handles password update
     */
    public function actionUpdatePassword()
    {
        $model = new Profile();

        if ($model->load(Yii::$app->request->post())) {
            if ($model->updatePassword()) {
                Yii::$app->session->setFlash('success', 'Password updated successfully.');
                return $this->redirect(['profile/index']);
            } else {
                Yii::$app->session->setFlash('error', 'Failed to update password. Please check your input.');
            }
        }

        return $this->render('update-password', [
            'model' => $model,
        ]);
    }
} 