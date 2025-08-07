<?php

namespace app\controllers;

use Yii;
use app\models\StockSales;
use app\models\StockSalesSearch;
use app\components\BaseController;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\ForbiddenHttpException;


/**
 * StockSalesController implements the CRUD actions for StockSales model.
 */
class StockSalesController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'access'=>[
                    'class'=>AccessControl::class,
                    'rules'=>[
                        //Allow everyone loged in to access index, view, and create
                        [
                            'allow'=>true,
                            'actions'=>['index','view','create'],
                            'roles'=>['@'],
                        ],
                        [
                            //Only admin to update and delete
                            'allow'=>true,
                            'actions'=>['update', 'delete'],
                            'matchCallback'=>function($rule,$action){
                                return Yii::$app->user->identity->role='admin';
                            },
                        ],
                    ],
                ],
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all StockSales models.
     *
     * @return string
     */
    public function actionIndex()
    {
        if (Yii::$app->user->identity->role== 'superadmin') {
        throw new ForbiddenHttpException('Not allowed to access this page');
        }
        
        $searchModel = new StockSalesSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single StockSales model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new StockSales model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
   public function actionCreate()
{
    $model = new StockSales();

    // Fetch all stocks
    $stocks = \app\models\Stock::find()->all();
    $stockList = \yii\helpers\ArrayHelper::map($stocks, 'id', 'item_name');

    // Build associative arrays for quantities and prices
    $stockQuantities = [];
    $stockPrices = [];
    foreach ($stocks as $stock) {
        $stockQuantities[$stock->id] = $stock->quantity;
        $stockPrices[$stock->id] = $stock->selling_price;
    }

    // Fetch employee dropdown
    $employees = \app\models\Employees::find()->all();
    $employeeList = \yii\helpers\ArrayHelper::map($employees, 'id', 'name');

    if ($model->load(Yii::$app->request->post())) {
        $stockId = $model->stock_id;

        // Set price from stock
        if (isset($stockPrices[$stockId])) {
            $model->selling_price = $stockPrices[$stockId];
        } else {
            Yii::$app->session->setFlash('error', 'Selling price not found for selected stock.');
            return $this->render('create', compact(
                'model', 'stockList', 'stockQuantities', 'stockPrices', 'employeeList'
            ));
        }

        // Auto-fill date
        $model->selling_date = date('Y-m-d H:i:s');

        // Calculate total
        $model->total_price = $model->selling_price * $model->quantity_sold;

        if ($model->save()) {
            Yii::$app->session->setFlash('success', 'Stock sale recorded successfully.');
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            Yii::$app->session->setFlash('error', 'Failed to save: ' . json_encode($model->getErrors()));
        }
    }

    return $this->render('create', compact(
        'model', 'stockList', 'stockQuantities', 'stockPrices', 'employeeList'
    ));
}
    /**
     * Updates an existing StockSales model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        if (Yii::$app->user->identity->role !== 'admin') {
        throw new ForbiddenHttpException('You are not allowed to update stock sales.');
        }

        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Stock sales updated successfully.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing StockSales model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        if (Yii::$app->user->identity->role !== 'admin') {
        throw new ForbiddenHttpException('You are not allowed to delete stock sales.');
        }
        $this->findModel($id)->delete();
         Yii::$app->session->setFlash('success', 'Stock sale recorded deleted successfully.');

        return $this->redirect(['index']);
    }

    /**
     * Finds the StockSales model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return StockSales the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = StockSales::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
