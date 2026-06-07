<?php

use yii\db\Migration;

/**
 * Updates user table with organization_id
 */
class m250524_000009_update_user_table extends Migration
{
    public function safeUp()
    {
        // Check if columns exist before adding
        $table = \Yii::$app->db->getTableSchema('{{%user}}');
        
        if (!$table->getColumn('organization_id')) {
            $this->addColumn('{{%user}}', 'organization_id', $this->integer());
        }
        if (!$table->getColumn('phone')) {
            $this->addColumn('{{%user}}', 'phone', $this->string(20));
        }
        if (!$table->getColumn('department')) {
            $this->addColumn('{{%user}}', 'department', $this->string(100));
        }
        if (!$table->getColumn('role')) {
            $this->addColumn('{{%user}}', 'role', $this->string(50)->defaultValue('staff'));
        }

        // Add foreign key if not exists
        try {
            $this->addForeignKey('fk-user-organization', '{{%user}}', 'organization_id', 'organization', 'id', 'SET NULL', 'CASCADE');
        } catch (\Exception $e) {
            // FK might already exist
        }
        
        $this->createIndex('idx-user-organization', '{{%user}}', 'organization_id');
        $this->createIndex('idx-user-role', '{{%user}}', 'role');
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-user-organization', '{{%user}}');
        $this->dropColumn('{{%user}}', 'organization_id');
        $this->dropColumn('{{%user}}', 'phone');
        $this->dropColumn('{{%user}}', 'department');
        $this->dropColumn('{{%user}}', 'role');
    }
}
