<?php

use yii\db\Migration;

/**
 * Creates the `users` table.
 */
class m260526_100400_create_users_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';

        $this->createTable('{{%users}}', [
            'id'                   => $this->bigPrimaryKey()->unsigned(),
            'company_id'           => $this->bigInteger()->unsigned()->notNull(),
            'username'             => $this->string(255)->notNull()->unique(),
            'email'                => $this->string(255)->notNull()->unique(),
            'password_hash'        => $this->string(255)->notNull(),
            'auth_key'             => $this->string(32)->notNull(),
            'role'                 => $this->string(20)->notNull()->defaultValue('client'),
            'status'               => $this->smallInteger()->notNull()->defaultValue(9),
            'password_reset_token' => $this->string(255)->null()->unique(),
            'verification_token'   => $this->string(255)->null(),
            'last_login_at'        => $this->timestamp()->null(),
            'created_at'           => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at'           => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP')->append('ON UPDATE CURRENT_TIMESTAMP'),
        ], $tableOptions);

        $this->addForeignKey(
            'fk-users-company_id',
            '{{%users}}',
            'company_id',
            '{{%companies}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->createIndex('idx-users-company_id', '{{%users}}', 'company_id');
        $this->createIndex('idx-users-role', '{{%users}}', 'role');
        $this->createIndex('idx-users-status', '{{%users}}', 'status');
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-users-company_id', '{{%users}}');
        $this->dropTable('{{%users}}');
    }
}
