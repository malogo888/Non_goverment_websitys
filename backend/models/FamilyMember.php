<?php

namespace backend\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * FamilyMember Model
 */
class FamilyMember extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%family_member}}';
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
            [['beneficiary_id', 'first_name', 'last_name'], 'required'],
            [['first_name', 'last_name', 'occupation', 'relationship'], 'string', 'max' => 100],
            [['date_of_birth'], 'safe'],
            [['gender'], 'in', 'range' => ['male', 'female', 'other']],
            [['education_level'], 'in', 'range' => ['none', 'primary', 'secondary', 'tertiary']],
            [['monthly_income'], 'number'],
            [['health_condition'], 'string'],
            [['is_dependent'], 'boolean'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'beneficiary_id' => 'Beneficiary',
            'first_name' => 'First Name',
            'last_name' => 'Last Name',
            'date_of_birth' => 'Date of Birth',
            'gender' => 'Gender',
            'relationship' => 'Relationship',
            'occupation' => 'Occupation',
            'education_level' => 'Education Level',
            'monthly_income' => 'Monthly Income',
            'is_dependent' => 'Dependent',
        ];
    }

    // Relationships
    public function getBeneficiary()
    {
        return $this->hasOne(Beneficiary::class, ['id' => 'beneficiary_id']);
    }

    public function getFullName()
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }
}
