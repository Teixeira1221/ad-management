<?php

use yii\db\Migration;

/**
 * Creates the `expiry_alert_settings` table.
 */
class m260526_100300_create_expiry_alert_settings_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';

        $this->createTable('{{%expiry_alert_settings}}', [
            'id'          => $this->bigPrimaryKey()->unsigned(),
            'days_before' => $this->smallInteger()->unsigned()->notNull(),
            'is_active'   => $this->tinyInteger(1)->notNull()->defaultValue(1),
            'created_at'  => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ], $tableOptions);

        $this->createIndex('idx-expiry_alert_settings-is_active', '{{%expiry_alert_settings}}', 'is_active');
        $this->createIndex('idx-expiry_alert_settings-days_before', '{{%expiry_alert_settings}}', 'days_before', true);
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%expiry_alert_settings}}');
    }
}
