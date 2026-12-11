<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "notifications".
 *
 * @property int $id
 * @property int $user_id
 * @property int|null $campaign_id
 * @property string|null $type
 * @property string|null $subject
 * @property string|null $message
 * @property string|null $sent_at
 * @property string|null $read_at
 * @property string|null $created_at
 *
 * @property Campaigns $campaign
 * @property Users $user
 */
class Notifications extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'notifications';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['campaign_id', 'type', 'subject', 'message', 'sent_at', 'read_at'], 'default', 'value' => null],
            [['user_id'], 'required'],
            [['user_id', 'campaign_id'], 'integer'],
            [['message'], 'string'],
            [['sent_at', 'read_at', 'created_at'], 'safe'],
            [['type'], 'string', 'max' => 50],
            [['subject'], 'string', 'max' => 255],
            [['campaign_id'], 'exist', 'skipOnError' => true, 'targetClass' => Campaigns::class, 'targetAttribute' => ['campaign_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'campaign_id' => 'Campaign ID',
            'type' => 'Type',
            'subject' => 'Subject',
            'message' => 'Message',
            'sent_at' => 'Sent At',
            'read_at' => 'Read At',
            'created_at' => 'Created At',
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
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(Users::class, ['id' => 'user_id']);
    }

}
