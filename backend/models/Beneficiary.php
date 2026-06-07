<?php

namespace backend\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * Beneficiary Model
 */
class Beneficiary extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%beneficiary}}';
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
            [['first_name', 'last_name'], 'required'],
            [['first_name', 'last_name', 'middle_name', 'email', 'phone', 'emergency_contact', 'emergency_phone', 'occupation'], 'string', 'max' => 255],
            [['address'], 'string'],
            [['family_size'], 'integer', 'min' => 1],
            [['date_of_birth', 'registration_date'], 'safe'],
            [['email'], 'email'],
            [['gender'], 'in', 'range' => ['male', 'female', 'other']],
            [['marital_status'], 'in', 'range' => ['single', 'married', 'divorced', 'widowed', 'other']],
            [['education_level'], 'in', 'range' => ['none', 'primary', 'secondary', 'tertiary']],
            [['status'], 'in', 'range' => ['active', 'inactive', 'archived']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'first_name' => 'First Name',
            'last_name' => 'Last Name',
            'middle_name' => 'Middle Name',
            'date_of_birth' => 'Date of Birth',
            'gender' => 'Gender',
            'email' => 'Email',
            'phone' => 'Phone',
            'address' => 'Address',
            'family_size' => 'Family Size',
            'occupation' => 'Occupation',
            'marital_status' => 'Marital Status',
            'education_level' => 'Education Level',
            'status' => 'Status',
            'registration_date' => 'Registration Date',
        ];
    }

    // Relationships
    public function getOrganization()
    {
        return $this->hasOne(Organization::class, ['id' => 'organization_id']);
    }

    public function getAssessments()
    {
        return $this->hasMany(PovertyAssessment::class, ['beneficiary_id' => 'id']);
    }

    public function getLatestAssessment()
    {
        return $this->hasOne(PovertyAssessment::class, ['beneficiary_id' => 'id'])->orderBy(['assessment_date' => SORT_DESC]);
    }

    public function getAssistanceProvided()
    {
        return $this->hasMany(AssistanceProvided::class, ['beneficiary_id' => 'id']);
    }

    public function getFamilyMembers()
    {
        return $this->hasMany(FamilyMember::class, ['beneficiary_id' => 'id']);
    }

    public function getFollowUps()
    {
        return $this->hasMany(BeneficiaryFollowUp::class, ['beneficiary_id' => 'id']);
    }

    public function getCreatedByUser()
    {
        return $this->hasOne('common\models\User', ['id' => 'created_by']);
    }

    public function getUpdatedByUser()
    {
        return $this->hasOne('common\models\User', ['id' => 'updated_by']);
    }

    public function getFullName()
    {
        return trim($this->first_name . ' ' . $this->middle_name . ' ' . $this->last_name);
    }
}
