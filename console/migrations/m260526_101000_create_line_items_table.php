<?php

use yii\db\Migration;

/**
 * Creates the `line_items` table (Phase 2 - GAM integration).
 */
class m260526_101000_create_line_items_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';

        $this->createTable('{{%line_items}}', [
            'id'               => $this->bigPrimaryKey()->unsigned(),
            'campaign_id'      => $this->bigInteger()->unsigned()->notNull(),
            'name'             => $this->string(255)->notNull(),
            'gam_line_item_id' => $this->string(100)->null(),
            'status'           => $this->string(20)->notNull()->defaultValue('pending'),
            'error_message'    => $this->text()->null(),
            'synced_at'        => $this->timestamp()->null(),
            'created_at'       => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at'       => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP')->append('ON UPDATE CURRENT_TIMESTAMP'),
        ], $tableOptions);

        $this->addForeignKey(
            'fk-line_items-campaign_id',
            '{{%line_items}}',
            'campaign_id',
            '{{%campaigns}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->createIndex('idx-line_items-campaign_id', '{{%line_items}}', 'campaign_id');
        $this->createIndex('idx-line_items-status', '{{%line_items}}', 'status');
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-line_items-campaign_id', '{{%line_items}}');
        $this->dropTable('{{%line_items}}');
    }
}
