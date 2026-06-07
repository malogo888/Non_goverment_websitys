<?php

use yii\db\Migration;

/**
 * Class m250528_000001_add_missing_foreign_keys
 * Adds missing foreign key constraints with safety checks.
 */
class m250528_000001_add_missing_foreign_keys extends Migration
{
    public function safeUp()
    {
        $fks = [
            ['name' => 'fk-beneficiary-organization', 'table' => 'beneficiary', 'column' => 'organization_id', 'refTable' => 'organization', 'refColumn' => 'id', 'onDelete' => 'SET NULL', 'onUpdate' => 'CASCADE'],
            ['name' => 'fk-beneficiary-created_by', 'table' => 'beneficiary', 'column' => 'created_by', 'refTable' => 'user', 'refColumn' => 'id', 'onDelete' => 'SET NULL', 'onUpdate' => 'CASCADE'],
            ['name' => 'fk-beneficiary-updated_by', 'table' => 'beneficiary', 'column' => 'updated_by', 'refTable' => 'user', 'refColumn' => 'id', 'onDelete' => 'SET NULL', 'onUpdate' => 'CASCADE'],

            ['name' => 'fk-assessment-beneficiary', 'table' => 'poverty_assessment', 'column' => 'beneficiary_id', 'refTable' => 'beneficiary', 'refColumn' => 'id', 'onDelete' => 'CASCADE', 'onUpdate' => 'CASCADE'],
            ['name' => 'fk-assessment-poverty-level', 'table' => 'poverty_assessment', 'column' => 'poverty_level_id', 'refTable' => 'poverty_level', 'refColumn' => 'id', 'onDelete' => 'SET NULL', 'onUpdate' => 'CASCADE'],
            ['name' => 'fk-assessment-organization', 'table' => 'poverty_assessment', 'column' => 'organization_id', 'refTable' => 'organization', 'refColumn' => 'id', 'onDelete' => 'SET NULL', 'onUpdate' => 'CASCADE'],
            ['name' => 'fk-assessment-created_by', 'table' => 'poverty_assessment', 'column' => 'created_by', 'refTable' => 'user', 'refColumn' => 'id', 'onDelete' => 'SET NULL', 'onUpdate' => 'CASCADE'],
            ['name' => 'fk-assessment-approved_by', 'table' => 'poverty_assessment', 'column' => 'approved_by', 'refTable' => 'user', 'refColumn' => 'id', 'onDelete' => 'SET NULL', 'onUpdate' => 'CASCADE'],

            ['name' => 'fk-assistance-beneficiary', 'table' => 'assistance_provided', 'column' => 'beneficiary_id', 'refTable' => 'beneficiary', 'refColumn' => 'id', 'onDelete' => 'CASCADE', 'onUpdate' => 'CASCADE'],
            ['name' => 'fk-assistance-category', 'table' => 'assistance_provided', 'column' => 'assistance_category_id', 'refTable' => 'assistance_category', 'refColumn' => 'id', 'onDelete' => 'RESTRICT', 'onUpdate' => 'CASCADE'],
            ['name' => 'fk-assistance-organization', 'table' => 'assistance_provided', 'column' => 'organization_id', 'refTable' => 'organization', 'refColumn' => 'id', 'onDelete' => 'SET NULL', 'onUpdate' => 'CASCADE'],
            ['name' => 'fk-assistance-created_by', 'table' => 'assistance_provided', 'column' => 'created_by', 'refTable' => 'user', 'refColumn' => 'id', 'onDelete' => 'SET NULL', 'onUpdate' => 'CASCADE'],

            ['name' => 'fk-member-beneficiary', 'table' => 'family_member', 'column' => 'beneficiary_id', 'refTable' => 'beneficiary', 'refColumn' => 'id', 'onDelete' => 'CASCADE', 'onUpdate' => 'CASCADE'],

            ['name' => 'fk-followup-beneficiary', 'table' => 'beneficiary_follow_up', 'column' => 'beneficiary_id', 'refTable' => 'beneficiary', 'refColumn' => 'id', 'onDelete' => 'CASCADE', 'onUpdate' => 'CASCADE'],
            ['name' => 'fk-followup-organization', 'table' => 'beneficiary_follow_up', 'column' => 'organization_id', 'refTable' => 'organization', 'refColumn' => 'id', 'onDelete' => 'SET NULL', 'onUpdate' => 'CASCADE'],
            ['name' => 'fk-followup-created_by', 'table' => 'beneficiary_follow_up', 'column' => 'created_by', 'refTable' => 'user', 'refColumn' => 'id', 'onDelete' => 'SET NULL', 'onUpdate' => 'CASCADE'],

            ['name' => 'fk-user-organization', 'table' => 'user', 'column' => 'organization_id', 'refTable' => 'organization', 'refColumn' => 'id', 'onDelete' => 'SET NULL', 'onUpdate' => 'CASCADE'],
        ];

        foreach ($fks as $fk) {
            // Check whether the constraint already exists
            $checkSql = "SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_NAME = :name AND CONSTRAINT_SCHEMA = DATABASE()";
            $exists = (int) $this->db->createCommand($checkSql, [':name' => $fk['name']])->queryScalar();

            if ($exists === 0) {
                // Add foreign key using raw SQL to avoid duplicate-name exceptions
                $sql = sprintf("ALTER TABLE `%s` ADD CONSTRAINT `%s` FOREIGN KEY (`%s`) REFERENCES `%s`(`%s`) ON DELETE %s ON UPDATE %s;",
                    $fk['table'], $fk['name'], $fk['column'], $fk['refTable'], $fk['refColumn'], $fk['onDelete'], $fk['onUpdate']
                );

                try {
                    $this->execute($sql);
                } catch (\Exception $e) {
                    // ignore individual failures to keep migration resilient
                    echo "Warning: failed to add FK {$fk['name']}: " . $e->getMessage() . "\n";
                }
            }
        }
    }

    public function safeDown()
    {
        $names = [
            'fk-user-organization',
            'fk-followup-created_by','fk-followup-organization','fk-followup-beneficiary',
            'fk-member-beneficiary',
            'fk-assistance-created_by','fk-assistance-organization','fk-assistance-category','fk-assistance-beneficiary',
            'fk-assessment-approved_by','fk-assessment-created_by','fk-assessment-organization','fk-assessment-poverty-level','fk-assessment-beneficiary',
            'fk-beneficiary-updated_by','fk-beneficiary-created_by','fk-beneficiary-organization'
        ];

        foreach ($names as $name) {
            $checkSql = "SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_NAME = :name AND CONSTRAINT_SCHEMA = DATABASE()";
            $exists = (int) $this->db->createCommand($checkSql, [':name' => $name])->queryScalar();
            if ($exists > 0) {
                // Find the table that holds this constraint
                $tableSql = "SELECT TABLE_NAME FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_NAME = :name AND CONSTRAINT_SCHEMA = DATABASE() LIMIT 1";
                $table = $this->db->createCommand($tableSql, [':name' => $name])->queryScalar();
                if ($table) {
                    try {
                        $this->execute(sprintf("ALTER TABLE `%s` DROP FOREIGN KEY `%s`;", $table, $name));
                    } catch (\Exception $e) {
                        echo "Warning: failed to drop FK $name: " . $e->getMessage() . "\n";
                    }
                }
            }
        }
    }
}
