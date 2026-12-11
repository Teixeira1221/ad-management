<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\CampaignAssets;

/**
 * CampaignAssetSearch represents the model behind the search form of `app\models\CampaignAssets`.
 */
class CampaignAssetSearch extends CampaignAssets
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'campaign_id', 'width', 'height', 'file_size'], 'integer'],
            [['asset_type', 'label', 'file_path', 'original_filename', 'mime_type', 'target_url', 'status', 'gam_creative_id', 'gam_creative_name', 'created_at', 'updated_at'], 'safe'],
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
        $query = CampaignAssets::find();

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
            'campaign_id' => $this->campaign_id,
            'width' => $this->width,
            'height' => $this->height,
            'file_size' => $this->file_size,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'asset_type', $this->asset_type])
            ->andFilterWhere(['like', 'label', $this->label])
            ->andFilterWhere(['like', 'file_path', $this->file_path])
            ->andFilterWhere(['like', 'original_filename', $this->original_filename])
            ->andFilterWhere(['like', 'mime_type', $this->mime_type])
            ->andFilterWhere(['like', 'target_url', $this->target_url])
            ->andFilterWhere(['like', 'status', $this->status])
            ->andFilterWhere(['like', 'gam_creative_id', $this->gam_creative_id])
            ->andFilterWhere(['like', 'gam_creative_name', $this->gam_creative_name]);

        return $dataProvider;
    }
}
