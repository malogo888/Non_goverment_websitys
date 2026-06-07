<?php

namespace backend\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * Organization Model
 */
class Organization extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%organization}}';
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
            [['name'], 'required'],
            [['name', 'email', 'phone', 'address', 'registration_number', 'website'], 'string', 'max' => 255],
            [['description'], 'string'],
            [['established_date'], 'safe'],
            [['status'], 'in', 'range' => ['active', 'inactive']],
            [['email'], 'email'],
        ];
    }

    // Relationships
    public function getBeneficiaries()
    {
        return $this->hasMany(Beneficiary::class, ['organization_id' => 'id']);
    }

    public function getUsers()
    {
        return $this->hasMany('common\models\User', ['organization_id' => 'id']);
    }

    public function getAssessments()
    {
        return $this->hasMany(PovertyAssessment::class, ['organization_id' => 'id']);
    }

    public function getAssistanceProvided()
    {
        return $this->hasMany(AssistanceProvided::class, ['organization_id' => 'id']);
    }

    public function getFollowUps()
    {
        return $this->hasMany(BeneficiaryFollowUp::class, ['organization_id' => 'id']);
    }
}
