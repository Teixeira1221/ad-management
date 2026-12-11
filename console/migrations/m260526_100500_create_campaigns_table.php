<?php

use yii\db\Migration;

/**
 * Creates the `campaigns` table.
 */
class m260526_100500_create_campaigns_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';

        $this->createTable('{{%campaigns}}', [
            'id'              => $this->bigPrimaryKey()->unsigned(),
            'company_id'      => $this->bigInteger()->unsigned()->notNull(),
            'created_by'      => $this->bigInteger()->unsigned()->notNull(),
            'campaign_code'   => $this->string(50)->notNull()->unique(),
            'name'            => $this->string(255)->notNull(),
            'campaign_type'   => $this->string(10)->notNull(),
            'advertiser'      => $this->string(255)->notNull(),
            'brand'           => $this->string(255)->notNull(),
            'start_date'      => $this->date()->notNull(),
            'end_date'        => $this->date()->notNull(),
            'status'          => $this->string(30)->notNull()->defaultValue('draft'),
            'admin_notes'     => $this->text()->null(),
            'is_duplicate_of' => $this->bigInteger()->unsigned()->null(),
            'created_at'      => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at'      => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP')->append('ON UPDATE CURRENT_TIMESTAMP'),
        ], $tableOptions);

        $this->addForeignKey(
            'fk-campaigns-company_id',
            '{{%campaigns}}',
            'company_id',
            '{{%companies}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-campaigns-created_by',
            '{{%campaigns}}',
            'created_by',
            '{{%users}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-campaigns-is_duplicate_of',
            '{{%campaigns}}',
            'is_duplicate_of',
            '{{%campaigns}}',
            'id',
            'SET NULL',
            'CASCADE'
        );

        $this->createIndex('idx-campaigns-company_id', '{{%campaigns}}', 'company_id');
        $this->createIndex('idx-campaigns-created_by', '{{%campaigns}}', 'created_by');
        $this->createIndex('idx-campaigns-status', '{{%campaigns}}', 'status');
        $this->createIndex('idx-campaigns-campaign_type', '{{%campaigns}}', 'campaign_type');
        $this->createIndex('idx-campaigns-start_date', '{{%campaigns}}', 'start_date');
        $this->createIndex('idx-campaigns-end_date', '{{%campaigns}}', 'end_date');
        $this->createIndex('idx-campaigns-is_duplicate_of', '{{%campaigns}}', 'is_duplicate_of');
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-campaigns-is_duplicate_of', '{{%campaigns}}');
        $this->dropForeignKey('fk-campaigns-created_by', '{{%campaigns}}');
        $this->dropForeignKey('fk-campaigns-company_id', '{{%campaigns}}');
        $this->dropTable('{{%campaigns}}');
    }
}
