<?php

use yii\db\Migration;

/**
 * Creates poverty_level table
 */
class m250524_000003_create_poverty_level_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%poverty_level}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(50)->notNull()->unique(),
            'code' => $this->string(20)->notNull()->unique(),
            'description' => $this->text(),
            'color' => $this->string(7),
            'icon' => $this->string(50),
            'min_income_threshold' => $this->decimal(10, 2),
            'max_income_threshold' => $this->decimal(10, 2),
            'priority_level' => $this->integer()->defaultValue(0),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        $this->createIndex('idx-poverty-level-code', '{{%poverty_level}}', 'code');
    }

    public function safeDown()
    {
        $this->dropTable('{{%poverty_level}}');
    }
}
