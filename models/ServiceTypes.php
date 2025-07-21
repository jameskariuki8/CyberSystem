<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "service_types".
 *
 * @property int $id
 * @property string $name
 * @property float|null $default_price
 */
class ServiceTypes extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'service_types';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['default_price'], 'default', 'value' => null],
            [['name'], 'required'],
            [['default_price'], 'number'],
            [['name'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'default_price' => 'Default Price',
        ];
    }

}
