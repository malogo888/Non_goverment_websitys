<?php

use yii\db\Migration;

/**
 * Creates family_member table
 */
class m250524_000008_create_family_member_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%family_member}}', [
            'id' => $this->primaryKey(),
            'beneficiary_id' => $this->integer()->notNull(),
            'first_name' => $this->string(100)->notNull(),
            'last_name' => $this->string(100)->notNull(),
            'date_of_birth' => $this->date(),
            'gender' => $this->string(50),
            'relationship' => $this->string(50),
            'occupation' => $this->string(100),
            'education_level' => $this->string(50),
            'monthly_income' => $this->decimal(10, 2),
            'health_condition' => $this->text(),
            'is_dependent' => $this->boolean()->defaultValue(false),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        $this->addForeignKey('fk-member-beneficiary', '{{%family_member}}', 'beneficiary_id', '{{%beneficiary}}', 'id', 'CASCADE', 'CASCADE');
        $this->createIndex('idx-member-beneficiary', '{{%family_member}}', 'beneficiary_id');
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-member-beneficiary', '{{%family_member}}');
        $this->dropTable('{{%family_member}}');
    }
}
