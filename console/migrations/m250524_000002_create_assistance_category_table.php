<?php

use yii\db\Migration;

/**
 * Creates assistance_category table
 */
class m250524_000002_create_assistance_category_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%assistance_category}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(100)->notNull()->unique(),
            'description' => $this->text(),
            'icon' => $this->string(50),
            'color' => $this->string(7),
            'budget' => $this->decimal(12, 2),
            'active' => $this->boolean()->defaultValue(true),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        $this->createIndex('idx-assistance-active', '{{%assistance_category}}', 'active');
    }

    public function safeDown()
    {
        $this->dropTable('{{%assistance_category}}');
    }
}
