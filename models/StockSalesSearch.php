<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\StockSales;

/**
 * StockSalesSearch represents the model behind the search form of `app\models\StockSales`.
 */
class StockSalesSearch extends StockSales
{
    public $cost_price;
    public $item_name; 
    public $stock_name; // To allow searching by stock_name from related Stock table
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'stock_id', 'quantity_sold'], 'integer'],
            [['selling_date','item_name','description','payment_mode','cost_price','transaction_code'], 'safe'],//include item name here
            [['employee_id'],'string'],
            [['selling_price','total_price','profit'], 'number'],

        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

   
    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     * @param string|null $formName Form name to be used into `->load()` method.
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = StockSales::find();
        $query->joinWith(['stock']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'selling_date' => SORT_DESC
                ]
            ],
        ]);

        $dataProvider->sort->attributes['item_name'] = [
            'asc' => ['stock.item_name' => SORT_ASC],
            'desc' => ['stock.item_name' => SORT_DESC],
        ];

        $dataProvider->sort->attributes['cost_price'] = [
            'asc' => ['stock.cost_price' => SORT_ASC],
            'desc' => ['stock.cost_price' => SORT_DESC],
        ];


        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'stock_sales.id' => $this->id,
            'stock_id' => $this->stock_id,
            'quantity_sold' => $this->quantity_sold,
            'quantity_sold' => $this->quantity_sold,
            'selling_price' => $this->selling_price,
            'employee_id' => $this->employee_id,
            'selling_date' => $this->selling_date,
           


        ]);

        // Filter by virtual attributes
        $query->andFilterWhere(['like', 'stock.item_name', $this->item_name]);
        $query->andFilterWhere(['like', 'stock.description', $this->description]);
        $query->andFilterWhere(['like', 'stock_sales.payment_mode', $this->payment_mode]);   
        $query->andFilterWhere(['like', 'stock.cost_price', $this->cost_price]);
        $query->andFilterWhere(['like', 'stock_sales.profit', $this->profit]);
        $query->andFilterWhere(['like', 'stock_sales.transaction_code', $this->transaction_code]);

       
     
        

        if ($this->total_price) {
            $query->andHaving(['total_price' => $this->total_price]);
        }

        return $dataProvider;
    }
}
