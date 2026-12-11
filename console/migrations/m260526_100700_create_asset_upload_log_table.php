<?php

use yii\db\Migration;

/**
 * Creates the `asset_upload_log` table.
 */
class m260526_100700_create_asset_upload_log_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';

        $this->createTable('{{%asset_upload_log}}', [
            'id'                => $this->bigPrimaryKey()->unsigned(),
            'campaign_id'       => $this->bigInteger()->unsigned()->notNull(),
            'uploaded_by'       => $this->bigInteger()->unsigned()->notNull(),
            'original_filename' => $this->string(255)->notNull(),
            'mime_type'         => $this->string(100)->null(),
            'file_size'         => $this->integer()->unsigned()->null(),
            'status'            => $this->string(20)->notNull()->defaultValue('success'),
            'error_message'     => $this->text()->null(),
            'created_at'        => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ], $tableOptions);

        $this->addForeignKey(
            'fk-asset_upload_log-campaign_id',
            '{{%asset_upload_log}}',
            'campaign_id',
            '{{%campaigns}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-asset_upload_log-uploaded_by',
            '{{%asset_upload_log}}',
            'uploaded_by',
            '{{%users}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->createIndex('idx-asset_upload_log-campaign_id', '{{%asset_upload_log}}', 'campaign_id');
        $this->createIndex('idx-asset_upload_log-uploaded_by', '{{%asset_upload_log}}', 'uploaded_by');
        $this->createIndex('idx-asset_upload_log-status', '{{%asset_upload_log}}', 'status');
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-asset_upload_log-uploaded_by', '{{%asset_upload_log}}');
        $this->dropForeignKey('fk-asset_upload_log-campaign_id', '{{%asset_upload_log}}');
        $this->dropTable('{{%asset_upload_log}}');
    }
}
