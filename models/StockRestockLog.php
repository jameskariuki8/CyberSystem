<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "stock_restock_log".
 *
 * @property int $id
 * @property int $stock_id
 * @property int $quantity_restocked
 * @property float|null $restock_price
 * @property string|null $restocked_at
 *
 * @property Stock $stock
 */
class StockRestockLog extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'stock_restock_log';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['restock_price'], 'default', 'value' => null],
            [['stock_id', 'quantity_restocked'], 'required'],
            [['stock_id', 'quantity_restocked'], 'integer'],
            [['restock_price'], 'number'],
            [['restocked_at'], 'safe'],
            [['stock_id'], 'exist', 'skipOnError' => true, 'targetClass' => Stock::class, 'targetAttribute' => ['stock_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'stock_id' => 'Stock ID',
            'quantity_restocked' => 'Quantity Restocked',
            'restock_price' => 'Restock Price',
            'restocked_at' => 'Restocked At',
        ];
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

}
