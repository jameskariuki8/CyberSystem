<?php

namespace app\models;

use Yii;
use app\models\Employees;
/**
 * This is the model class for table "expenses".
 *
 * @property int $id
 * @property string $expense_type
 * @property float $amount
 * @property string|null $description
 * @property string $date
 * @property int|null $added_by
 * @property int|null $approved_by
 * @property string|null $status
 * @property string|null $created_at
 * @property Employees $employee 
 * @property int|null $employee_id 
 */
class Expenses extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'expenses';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['description'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 'pending'],
            [['expense_type', 'amount'], 'required'],
            [['amount'], 'number'],
            [['status'], 'string'],
            [['created_at'], 'safe'],
             [['employee_id'], 'integer'],
            [['expense_type','description'], 'string', 'max' => 100],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'employee_id' => 'Employee',
            'expense_type' => 'Expense Type',
            'amount' => 'Amount',
            'description' => 'Description',
            'status' => 'Status',
            'created_at' => 'Created At',
        ];
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert) {
                $this->created_at = date('Y-m-d H:i:s'); // or use Yii::$app->formatter->asDatetime(time())
            }
            return true;
        }
        return false;
    }
    public function getEmployee()
    {
        return $this->hasOne(Employees::class, ['id' => 'employee_id']);
    }


    /**
     * column status ENUM value labels
     * @return string[]
     */
    public static function optsStatus()
    {
        return [
            self::STATUS_PENDING => 'pending',
            self::STATUS_APPROVED => 'approved',
            self::STATUS_REJECTED => 'rejected',
        ];
    }

    /**
     * @return string
     */
    public function displayStatus()
    {
        return self::optsStatus()[$this->status];
    }

    /**
     * @return bool
     */
    public function isStatusPending()
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function setStatusToPending()
    {
        $this->status = self::STATUS_PENDING;
    }

    /**
     * @return bool
     */
    public function isStatusApproved()
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function setStatusToApproved()
    {
        $this->status = self::STATUS_APPROVED;
    }

    /**
     * @return bool
     */
    public function isStatusRejected()
    {
        return $this->status === self::STATUS_REJECTED;
    }

    public function setStatusToRejected()
    {
        $this->status = self::STATUS_REJECTED;
    }
    // public static function getTotalExpenses()
    // {
    //     return self::find()->sum('amount');
    // }

    public static function getTotalExpenses()
    {
        return self::find()
            ->where(['status' => self::STATUS_APPROVED])
            ->sum('amount');
    }


    //new
    public static function getMonthlyExpenses($startDate, $endDate = null)
    {
        $query = self::find()->where(['status' => self::STATUS_APPROVED]);

        if ($endDate === null) {
            $query->andWhere(['>=', 'created_at', $startDate]);
        } else {
            $query->andWhere(['between', 'created_at', $startDate, $endDate]);
        }

        return $query->sum('amount');
    }

    
}
