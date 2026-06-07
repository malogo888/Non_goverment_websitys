<?php

namespace backend\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * AssistanceCategory Model
 */
class AssistanceCategory extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%assistance_category}}';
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
            [['name'], 'unique'],
            [['name', 'icon', 'color'], 'string', 'max' => 255],
            [['description'], 'string'],
            [['budget'], 'number'],
            [['active'], 'boolean'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Category Name',
            'description' => 'Description',
            'icon' => 'Icon',
            'color' => 'Color',
            'budget' => 'Budget Allocated',
            'active' => 'Active',
        ];
    }

    // Relationships
    public function getAssistanceProvided()
    {
        return $this->hasMany(AssistanceProvided::class, ['assistance_category_id' => 'id']);
    }
}
