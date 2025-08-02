<?php

namespace app\models;

use Yii;
use app\models\Stock;

/**
 * This is the model class for table "stock_sales".
 *
 * @property int $id
 * @property int|null $stock_id
 * @property int $quantity_sold
 * @property string|null $selling_date
 * @property int|null $employee_id
 * @property float|null $selling_price
 * @property float|null $total_price
 *
 * @property Employees $employee
 * @property Stock $stock
 */
class StockSales extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'stock_sales';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['stock_id', 'employee_id'], 'default', 'value' => null],
            [['stock_id', 'quantity_sold', 'employee_id'], 'integer'],
            [['quantity_sold','payment_mode','employee_id'], 'required'],
            
            ['transaction_code', 'required', 'when'=>function($model){
                return $model->payment_mode==='Till';
            },'whenClient'=>"function(attribute,value){
                return $('#stocksales-payment_mode').val()=='Till';
            }"],

            // Custom validation rule to disallow code if not Till
            ['transaction_code', 'validateTransactionCode'],
                     
            ['transaction_code', 'validateTransactionCodeUniqueness'],

            [['payment_mode', 'transaction_code'], 'string', 'max' => 255],
            [['selling_price', 'total_price','profit'], 'number'],
            [['selling_date','payment_mode','transaction_code','cost_price'], 'safe'],
            [['stock_id'], 'exist', 'skipOnError' => true, 'targetClass' => Stock::class, 'targetAttribute' => ['stock_id' => 'id']],
            [['employee_id'], 'exist', 'skipOnError' => true, 'targetClass' => Employees::class, 'targetAttribute' => ['employee_id' => 'id']],
        ];
    }
    /**
     * Custom validator to prevent transaction code if payment is not 'Till'
     */
    public function validateTransactionCode($attribute, $params)
    {
        if ($this->payment_mode !== 'Till' && !empty($this->$attribute) && $this->$attribute !== 'N/A') {
            $this->addError($attribute, 'Transaction code should only be entered for Till payments.');
        }
    }

    public function validateTransactionCodeUniqueness($attribute, $params)
    {
        if ($this->payment_mode === 'Till' && $this->$attribute !== 'N/A') {
            $query = self::find()
                ->where(['transaction_code' => $this->$attribute])
                ->andWhere(['payment_mode' => 'Till']); // only check Till duplicates

            if (!$this->isNewRecord) {
                $query->andWhere(['<>', 'id', $this->id]);
            }

            if ($query->exists()) {
                $this->addError($attribute, 'This transaction code already exists for another Till payment.');
            }
        }
    }

   

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [ 
            'id' => 'ID',
            'stock_id' => 'Stock Name',
            'quantity_sold' => 'Quantity Sold',
            'selling_date' => 'Selling Date',
            'employee_id' => 'Employee Name',
            'selling_price' => 'Selling Price (per unit)',
            'total_price' => 'Total Price',
            'payment_mode' => 'Payment Mode',           
            'transaction_code' => 'Transaction Code',
            

        ];
    }
    
    public function beforeSave($insert)
    {
        // the code 
        
        //Prevents overselling if the stock is not enough
        //Updates stock in real-time during sale
        //Avoids saving the sale record if stock update fails
        //Automatically sets the current date/time on sale

        if (!parent::beforeSave($insert)) {
        return false;
        }

        if ($insert) {
        // Set current datetime
        if (empty($this->selling_date)) {
            $this->selling_date = date('Y-m-d H:i:s');
        }

        // Fetch the stock item
        $stock = Stock::findOne($this->stock_id);
        if (!$stock) {
            $this->addError('stock_id', 'Selected stock item not found.');
            return false;
        }

        // Check if enough quantity
        if ($this->quantity_sold > $stock->quantity) {
            $this->addError('quantity_sold', 'Not enough stock available.');
            return false;
        }

        // Set selling price if not already set
            if (empty($this->selling_price)) {
                $this->selling_price = $stock->selling_price;
            }

        // Auto-calculate total_price
        $this->total_price = $stock->selling_price * $this->quantity_sold;

        // Deduct quantity
        $stock->quantity -= $this->quantity_sold;
        if (!$stock->save(false)) {
            $this->addError('stock_id', 'Failed to update stock quantity.');
            return false;
        }
       }

        return true;
    }

    
    /**
     * Gets query for [[Employee]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEmployee()
    {
        return $this->hasOne(Employees::class, ['id' => 'employee_id']);
    }

    /**
     * Gets query for [[Stock]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStock()
    {
        return $this->hasOne(Stock::class, ['id' => 'stock_id']);
    }
    
    public function beforeValidate()
    {
        if ($this->payment_mode === 'Cash') {
            $this->transaction_code = 'N/A'; // Automatically fill in for cash
        }

        return parent::beforeValidate();
    }

}
