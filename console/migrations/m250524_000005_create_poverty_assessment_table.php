<?php

use yii\db\Migration;

/**
 * Creates poverty_assessment table
 */
class m250524_000005_create_poverty_assessment_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%poverty_assessment}}', [
            'id' => $this->primaryKey(),
            'beneficiary_id' => $this->integer()->notNull(),
            'organization_id' => $this->integer(),
            'poverty_level_id' => $this->integer(),
            'monthly_income' => $this->decimal(10, 2),
            'annual_income' => $this->decimal(12, 2),
            'income_source' => $this->text(),
            'housing_type' => $this->string(50),
            'housing_condition' => $this->string(50),
            'has_utilities' => $this->boolean(),
            'sanitation_access' => $this->boolean(),
            'water_access' => $this->string(50),
            'education_access' => $this->boolean(),
            'healthcare_access' => $this->boolean(),
            'food_security' => $this->string(50)->defaultValue('moderate'),
            'vulnerability_score' => $this->integer(),
            'notes' => $this->text(),
            'assessment_date' => $this->date(),
            'reassessment_date' => $this->date(),
            'status' => $this->string(50)->defaultValue('submitted'),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'created_by' => $this->integer(),
            'approved_by' => $this->integer(),
        ]);

        $this->addForeignKey('fk-assessment-beneficiary', '{{%poverty_assessment}}', 'beneficiary_id', '{{%beneficiary}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk-assessment-poverty-level', '{{%poverty_assessment}}', 'poverty_level_id', '{{%poverty_level}}', 'id', 'SET NULL', 'CASCADE');
        $this->addForeignKey('fk-assessment-organization', '{{%poverty_assessment}}', 'organization_id', '{{%organization}}', 'id', 'SET NULL', 'CASCADE');
        $this->createIndex('idx-assessment-beneficiary', '{{%poverty_assessment}}', 'beneficiary_id');
        $this->createIndex('idx-assessment-status', '{{%poverty_assessment}}', 'status');
        $this->createIndex('idx-assessment-date', '{{%poverty_assessment}}', 'assessment_date');
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-assessment-beneficiary', '{{%poverty_assessment}}');
        $this->dropForeignKey('fk-assessment-poverty-level', '{{%poverty_assessment}}');
        $this->dropForeignKey('fk-assessment-organization', '{{%poverty_assessment}}');
        $this->dropTable('{{%poverty_assessment}}');
    }
}
