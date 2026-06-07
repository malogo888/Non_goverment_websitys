<?php

namespace backend\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * AssistanceProvided Model
 */
class AssistanceProvided extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%assistance_provided}}';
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
            [['beneficiary_id', 'assistance_category_id'], 'required'],
            [['beneficiary_id', 'organization_id', 'assistance_category_id', 'quantity', 'created_by'], 'integer'],
            [['amount'], 'number'],
            [['provision_date'], 'safe'],
            [['description', 'notes'], 'string'],
            [['unit', 'receipt_reference'], 'string', 'max' => 100],
            [['delivery_method'], 'in', 'range' => ['cash', 'voucher', 'goods', 'service', 'other']],
            [['status'], 'in', 'range' => ['pending', 'delivered', 'received', 'acknowledged']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'beneficiary_id' => 'Beneficiary',
            'assistance_category_id' => 'Assistance Type',
            'amount' => 'Amount',
            'quantity' => 'Quantity',
            'unit' => 'Unit',
            'provision_date' => 'Provision Date',
            'delivery_method' => 'Delivery Method',
            'status' => 'Status',
        ];
    }

    // Relationships
    public function getBeneficiary()
    {
        return $this->hasOne(Beneficiary::class, ['id' => 'beneficiary_id']);
    }

    public function getAssistanceCategory()
    {
        return $this->hasOne(AssistanceCategory::class, ['id' => 'assistance_category_id']);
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
