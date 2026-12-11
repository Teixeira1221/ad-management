<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "line_items".
 *
 * @property int $id
 * @property int $campaign_id
 * @property string|null $gam_line_item_id
 * @property string|null $name
 * @property string|null $size
 * @property string|null $start_date
 * @property string|null $end_date
 * @property string|null $status
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property Campaigns $campaign
 */
class LineItems extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const STATUS_ACTIVE = 'active';
    const STATUS_PAUSED = 'paused';
    const STATUS_COMPLETED = 'completed';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'line_items';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['gam_line_item_id', 'name', 'size', 'start_date', 'end_date', 'status'], 'default', 'value' => null],
            [['campaign_id'], 'required'],
            [['campaign_id'], 'integer'],
            [['start_date', 'end_date', 'created_at', 'updated_at'], 'safe'],
            [['status'], 'string'],
            [['gam_line_item_id'], 'string', 'max' => 100],
            [['name'], 'string', 'max' => 255],
            [['size'], 'string', 'max' => 50],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
            [['campaign_id'], 'exist', 'skipOnError' => true, 'targetClass' => Campaigns::class, 'targetAttribute' => ['campaign_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'campaign_id' => 'Campaign ID',
            'gam_line_item_id' => 'Gam Line Item ID',
            'name' => 'Name',
            'size' => 'Size',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Campaign]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCampaign()
    {
        return $this->hasOne(Campaigns::class, ['id' => 'campaign_id']);
    }


    /**
     * column status ENUM value labels
     * @return string[]
     */
    public static function optsStatus()
    {
        return [
            self::STATUS_ACTIVE => 'active',
            self::STATUS_PAUSED => 'paused',
            self::STATUS_COMPLETED => 'completed',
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
    public function isStatusActive()
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function setStatusToActive()
    {
        $this->status = self::STATUS_ACTIVE;
    }

    /**
     * @return bool
     */
    public function isStatusPaused()
    {
        return $this->status === self::STATUS_PAUSED;
    }

    public function setStatusToPaused()
    {
        $this->status = self::STATUS_PAUSED;
    }

    /**
     * @return bool
     */
    public function isStatusCompleted()
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    public function setStatusToCompleted()
    {
        $this->status = self::STATUS_COMPLETED;
    }
}
