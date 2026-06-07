<?php

use yii\db\Migration;

/**
 * Creates beneficiary_follow_up table
 */
class m250524_000007_create_beneficiary_follow_up_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%beneficiary_follow_up}}', [
            'id' => $this->primaryKey(),
            'beneficiary_id' => $this->integer()->notNull(),
            'organization_id' => $this->integer(),
            'follow_up_date' => $this->date()->notNull(),
            'follow_up_type' => $this->string(50)->defaultValue('call'),
            'contact_method' => $this->string(100),
            'notes' => $this->text(),
            'status' => $this->string(50)->defaultValue('completed'),
            'improvement_observed' => $this->text(),
            'next_follow_up_date' => $this->date(),
            'priority' => $this->string(50)->defaultValue('medium'),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'created_by' => $this->integer(),
        ]);

        $this->addForeignKey('fk-followup-beneficiary', '{{%beneficiary_follow_up}}', 'beneficiary_id', '{{%beneficiary}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk-followup-organization', '{{%beneficiary_follow_up}}', 'organization_id', '{{%organization}}', 'id', 'SET NULL', 'CASCADE');
        $this->createIndex('idx-followup-beneficiary', '{{%beneficiary_follow_up}}', 'beneficiary_id');
        $this->createIndex('idx-followup-status', '{{%beneficiary_follow_up}}', 'status');
        $this->createIndex('idx-followup-date', '{{%beneficiary_follow_up}}', 'follow_up_date');
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-followup-beneficiary', '{{%beneficiary_follow_up}}');
        $this->dropForeignKey('fk-followup-organization', '{{%beneficiary_follow_up}}');
        $this->dropTable('{{%beneficiary_follow_up}}');
    }
}
