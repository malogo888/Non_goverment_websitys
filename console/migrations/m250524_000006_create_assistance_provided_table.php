<?php

use yii\db\Migration;

/**
 * Creates assistance_provided table
 */
class m250524_000006_create_assistance_provided_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%assistance_provided}}', [
            'id' => $this->primaryKey(),
            'beneficiary_id' => $this->integer()->notNull(),
            'organization_id' => $this->integer(),
            'assistance_category_id' => $this->integer()->notNull(),
            'description' => $this->text(),
            'amount' => $this->decimal(10, 2),
            'quantity' => $this->integer(),
            'unit' => $this->string(50),
            'provision_date' => $this->date()->notNull(),
            'delivery_method' => $this->string(50)->defaultValue('goods'),
            'status' => $this->string(50)->defaultValue('pending'),
            'notes' => $this->text(),
            'receipt_reference' => $this->string(100),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'created_by' => $this->integer(),
        ]);

        $this->addForeignKey('fk-assistance-beneficiary', '{{%assistance_provided}}', 'beneficiary_id', '{{%beneficiary}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk-assistance-category', '{{%assistance_provided}}', 'assistance_category_id', '{{%assistance_category}}', 'id', 'RESTRICT', 'CASCADE');
        $this->addForeignKey('fk-assistance-organization', '{{%assistance_provided}}', 'organization_id', '{{%organization}}', 'id', 'SET NULL', 'CASCADE');
        $this->createIndex('idx-assistance-beneficiary', '{{%assistance_provided}}', 'beneficiary_id');
        $this->createIndex('idx-assistance-category', '{{%assistance_provided}}', 'assistance_category_id');
        $this->createIndex('idx-assistance-status', '{{%assistance_provided}}', 'status');
        $this->createIndex('idx-assistance-date', '{{%assistance_provided}}', 'provision_date');
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-assistance-beneficiary', '{{%assistance_provided}}');
        $this->dropForeignKey('fk-assistance-category', '{{%assistance_provided}}');
        $this->dropForeignKey('fk-assistance-organization', '{{%assistance_provided}}');
        $this->dropTable('{{%assistance_provided}}');
    }
}
