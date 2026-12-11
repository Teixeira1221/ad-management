<?php

use yii\db\Migration;

/**
 * Creates the `campaign_assets` table.
 */
class m260526_100600_create_campaign_assets_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';

        $this->createTable('{{%campaign_assets}}', [
            'id'                   => $this->bigPrimaryKey()->unsigned(),
            'campaign_id'          => $this->bigInteger()->unsigned()->notNull(),
            'asset_type_config_id' => $this->bigInteger()->unsigned()->notNull(),
            'file_path'            => $this->string(500)->notNull(),
            'original_filename'    => $this->string(255)->notNull(),
            'mime_type'            => $this->string(100)->notNull(),
            'file_size'            => $this->integer()->unsigned()->notNull(),
            'width'                => $this->smallInteger()->unsigned()->notNull(),
            'height'               => $this->smallInteger()->unsigned()->notNull(),
            'target_url'           => $this->string(2048)->null(),
            'utm_parameters'       => $this->json()->null(),
            'reused_from_asset_id' => $this->bigInteger()->unsigned()->null(),
            'sort_order'           => $this->smallInteger()->notNull()->defaultValue(0),
            'created_at'           => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ], $tableOptions);

        $this->addForeignKey(
            'fk-campaign_assets-campaign_id',
            '{{%campaign_assets}}',
            'campaign_id',
            '{{%campaigns}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-campaign_assets-asset_type_config_id',
            '{{%campaign_assets}}',
            'asset_type_config_id',
            '{{%asset_type_config}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-campaign_assets-reused_from_asset_id',
            '{{%campaign_assets}}',
            'reused_from_asset_id',
            '{{%campaign_assets}}',
            'id',
            'SET NULL',
            'CASCADE'
        );

        $this->createIndex('idx-campaign_assets-campaign_id', '{{%campaign_assets}}', 'campaign_id');
        $this->createIndex('idx-campaign_assets-asset_type_config_id', '{{%campaign_assets}}', 'asset_type_config_id');
        $this->createIndex('idx-campaign_assets-reused_from_asset_id', '{{%campaign_assets}}', 'reused_from_asset_id');
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-campaign_assets-reused_from_asset_id', '{{%campaign_assets}}');
        $this->dropForeignKey('fk-campaign_assets-asset_type_config_id', '{{%campaign_assets}}');
        $this->dropForeignKey('fk-campaign_assets-campaign_id', '{{%campaign_assets}}');
        $this->dropTable('{{%campaign_assets}}');
    }
}
