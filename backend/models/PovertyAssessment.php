<?php

namespace backend\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * PovertyAssessment Model
 */
class PovertyAssessment extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%poverty_assessment}}';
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
            [['beneficiary_id'], 'required'],
            [['beneficiary_id', 'organization_id', 'poverty_level_id', 'vulnerability_score', 'created_by', 'approved_by'], 'integer'],
            [['monthly_income', 'annual_income'], 'number'],
            [['assessment_date', 'reassessment_date'], 'safe'],
            [['notes', 'income_source'], 'string'],
            [['housing_type'], 'in', 'range' => ['own', 'rent', 'shared', 'temporary', 'homeless']],
            [['housing_condition'], 'in', 'range' => ['good', 'fair', 'poor', 'critical']],
            [['water_access'], 'in', 'range' => ['piped', 'well', 'surface', 'other', 'none']],
            [['food_security'], 'in', 'range' => ['secure', 'moderate', 'severe']],
            [['status'], 'in', 'range' => ['draft', 'submitted', 'approved', 'rejected']],
            [['has_utilities', 'sanitation_access', 'education_access', 'healthcare_access'], 'boolean'],
        ];
    }

    // Relationships
    public function getBeneficiary()
    {
        return $this->hasOne(Beneficiary::class, ['id' => 'beneficiary_id']);
    }

    public function getPovertyLevel()
    {
        return $this->hasOne(PovertyLevel::class, ['id' => 'poverty_level_id']);
    }

    public function getOrganization()
    {
        return $this->hasOne(Organization::class, ['id' => 'organization_id']);
    }

    public function getCreatedByUser()
    {
        return $this->hasOne('common\models\User', ['id' => 'created_by']);
    }

    public function getApprovedByUser()
    {
        return $this->hasOne('common\models\User', ['id' => 'approved_by']);
    }
}
