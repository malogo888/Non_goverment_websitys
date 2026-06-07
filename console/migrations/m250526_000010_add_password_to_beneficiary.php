<?php

use yii\db\Migration;

/**
 * Handles adding password_hash to beneficiary table
 */
class m250526_000010_add_password_to_beneficiary extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $tableSchema = $this->db->getTableSchema('{{%beneficiary}}');
        
        // Add password_hash if not already present
        if (!$tableSchema || !$tableSchema->getColumn('password_hash')) {
            $this->addColumn('{{%beneficiary}}', 'password_hash', $this->string(255)->null());
        }
        
        // Add access_token for persistent login (use shorter length for unique key)
        if (!$tableSchema || !$tableSchema->getColumn('access_token')) {
            $this->addColumn('{{%beneficiary}}', 'access_token', $this->string(100)->unique()->null());
        }

        // Add last_login tracking
        if (!$tableSchema || !$tableSchema->getColumn('last_login')) {
            $this->addColumn('{{%beneficiary}}', 'last_login', $this->dateTime()->null());
        }
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $tableSchema = $this->db->getTableSchema('{{%beneficiary}}');
        
        if ($tableSchema && $tableSchema->getColumn('password_hash')) {
            $this->dropColumn('{{%beneficiary}}', 'password_hash');
        }
        
        if ($tableSchema && $tableSchema->getColumn('access_token')) {
            $this->dropColumn('{{%beneficiary}}', 'access_token');
        }
        
        if ($tableSchema && $tableSchema->getColumn('last_login')) {
            $this->dropColumn('{{%beneficiary}}', 'last_login');
        }
    }
}
