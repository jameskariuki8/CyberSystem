<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "stock_restock_log".
 *
 * @property int $id
 * @property int $stock_id
 * @property int $quantity
 * @property float $cost_price
 * @property int|null $restocked_by
 * @property string $restocked_at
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
            [['restocked_by'], 'default', 'value' => null],
            [['stock_id', 'quantity', 'cost_price', 'restocked_at'], 'required'],
            [['stock_id', 'quantity', 'restocked_by'], 'integer'],
            [['cost_price'], 'number'],
            [['restocked_at'], 'safe'],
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
            'quantity' => 'Quantity',
            'cost_price' => 'Cost Price',
            'restocked_by' => 'Restocked By',
            'restocked_at' => 'Restocked At',
        ];
    }

}
