<?php

namespace backend\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "poverty".
 *
 * @property integer $id
 * @property string $name Family/Individual Name
 * @property string $email Email Address
 * @property string $phone Phone Number
 * @property string $address Residential Address
 * @property integer $family_size Family Size
 * @property double $monthly_income Monthly Income
 * @property string $poverty_level Poverty Level (Extreme, Moderate, Mild)
 * @property string $assistance_type Type of Assistance Needed
 * @property string $description Description of Situation
 * @property string $status Record Status
 * @property integer $created_at Created Timestamp
 * @property integer $updated_at Updated Timestamp
 * @property integer $created_by User ID who created
 * @property integer $updated_by User ID who updated
 */
class Poverty extends ActiveRecord
{
    const STATUS_ACTIVE = 'active';
    const STATUS_INACTIVE = 'inactive';
    const STATUS_PROCESSED = 'processed';

    const POVERTY_LEVEL_EXTREME = 'extreme';
    const POVERTY_LEVEL_MODERATE = 'moderate';
    const POVERTY_LEVEL_MILD = 'mild';

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'poverty';
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name', 'email', 'phone', 'address', 'family_size', 'monthly_income', 'poverty_level', 'assistance_type'], 'required'],
            [['family_size', 'created_by', 'updated_by'], 'integer'],
            [['monthly_income'], 'number'],
            [['description'], 'string'],
            [['name', 'email', 'address'], 'string', 'max' => 255],
            [['phone'], 'string', 'max' => 20],
            [['email'], 'email'],
            [['poverty_level'], 'in', 'range' => [self::POVERTY_LEVEL_EXTREME, self::POVERTY_LEVEL_MODERATE, self::POVERTY_LEVEL_MILD]],
            [['status'], 'in', 'range' => [self::STATUS_ACTIVE, self::STATUS_INACTIVE, self::STATUS_PROCESSED]],
            [['assistance_type'], 'string', 'max' => 100],
            [['phone'], 'match', 'pattern' => '/^[0-9\-\+\s]+$/', 'message' => 'Phone number can only contain digits, hyphens, plus signs and spaces.'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'email' => 'Email',
            'phone' => 'Phone',
            'address' => 'Address',
            'family_size' => 'Family Size',
            'monthly_income' => 'Monthly Income',
            'poverty_level' => 'Poverty Level',
            'assistance_type' => 'Assistance Type',
            'description' => 'Description',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
        ];
    }

    /**
     * Get poverty level labels
     */
    public static function getPovertyLevels()
    {
        return [
            self::POVERTY_LEVEL_EXTREME => 'Extreme Poverty',
            self::POVERTY_LEVEL_MODERATE => 'Moderate Poverty',
            self::POVERTY_LEVEL_MILD => 'Mild Poverty',
        ];
    }

    /**
     * Get assistance types
     */
    public static function getAssistanceTypes()
    {
        return [
            'food' => 'Food Assistance',
            'medical' => 'Medical Assistance',
            'education' => 'Education Support',
            'housing' => 'Housing Support',
            'financial' => 'Financial Assistance',
            'vocational' => 'Vocational Training',
        ];
    }

    /**
     * Get status labels
     */
    public static function getStatuses()
    {
        return [
            self::STATUS_ACTIVE => 'Active',
            self::STATUS_INACTIVE => 'Inactive',
            self::STATUS_PROCESSED => 'Processed',
        ];
    }

    /**
     * Get poverty level label
     */
    public function getPovertyLevelLabel()
    {
        $levels = self::getPovertyLevels();
        return $levels[$this->poverty_level] ?? $this->poverty_level;
    }

    /**
     * Get assistance type label
     */
    public function getAssistanceTypeLabel()
    {
        $types = self::getAssistanceTypes();
        return $types[$this->assistance_type] ?? $this->assistance_type;
    }

    /**
     * Get status label
     */
    public function getStatusLabel()
    {
        $statuses = self::getStatuses();
        return $statuses[$this->status] ?? $this->status;
    }

    /**
     * Calculate if person is in poverty based on income and family size
     */
    public function calculatePovertyLevel()
    {
        // Poverty line example: $1.90 per day per person (World Bank standard)
        $daily_poverty_line = 1.90;
        $monthly_poverty_line = $daily_poverty_line * 30 * $this->family_size;

        if ($this->monthly_income < $monthly_poverty_line * 0.5) {
            $this->poverty_level = self::POVERTY_LEVEL_EXTREME;
        } elseif ($this->monthly_income < $monthly_poverty_line) {
            $this->poverty_level = self::POVERTY_LEVEL_MODERATE;
        } else {
            $this->poverty_level = self::POVERTY_LEVEL_MILD;
        }
    }
}
