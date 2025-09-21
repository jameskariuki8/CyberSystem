<?php

namespace app\controllers;

use app\components\BaseController;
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
                'only' => ['dashboard'],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'], // authenticated users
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
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }
        return $this->redirect(['site/dashboard']);
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
   public function actionLogin()
{
    $this->layout = 'login';

    Yii::info("=== LOGIN ACTION STARTED ===", 'debug');
    Yii::info("User isGuest: " . (Yii::$app->user->isGuest ? 'true' : 'false'), 'debug');
    Yii::info("Session has login_role: " . (Yii::$app->session->has('login_role') ? 'true' : 'false'), 'debug');

    if (!Yii::$app->user->isGuest) {
        Yii::info("User already logged in, redirecting to dashboard", 'debug');
        return $this->redirect(['site/dashboard']);
    }

    // Step 1: Role selection (set database)
    if (!Yii::$app->session->has('login_role')) {
        Yii::info("No login_role in session, showing role selection", 'debug');
        $model = new LoginForm(['scenario' => 'setDatabase']);

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            Yii::info("Role selection validated, setting session variables", 'debug');
            Yii::$app->session->set('login_role', $model->role);
            Yii::$app->session->set('login_admin_name', $model->admin_name);
            return $this->refresh(); // Move to login step
        }

        return $this->render('set-database', ['model' => $model]);
    }

    // Step 2: Login form
    Yii::info("Login_role found in session, showing login form", 'debug');
    $model = new LoginForm(['scenario' => 'login']);
    $model->role = Yii::$app->session->get('login_role');
    $model->admin_name = Yii::$app->session->get('login_admin_name');

    if ($model->load(Yii::$app->request->post()) && $model->validate()) {
        Yii::info("Login form validated, attempting login", 'debug');
        if ($model->login()) {
            // Clear session variables on successful login
            Yii::$app->session->remove('login_role');
            Yii::$app->session->remove('login_admin_name');

            // Redirect based on role
            if ($model->role === 'superadmin') {
                Yii::info("Superadmin login successful, redirecting to admin/index", 'debug');
                return $this->redirect(['admin/index']);
            } else {
                Yii::info("Admin login successful, redirecting to site/dashboard", 'debug');
                return $this->redirect(['site/dashboard']);
            }
        } else {
            // Login failed - clear session and show error
            Yii::info("Login failed, clearing session and redirecting", 'debug');
            Yii::$app->session->remove('login_role');
            Yii::$app->session->remove('login_admin_name');
            Yii::$app->session->setFlash('error', 'Invalid username or password.');
            
            // Redirect back to role selection
            return $this->redirect(['site/login']);
        }
    }

    return $this->render('login', ['model' => $model]);
}

    
   public function actionSetDatabase()
{
    $model = new LoginForm();
    $model->load(Yii::$app->request->post());

    if ($model->role === 'superadmin') {
        Yii::$app->session->set('dynamic_db', 'cms'); // Use 'cms' for superadmin
    } elseif (in_array($model->role, ['admin', 'staff'])) {
        $adminName = strtolower(trim($model->admin_name));
        Yii::$app->session->set('dynamic_db', "db_{$adminName}"); // Use user-specific DB for others
    }

    return $this->redirect(['site/login']);
}

public function actionChooseDb()
{
    $model = new LoginForm(['scenario' => 'setDatabase']);
    return $this->render('set-database', ['model' => $model]);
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



    public function actionClearLoginSession()
{
    Yii::$app->session->remove('login_role');
    Yii::$app->session->remove('login_admin_name');

    // Redirect to set-database page to allow role/database selection
    return $this->redirect(['site/set-database']);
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
        // Debug logging
        Yii::info("Dashboard action called", 'debug');
        Yii::info("User isGuest: " . (Yii::$app->user->isGuest ? 'true' : 'false'), 'debug');
        
        if (Yii::$app->user->identity) {
            Yii::info("User identity exists: " . Yii::$app->user->identity->username, 'debug');
        } else {
            Yii::info("No user identity found", 'debug');
        }

        // Force layout explicitly
        $this->layout = 'main';
        
        // Double-check user is authenticated
        if (Yii::$app->user->isGuest) {
            Yii::info("User is guest, redirecting to login", 'debug');
            return $this->redirect(['site/login']);
        }
        
        Yii::info("User authenticated, proceeding to render dashboard", 'debug');
        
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
        // All-time Revenue (no date filter)
        // Stationery income (category = 'Stationery')
        $allTimeStationeryIncome = $db->createCommand("
            SELECT SUM(s.total_price)
            FROM stock_sales s
            JOIN stock st ON s.stock_id = st.id
            WHERE st.category = 'Stationery'
        ")->queryScalar() ?: 0;

                // Cyber Services income
        $allTimeServiceIncome = $db->createCommand("
            SELECT SUM(price)
            FROM services
        ")->queryScalar() ?: 0;

        // Electronics income (category = 'Electronics')
        $allTimeElectronicsIncome = $db->createCommand("
            SELECT SUM(s.total_price)
            FROM stock_sales s
            JOIN stock st ON s.stock_id = st.id
            WHERE st.category = 'Electronics'
        ")->queryScalar() ?: 0;
        
        $totalRevenue = $allTimeStationeryIncome + $allTimeServiceIncome + $allTimeElectronicsIncome;
       
        $totalSalesValue =  $totalRevenue;
        $tExpenses= Expenses::getTotalExpenses();
        $netProfit = $totalRevenue - $totalStockValue;

        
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