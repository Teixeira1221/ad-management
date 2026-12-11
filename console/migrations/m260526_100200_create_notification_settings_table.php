<?php

use yii\db\Migration;

/**
 * Creates the `notification_settings` table.
 */
class m260526_100200_create_notification_settings_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';

        $this->createTable('{{%notification_settings}}', [
            'id'                => $this->bigPrimaryKey()->unsigned(),
            'notification_type' => $this->string(100)->notNull()->unique(),
            'is_client_enabled' => $this->tinyInteger(1)->notNull()->defaultValue(1),
            'is_admin_enabled'  => $this->tinyInteger(1)->notNull()->defaultValue(1),
            'admin_recipients'  => $this->json()->null(),
            'slack_enabled'     => $this->tinyInteger(1)->notNull()->defaultValue(0),
            'teams_enabled'     => $this->tinyInteger(1)->notNull()->defaultValue(0),
            'created_at'        => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at'        => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP')->append('ON UPDATE CURRENT_TIMESTAMP'),
        ], $tableOptions);
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%notification_settings}}');
    }
}
