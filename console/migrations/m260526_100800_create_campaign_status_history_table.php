<?php

use yii\db\Migration;

/**
 * Creates the `campaign_status_history` table.
 */
class m260526_100800_create_campaign_status_history_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';

        $this->createTable('{{%campaign_status_history}}', [
            'id'          => $this->bigPrimaryKey()->unsigned(),
            'campaign_id' => $this->bigInteger()->unsigned()->notNull(),
            'changed_by'  => $this->bigInteger()->unsigned()->notNull(),
            'from_status' => $this->string(30)->null(),
            'to_status'   => $this->string(30)->notNull(),
            'note'        => $this->text()->null(),
            'created_at'  => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ], $tableOptions);

        $this->addForeignKey(
            'fk-campaign_status_history-campaign_id',
            '{{%campaign_status_history}}',
            'campaign_id',
            '{{%campaigns}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-campaign_status_history-changed_by',
            '{{%campaign_status_history}}',
            'changed_by',
            '{{%users}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->createIndex('idx-campaign_status_history-campaign_id', '{{%campaign_status_history}}', 'campaign_id');
        $this->createIndex('idx-campaign_status_history-changed_by', '{{%campaign_status_history}}', 'changed_by');
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-campaign_status_history-changed_by', '{{%campaign_status_history}}');
        $this->dropForeignKey('fk-campaign_status_history-campaign_id', '{{%campaign_status_history}}');
        $this->dropTable('{{%campaign_status_history}}');
    }
}
