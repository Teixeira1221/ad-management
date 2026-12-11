<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Campaigns;

/**
 * CampaignsSearch represents the model behind the search form of `app\models\Campaigns`.
 */
class CampaignsSearch extends Campaigns
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'company_id', 'created_by', 'use_single_url'], 'integer'],
            [['name', 'campaign_code', 'type', 'status', 'start_date', 'end_date', 'default_target_url', 'admin_notes', 'rejection_reason', 'gam_order_id', 'gam_order_name', 'created_at', 'updated_at'], 'safe'],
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
    public function search($params, $formName = null)
    {
        $query = Campaigns::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'company_id' => $this->company_id,
            'created_by' => $this->created_by,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'use_single_url' => $this->use_single_url,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'campaign_code', $this->campaign_code])
            ->andFilterWhere(['like', 'type', $this->type])
            ->andFilterWhere(['like', 'status', $this->status])
            ->andFilterWhere(['like', 'default_target_url', $this->default_target_url])
            ->andFilterWhere(['like', 'admin_notes', $this->admin_notes])
            ->andFilterWhere(['like', 'rejection_reason', $this->rejection_reason])
            ->andFilterWhere(['like', 'gam_order_id', $this->gam_order_id])
            ->andFilterWhere(['like', 'gam_order_name', $this->gam_order_name]);

        return $dataProvider;
    }
}
