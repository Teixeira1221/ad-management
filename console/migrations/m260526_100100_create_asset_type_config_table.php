<?php

use yii\db\Migration;

/**
 * Creates the `asset_type_config` table.
 */
class m260526_100100_create_asset_type_config_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';

        $this->createTable('{{%asset_type_config}}', [
            'id'               => $this->bigPrimaryKey()->unsigned(),
            'campaign_type'    => $this->string(10)->notNull(),
            'asset_label'      => $this->string(100)->notNull(),
            'required_width'   => $this->smallInteger()->unsigned()->notNull(),
            'required_height'  => $this->smallInteger()->unsigned()->notNull(),
            'max_file_size_kb' => $this->integer()->unsigned()->notNull()->defaultValue(2048),
            'allowed_mimes'    => $this->json()->null(),
            'is_required'      => $this->tinyInteger(1)->notNull()->defaultValue(1),
            'is_active'        => $this->tinyInteger(1)->notNull()->defaultValue(1),
            'sort_order'       => $this->smallInteger()->notNull()->defaultValue(0),
            'created_at'       => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at'       => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP')->append('ON UPDATE CURRENT_TIMESTAMP'),
        ], $tableOptions);

        $this->createIndex('idx-asset_type_config-campaign_type', '{{%asset_type_config}}', 'campaign_type');
        $this->createIndex('idx-asset_type_config-is_active', '{{%asset_type_config}}', 'is_active');
        $this->createIndex('idx-asset_type_config-sort_order', '{{%asset_type_config}}', 'sort_order');
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%asset_type_config}}');
    }
}
