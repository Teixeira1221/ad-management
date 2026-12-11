<?php

namespace common\models;

use yii\db\ActiveRecord;

/**
 * AuditLog model.
 *
 * @property int $id
 * @property int|null $user_id
 * @property string $action
 * @property string $entity_type
 * @property int $entity_id
 * @property array|null $old_values
 * @property array|null $new_values
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property string $created_at
 *
 * @property User|null $user
 */
class AuditLog extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%audit_log}}';
    }

    public function rules(): array
    {
        return [
            [['action', 'entity_type', 'entity_id'], 'required'],
            [['user_id', 'entity_id'], 'integer'],
            [['action'], 'string', 'max' => 100],
            [['entity_type'], 'string', 'max' => 50],
            [['old_values', 'new_values'], 'safe'],
            [['ip_address'], 'string', 'max' => 45],
            [['user_agent'], 'string', 'max' => 500],
            [['user_id'], 'exist', 'targetClass' => User::class, 'targetAttribute' => 'id'],
        ];
    }

    public function getUser(): \yii\db\ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}
