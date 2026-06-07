<?php

namespace backend\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * BeneficiaryFollowUp Model
 */
class BeneficiaryFollowUp extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%beneficiary_follow_up}}';
    }

    public function behaviors()
    {
        return [
            TimestampBehavior::class,
        ];
    }

    public function rules()
    {
        return [
            [['beneficiary_id', 'follow_up_date'], 'required'],
            [['beneficiary_id', 'organization_id', 'created_by'], 'integer'],
            [['follow_up_date', 'next_follow_up_date'], 'safe'],
            [['notes', 'improvement_observed'], 'string'],
            [['contact_method'], 'string', 'max' => 100],
            [['follow_up_type'], 'in', 'range' => ['call', 'visit', 'meeting', 'email', 'other']],
            [['status'], 'in', 'range' => ['planned', 'completed', 'pending', 'cancelled']],
            [['priority'], 'in', 'range' => ['low', 'medium', 'high']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'beneficiary_id' => 'Beneficiary',
            'follow_up_date' => 'Follow-up Date',
            'follow_up_type' => 'Type',
            'notes' => 'Notes',
            'status' => 'Status',
            'priority' => 'Priority',
        ];
    }

    // Relationships
    public function getBeneficiary()
    {
        return $this->hasOne(Beneficiary::class, ['id' => 'beneficiary_id']);
    }

    public function getOrganization()
    {
        return $this->hasOne(Organization::class, ['id' => 'organization_id']);
    }

    public function getCreatedByUser()
    {
        return $this->hasOne('common\models\User', ['id' => 'created_by']);
    }
}
