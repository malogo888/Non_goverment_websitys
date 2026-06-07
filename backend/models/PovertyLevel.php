<?php

namespace backend\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * PovertyLevel Model
 */
class PovertyLevel extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%poverty_level}}';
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
            [['name', 'code'], 'required'],
            [['name', 'code'], 'unique'],
            [['name', 'code', 'color', 'icon'], 'string', 'max' => 255],
            [['description'], 'string'],
            [['min_income_threshold', 'max_income_threshold'], 'number'],
            [['priority_level'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'code' => 'Code',
            'description' => 'Description',
            'color' => 'Color',
            'icon' => 'Icon',
            'min_income_threshold' => 'Min Income',
            'max_income_threshold' => 'Max Income',
            'priority_level' => 'Priority Level',
        ];
    }

    // Relationships
    public function getAssessments()
    {
        return $this->hasMany(PovertyAssessment::class, ['poverty_level_id' => 'id']);
    }
}
