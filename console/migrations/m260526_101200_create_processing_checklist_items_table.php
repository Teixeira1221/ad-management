<?php

use yii\db\Migration;

/**
 * Creates the `processing_checklist_items` table.
 */
class m260526_101200_create_processing_checklist_items_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';

        $this->createTable('{{%processing_checklist_items}}', [
            'id'          => $this->bigPrimaryKey()->unsigned(),
            'campaign_id' => $this->bigInteger()->unsigned()->notNull(),
            'label'       => $this->string(255)->notNull(),
            'is_checked'  => $this->tinyInteger(1)->notNull()->defaultValue(0),
            'checked_by'  => $this->bigInteger()->unsigned()->null(),
            'checked_at'  => $this->timestamp()->null(),
            'sort_order'  => $this->smallInteger()->notNull()->defaultValue(0),
            'created_at'  => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ], $tableOptions);

        $this->addForeignKey(
            'fk-processing_checklist_items-campaign_id',
            '{{%processing_checklist_items}}',
            'campaign_id',
            '{{%campaigns}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-processing_checklist_items-checked_by',
            '{{%processing_checklist_items}}',
            'checked_by',
            '{{%users}}',
            'id',
            'SET NULL',
            'CASCADE'
        );

        $this->createIndex('idx-processing_checklist_items-campaign_id', '{{%processing_checklist_items}}', 'campaign_id');
        $this->createIndex('idx-processing_checklist_items-checked_by', '{{%processing_checklist_items}}', 'checked_by');
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-processing_checklist_items-checked_by', '{{%processing_checklist_items}}');
        $this->dropForeignKey('fk-processing_checklist_items-campaign_id', '{{%processing_checklist_items}}');
        $this->dropTable('{{%processing_checklist_items}}');
    }
}
