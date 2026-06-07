<?php

use yii\db\Migration;

/**
 * Creates organization table
 */
class m250524_000001_create_organization_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%organization}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(255)->notNull(),
            'description' => $this->text(),
            'email' => $this->string(255),
            'phone' => $this->string(20),
            'address' => $this->string(255),
            'registration_number' => $this->string(100),
            'established_date' => $this->date(),
            'website' => $this->string(255),
            'status' => $this->string(50)->defaultValue('active'),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        $this->createIndex('idx-org-status', '{{%organization}}', 'status');
    }

    public function safeDown()
    {
        $this->dropTable('{{%organization}}');
    }
}
