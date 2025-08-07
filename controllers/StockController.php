<?php

namespace app\controllers;

use Yii;
use app\models\Stock;
use app\models\StockSearch;
use app\models\StockRestockLog;
use app\components\BaseController;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\ForbiddenHttpException;

/**
 * StockController implements the CRUD actions for Stock model.
 */
class StockController extends Controller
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
                            'actions'=>['index','view','create','low-stock','restock'],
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
     * Lists all Stock models.
     *
     * @return string
     */
    public function actionIndex()
    {
        if (Yii::$app->user->identity->role== 'superadmin') {
        throw new ForbiddenHttpException('Not allowed to access this page');
        }
        $searchModel = new StockSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Stock model.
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
     * Creates a new Stock model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Stock();

        if ($this->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionLowStock()
    {
        $lowStockItems = Stock::find()
            ->where(['<', 'quantity', 10])
            ->all();

        return $this->render('low-stock', [
            'lowStockItems' => $lowStockItems,
        ]);
    }

    /**
     * Updates an existing Stock model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
         // This is just a safety net
        if (Yii::$app->user->identity->role !== 'admin') {
            Yii::$app->session->setFlash('error', 'Only admin can update stocks.');
            return $this->redirect(['index']);
        }

        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Stock updated successfully.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Stock model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        // Safety net check
        if (Yii::$app->user->identity->role !== 'admin') {
            Yii::$app->session->setFlash('error', 'Only admin can delete stocks.');
            return $this->redirect(['index']);
        }

        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Stock deleted successfully.');

        return $this->redirect(['index']);
    }

    /**
     * Finds the Stock model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Stock the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Stock::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }


  public function actionRestock($item_name = null)
{
    $model = new Stock(); // Used only for form binding
    

    // Set item_name if coming from GET
    if ($item_name !== null) {
        $model->item_name = $item_name;
    }

  

    if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post())) {
                 
        // Find the existing stock item by name
         $existingItem = Stock::find()->where(['item_name' => $model->item_name])->one();
   

        if ($existingItem === null) {
            throw new \yii\web\NotFoundHttpException('Item not found.');
        }

        // Increase quantity with the submitted quantity
            $restockQty = $model->quantity;   
            
            //Replacing existing prices
            $newCostPrice = $model->cost_price;
            $newSellingPrice = $model->selling_price;

            // Updating the existing item
            $existingItem->quantity += $restockQty;
            $existingItem->cost_price = $newCostPrice; 
            $existingItem->selling_price = $newSellingPrice;


            if ($existingItem->save(false)) {
               
                 // Log the restock
                $log = new StockRestockLog();
                $log->stock_id = $existingItem->id;
                $log->quantity_restocked = $restockQty;
                $log->restock_price = $existingItem->cost_price ?? 0;
                $log->restocked_at = date('Y-m-d H:i:s');
                $log->save(false);               

      
                Yii::$app->session->setFlash('success', 'Item restocked successfully.');
                return $this->redirect(['index']);
            } else {
                Yii::$app->session->setFlash('error', 'Failed to restock item.');
            }
    }

    return $this->render('restock', [
        'model' => $model,
    ]);
}


}
