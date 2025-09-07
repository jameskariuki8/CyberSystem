<?php

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php'; // Default DB connection

$config = [
    'id' => 'cyber-system',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    // Remove the defaultRoute or set it to login
    // 'defaultRoute' => 'site/dashboard', // REMOVE THIS LINE
    'defaultRoute' => 'site/login', // or just remove defaultRoute entirely
    
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
        '@custom' => '@app/custom',
    ],

    'components' => [
        'request' => [
            'cookieValidationKey' => 'nfniukT5lD5E03oTu0_rG3-lyEyADyBP',
            'enableCsrfValidation' => true,
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'user' => [
            'identityClass' => 'app\models\Users',
            'enableAutoLogin' => true,
            'loginUrl' => ['site/login'],
            'identityCookie' => [
                'name' => '_identityCyberSystem',
                'httpOnly' => true,
                'secure' => YII_ENV_PROD,
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'mailer' => [
            'class' => \yii\symfonymailer\Mailer::class,
            'viewPath' => '@app/mail',
            'useFileTransport' => true,
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning', 'info'],
                    'logVars' => [],
                ],
            ],
        ],
        'db' => $db,
        
        'session' => [
            'class' => 'yii\web\Session',
            'name' => 'CyberSystemSession',
            'timeout' => 3600, // 1 hour
            'cookieParams' => [
                'httpOnly' => true,
                'secure' => YII_ENV_PROD,
                'sameSite' => PHP_VERSION_ID >= 70300 ? yii\web\Cookie::SAME_SITE_LAX : null,
            ],
        ],

        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                // Add your custom URL rules here
                'dashboard' => 'site/dashboard',
                'login' => 'site/login',
                'admin/login' => 'admin/login',
                'profile' => 'profile/index',
                'profile/update-password' => 'profile/update-password',
            ],
        ],
    ],
    
    'params' => array_merge($params, [
        'defaultDb' => $db, // Store default DB config
    ]),

    'on beforeRequest' => function ($event) {
        // Only handle database switching for authenticated users and specific routes
        $route = Yii::$app->requestedRoute ?? '';
        
        // Debug logging
        Yii::info("beforeRequest - Route: $route, isGuest: " . (Yii::$app->user->isGuest ? 'true' : 'false'), 'debug');
        
        // Skip database switching for login, error, and other public routes
        $publicRoutes = ['site/login', 'admin/login', 'site/error', 'site/index'];
        if (in_array($route, $publicRoutes) || Yii::$app->user->isGuest) {
            Yii::info("Skipping database switching for route: $route", 'debug');
            return;
        }

        // Restore database connection for authenticated users
        try {
            $dbName = Yii::$app->session->get('current_admin_db');
            if ($dbName) {
                \app\custom\DatabaseSwitcher::switchToDatabase($dbName);
                
                // Verify the connection
                Yii::$app->db->createCommand("SELECT 1")->execute();
                Yii::info("Database switched to: " . $dbName, 'database');
            }
        } catch (\Exception $e) {
            Yii::error("Database connection error: " . $e->getMessage(), 'database');
            
            // Fallback to default connection WITHOUT logging out
            try {
                $defaultDb = Yii::$app->params['defaultDb'];
                Yii::$app->db->close();
                Yii::$app->db->dsn = $defaultDb['dsn'];
                Yii::$app->db->username = $defaultDb['username'];
                Yii::$app->db->password = $defaultDb['password'];
                Yii::$app->db->open();
                
                Yii::warning("Fallback to default database successful", 'database');
                
            } catch (\Exception $fallbackError) {
                Yii::error("Fallback database connection failed: " . $fallbackError->getMessage(), 'database');
                // Only logout if even the fallback fails
                Yii::$app->user->logout();
                Yii::$app->session->setFlash('error', 'Database connection error. Please login again.');
            }
        }
    },
];

if (YII_ENV_DEV) {
    // configuration adjustments for 'dev' environment
    // $config['bootstrap'][] = 'debug';
    // $config['modules']['debug'] = [
    //     'class' => 'yii\debug\Module',
    //     // uncomment the following to add your IP if you are not connecting from localhost.
    //     //'allowedIPs' => ['127.0.0.1', '::1'],
    // ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
        'allowedIPs' => ['127.0.0.1', '::1'],
        'generators' => [
            'model' => [
                'class' => 'yii\gii\generators\model\Generator',
                'templates' => [
                    'custom' => '@app/gii-templates/model/default',
                ]
            ]
        ],
    ];
    
    // More verbose logging in dev environment
    $config['components']['log']['targets'][0]['levels'][] = 'trace';
}

return $config;