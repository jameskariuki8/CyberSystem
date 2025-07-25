<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "stock".
 *
 * @property int $id
 * @property string $item_name
 * @property string|null $category
 * @property int $quantity
 * @property float|null $cost_price
 * @property float|null $selling_price
 * @property string|null $added_date
 *
 * @property StockSales[] $stockSales
 */
class Stock extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'stock';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['category', 'cost_price', 'selling_price'], 'default', 'value' => null],
            [['item_name', 'quantity', 'description'], 'required'],
            [['quantity'], 'integer'],
            [['cost_price', 'selling_price'], 'number'],
            [['added_date'], 'safe'],
            [['description'], 'string'], // new rule
            [['item_name'], 'string', 'max' => 100],
            [['category'], 'string', 'max' => 50],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'item_name' => 'Item Name',
            'category' => 'Category',
            'quantity' => 'Quantity',
            'cost_price' => 'Cost Price',
            'selling_price' => 'Selling Price',
            'added_date' => 'Added Date',
            'description' => 'Description', // new label
        ];
    }


    public function beforeSave($insert)
    {
        if ($insert) {
            $this->added_date = date('Y-m-d H:i:s'); // Automatically insert current datetime
        }

        return parent::beforeSave($insert);
    }

    /**
     * Gets query for [[StockSales]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStockSales()
    {
        return $this->hasMany(StockSales::class, ['stock_id' => 'id']);
    }

    
}
