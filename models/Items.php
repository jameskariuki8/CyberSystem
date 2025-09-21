<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "items".
 *
 * @property int $item_id
 * @property string $item_name
 * @property string|null $description
 * @property int $quantity
 */
class Items extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'items';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['item_name'], 'required'],
            [['description'], 'string'],
            [['quantity'], 'integer'],
            [['item_name'], 'string', 'max' => 100],
            [['quantity'], 'default', 'value' => 0],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'item_id' => 'Item ID',
            'item_name' => 'Item Name',
            'description' => 'Description',
            'quantity' => 'Quantity',
        ];
    }
}