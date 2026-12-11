<?php

use yii\db\Migration;

/**
 * Creates the `notifications` table.
 */
class m260526_100900_create_notifications_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';

        $this->createTable('{{%notifications}}', [
            'id'          => $this->bigPrimaryKey()->unsigned(),
            'user_id'     => $this->bigInteger()->unsigned()->notNull(),
            'campaign_id' => $this->bigInteger()->unsigned()->null(),
            'type'        => $this->string(50)->notNull(),
            'title'       => $this->string(255)->notNull(),
            'message'     => $this->text()->notNull(),
            'is_read'     => $this->tinyInteger(1)->notNull()->defaultValue(0),
            'created_at'  => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ], $tableOptions);

        $this->addForeignKey(
            'fk-notifications-user_id',
            '{{%notifications}}',
            'user_id',
            '{{%users}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-notifications-campaign_id',
            '{{%notifications}}',
            'campaign_id',
            '{{%campaigns}}',
            'id',
            'SET NULL',
            'CASCADE'
        );

        $this->createIndex('idx-notifications-user_id', '{{%notifications}}', 'user_id');
        $this->createIndex('idx-notifications-campaign_id', '{{%notifications}}', 'campaign_id');
        $this->createIndex('idx-notifications-is_read', '{{%notifications}}', 'is_read');
        $this->createIndex('idx-notifications-type', '{{%notifications}}', 'type');
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-notifications-campaign_id', '{{%notifications}}');
        $this->dropForeignKey('fk-notifications-user_id', '{{%notifications}}');
        $this->dropTable('{{%notifications}}');
    }
}
