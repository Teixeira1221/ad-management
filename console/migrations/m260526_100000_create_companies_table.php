<?php

use yii\db\Migration;

/**
 * Creates the `companies` table.
 */
class m260526_100000_create_companies_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';

        $this->createTable('{{%companies}}', [
            'id'                   => $this->bigPrimaryKey()->unsigned(),
            'name'                 => $this->string(255)->notNull(),
            'tax_id'               => $this->string(50)->null(),
            'address'              => $this->text()->null(),
            'phone'                => $this->string(20)->null(),
            'status'               => $this->string(20)->notNull()->defaultValue('pending'),
            'info_request_message' => $this->text()->null(),
            'created_at'           => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at'           => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP')->append('ON UPDATE CURRENT_TIMESTAMP'),
        ], $tableOptions);

        $this->createIndex('idx-companies-status', '{{%companies}}', 'status');
        $this->createIndex('idx-companies-name', '{{%companies}}', 'name');
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%companies}}');
    }
}
