<?php

use yii\db\Migration;

/**
 * Creates the `audit_log` table.
 */
class m260526_101100_create_audit_log_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';

        $this->createTable('{{%audit_log}}', [
            'id'          => $this->bigPrimaryKey()->unsigned(),
            'user_id'     => $this->bigInteger()->unsigned()->null(),
            'action'      => $this->string(100)->notNull(),
            'entity_type' => $this->string(50)->notNull(),
            'entity_id'   => $this->bigInteger()->unsigned()->notNull(),
            'old_values'  => $this->json()->null(),
            'new_values'  => $this->json()->null(),
            'ip_address'  => $this->string(45)->null(),
            'user_agent'  => $this->string(500)->null(),
            'created_at'  => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ], $tableOptions);

        $this->addForeignKey(
            'fk-audit_log-user_id',
            '{{%audit_log}}',
            'user_id',
            '{{%users}}',
            'id',
            'SET NULL',
            'CASCADE'
        );

        $this->createIndex('idx-audit_log-user_id', '{{%audit_log}}', 'user_id');
        $this->createIndex('idx-audit_log-entity_type', '{{%audit_log}}', 'entity_type');
        $this->createIndex('idx-audit_log-entity_id', '{{%audit_log}}', 'entity_id');
        $this->createIndex('idx-audit_log-action', '{{%audit_log}}', 'action');
        $this->createIndex('idx-audit_log-created_at', '{{%audit_log}}', 'created_at');
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-audit_log-user_id', '{{%audit_log}}');
        $this->dropTable('{{%audit_log}}');
    }
}
