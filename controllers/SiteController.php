<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use app\models\Expenses;
use yii\db\Query;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['dashboard'],//Ensures only logged in users can access the dashboard
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
    {
        $this->layout = 'login';

        // If already logged in, redirect to dashboard
        if (!Yii::$app->user->isGuest) {
            return $this->redirect(['site/dashboard']);
        }

        $model = new LoginForm();

        if ($model->load(Yii::$app->request->post())) {
            if (!$model->login()) {
                // SUCCESS: Redirect to dashboard
                Yii::$app->session->setFlash('error', 'Incorrect username or password.');
            } else {
                // FAILED: Show flash error                
                return $this->redirect(['site/dashboard']);
            }
        }

        // Clear password field and render form
        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }


    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }
    public $layout = 'admin';
    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout()
    {
        return $this->render('about');
    }



    public function actionDashboard()
    {

        //Force layout explicitly
        $this->layout = 'main';
        
        $db = Yii::$app->db;       

        $today = date('Y-m-d');
        $startOfWeek = date('Y-m-d', strtotime('monday this week'));
        $startOfMonth = date('Y-m-01');

        $firstDayLastMonth = date('Y-m-01', strtotime('first day of last month'));
        $lastDayLastMonth = date('Y-m-t', strtotime('last day of last month'));

        $lastMonthStockIncome = $db->createCommand("
            SELECT SUM(total_price) FROM stock_sales 
            WHERE DATE(selling_date) BETWEEN :start AND :end
        ")
        ->bindValue(':start', $firstDayLastMonth)
        ->bindValue(':end', $lastDayLastMonth)
        ->queryScalar();

        $lastMonthServiceIncome = $db->createCommand("
            SELECT SUM(price) FROM services 
            WHERE DATE(service_date) BETWEEN :start AND :end
        ")
        ->bindValue(':start', $firstDayLastMonth)
        ->bindValue(':end', $lastDayLastMonth)
        ->queryScalar();

        $lastMonthRevenue = $lastMonthStockIncome + $lastMonthServiceIncome;
        

        // Income calculations
        $todayStockIncome = $db->createCommand("SELECT SUM(total_price) FROM stock_sales WHERE DATE(selling_date) = :today")
            ->bindValue(':today', $today)
            ->queryScalar();

        $weeklyStockIncome = $db->createCommand("SELECT SUM(total_price) FROM stock_sales WHERE DATE(selling_date) >= :start")
            ->bindValue(':start', $startOfWeek)
            ->queryScalar();

        $monthlyStockIncome = $db->createCommand("SELECT SUM(total_price) FROM stock_sales WHERE DATE(selling_date) >= :start")
            ->bindValue(':start', $startOfMonth)
            ->queryScalar();


        // Services income
        $todayServiceIncome = $db->createCommand("SELECT SUM(price) FROM services WHERE DATE(service_date) = :today")
            ->bindValue(':today', $today)
            ->queryScalar();

        $weeklyServiceIncome = $db->createCommand("SELECT SUM(price) FROM services WHERE DATE(service_date) >= :start")
            ->bindValue(':start', $startOfWeek)
            ->queryScalar();

        $monthlyServiceIncome = $db->createCommand("SELECT SUM(price) FROM services WHERE DATE(service_date) >= :start")
            ->bindValue(':start', $startOfMonth)
            ->queryScalar();    

        // Grand totals
        $todayIncome = $todayStockIncome + $todayServiceIncome;
        $yesterday = date('Y-m-d', strtotime('-1 day'));

        $yesterdayStockIncome = $db->createCommand("SELECT SUM(total_price) FROM stock_sales WHERE DATE(selling_date) = :yesterday")
        ->bindValue(':yesterday', $yesterday)
        ->queryScalar();

        $yesterdayServiceIncome = $db->createCommand("SELECT SUM(price) FROM services WHERE DATE(service_date) = :yesterday")
        ->bindValue(':yesterday', $yesterday)
        ->queryScalar();

        $yesterdayIncome = $yesterdayStockIncome + $yesterdayServiceIncome;
        
        $weeklyIncome = $weeklyStockIncome + $weeklyServiceIncome;
        $monthlyIncome = $monthlyStockIncome + $monthlyServiceIncome;

        // Stationery income (category = 'Stationery')
        $stationeryIncome = $db->createCommand("
            SELECT SUM(s.total_price)
            FROM stock_sales s
            JOIN stock st ON s.stock_id = st.id
            WHERE st.category = 'Stationery' AND DATE(s.selling_date) >= :start
        ")->bindValue(':start', $startOfMonth)->queryScalar();

        $electronics = $db->createCommand("
            SELECT SUM(s.total_price)
            FROM stock_sales s
            JOIN stock st ON s.stock_id = st.id
            WHERE st.category = 'Electronics' AND DATE(s.selling_date) >= :start
        ")->bindValue(':start', $startOfMonth)->queryScalar();

        // Cyber Services income
        $serviceIncome = $db->createCommand("SELECT SUM(price) FROM services WHERE DATE(service_date) >= :start")
            ->bindValue(':start', $startOfMonth)
            ->queryScalar();

         //  Get best-selling items
         $bestSellingItems = (new Query())
        ->select(['stock.item_name', 'SUM(stock_sales.quantity_sold) AS total_sold'])
        ->from('stock_sales')
        ->innerJoin('stock', 'stock_sales.stock_id = stock.id')
        ->groupBy('stock_sales.stock_id')
        ->orderBy(['total_sold' => SORT_DESC])
        ->limit(5)
        ->all();    

            //  Total value of existing stock (unsold)
        $totalStockValue = $db->createCommand("
            SELECT SUM(quantity * cost_price) FROM stock
        ")->queryScalar();

        // Total value of all stock sales
        $totalRevenue = $stationeryIncome + $serviceIncome + $electronics;
        $totalSalesValue =  $totalRevenue;
        
        $netProfit = $totalRevenue - $totalStockValue;

        $tExpenses= Expenses::getTotalExpenses();
        $netIncome= $totalRevenue-$tExpenses;

        $monthlyExpenses = Expenses::getMonthlyExpenses($startOfMonth);
        $monthlyNetIncome = $monthlyIncome - $monthlyExpenses;
        $lastMonthExpenses = Expenses::getMonthlyExpenses($firstDayLastMonth, $lastDayLastMonth);
        $lastMonthNetIncome = $lastMonthRevenue - $lastMonthExpenses;

      

        //Telling dashboard to use this layout
        return $this->render('dashboard', [
            'todayIncome' => $todayIncome,
            'yesterdayIncome'=> $yesterdayIncome,
            'weeklyIncome' => $weeklyIncome,
            'monthlyIncome' => $monthlyIncome,
            'monthlyExpenses' => $monthlyExpenses,
            'lastMonthExpenses'=>$lastMonthExpenses,
            'monthlyNetIncome'=>$monthlyNetIncome,
            'lastMonthNetIncome'=>$lastMonthNetIncome,
            'lastMonthRevenue' =>$lastMonthRevenue,
            'stationeryIncome' => $stationeryIncome,
            'serviceIncome' => $serviceIncome,
            'bestSellingItems' => $bestSellingItems,
            'totalRevenue' => $totalRevenue, 
            'totalStockValue' => $totalStockValue,
            'totalSalesValue' => $totalSalesValue,
            'netProfit' => $netProfit,
            'netIncome'=>$netIncome,
            'Expenses'=>$tExpenses,
            'electronics' => $electronics 
        ]);
    }

}
