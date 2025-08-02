<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "services".
 *
 * @property int $id
 * @property string $service_name
 * @property float $price
 * @property string|null $service_date
 * @property int|null $employee_id
 *
 * @property Employees $employee
 */
class Services extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'services';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['employee_id'], 'default', 'value' => null],
            [['service_name', 'price','description'], 'required'],
            [['price'], 'number'],
            [['service_date','description'], 'safe'],
            [['employee_id'], 'integer'],
            [['service_name'], 'string', 'max' => 100],
            [['employee_id'], 'exist', 'skipOnError' => true, 'targetClass' => Employees::class, 'targetAttribute' => ['employee_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'service_name' => 'Service Name',
            'description'=>' Describe service',
            'price' => 'Price',
            'service_date' => 'Service Date',
            'employee_id' => 'Served by',
        ];
    }

    public function beforeSave($insert)
    {
        if ($insert) {
            $this->service_date = date('Y-m-d H:i:s'); // current timestamp
        }
        return parent::beforeSave($insert);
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

}
