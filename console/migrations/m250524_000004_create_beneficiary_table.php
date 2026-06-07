<?php

use yii\db\Migration;

/**
 * Creates beneficiary table
 */
class m250524_000004_create_beneficiary_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%beneficiary}}', [
            'id' => $this->primaryKey(),
            'organization_id' => $this->integer(),
            'first_name' => $this->string(100)->notNull(),
            'last_name' => $this->string(100)->notNull(),
            'middle_name' => $this->string(100),
            'date_of_birth' => $this->date(),
            'gender' => $this->string(50),
            'national_id' => $this->string(50)->unique(),
            'email' => $this->string(255),
            'phone' => $this->string(20),
            'emergency_contact' => $this->string(255),
            'emergency_phone' => $this->string(20),
            'address' => $this->text(),
            'city' => $this->string(100),
            'province' => $this->string(100),
            'postal_code' => $this->string(20),
            'family_size' => $this->integer(),
            'occupation' => $this->string(100),
            'marital_status' => $this->string(50),
            'education_level' => $this->string(50),
            'status' => $this->string(50)->defaultValue('active'),
            'registration_date' => $this->date(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
        ]);

        $this->addForeignKey('fk-beneficiary-organization', '{{%beneficiary}}', 'organization_id', '{{%organization}}', 'id', 'SET NULL', 'CASCADE');
        $this->createIndex('idx-beneficiary-status', '{{%beneficiary}}', 'status');
        $this->createIndex('idx-beneficiary-created-at', '{{%beneficiary}}', 'created_at');
        $this->createIndex('idx-beneficiary-organization', '{{%beneficiary}}', 'organization_id');
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-beneficiary-organization', '{{%beneficiary}}');
        $this->dropTable('{{%beneficiary}}');
    }
}
