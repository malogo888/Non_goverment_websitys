<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%poverty}}`.
 */
class m250522_000000_create_poverty_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%poverty}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(255)->notNull(),
            'email' => $this->string(255)->notNull(),
            'phone' => $this->string(20)->notNull(),
            'address' => $this->string(255)->notNull(),
            'family_size' => $this->integer()->notNull(),
            'monthly_income' => $this->decimal(10, 2)->notNull(),
            'poverty_level' => $this->string(50)->defaultValue('moderate'),
            'assistance_type' => $this->string(100)->notNull(),
            'description' => $this->text(),
            'status' => $this->string(50)->defaultValue('active'),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
        ]);

        // Create indexes for better performance
        $this->createIndex('idx-poverty-poverty_level', '{{%poverty}}', 'poverty_level');
        $this->createIndex('idx-poverty-status', '{{%poverty}}', 'status');
        $this->createIndex('idx-poverty-created_at', '{{%poverty}}', 'created_at');
        $this->createIndex('idx-poverty-email', '{{%poverty}}', 'email');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%poverty}}');
    }
}
