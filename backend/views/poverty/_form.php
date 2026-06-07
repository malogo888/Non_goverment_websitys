<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use backend\models\Poverty;

/* @var $this yii\web\View */
/* @var $model backend\models\Poverty */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="poverty-form">

    <?php $form = ActiveForm::begin(['options' => ['class' => 'form']]); ?>

    <!-- Personal Information Section -->
    <div class="form-section">
        <h3 class="form-section-title"><i class="fas fa-user"></i> Personal Information</h3>
        
        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'name', ['options' => ['class' => 'form-group']])
                    ->textInput(['maxlength' => true, 'class' => 'form-control', 'placeholder' => 'Full Name'])
                    ->label('Full Name <span class="text-danger">*</span>', ['encode' => false]) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'email', ['options' => ['class' => 'form-group']])
                    ->textInput(['maxlength' => true, 'type' => 'email', 'class' => 'form-control', 'placeholder' => 'Email Address'])
                    ->label('Email Address <span class="text-danger">*</span>', ['encode' => false]) ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'phone', ['options' => ['class' => 'form-group']])
                    ->textInput(['maxlength' => true, 'class' => 'form-control', 'placeholder' => '+1 (555) 000-0000'])
                    ->label('Phone Number <span class="text-danger">*</span>', ['encode' => false]) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'family_size', ['options' => ['class' => 'form-group']])
                    ->input('number', ['min' => 1, 'max' => 20, 'class' => 'form-control'])
                    ->label('Family Size <span class="text-danger">*</span>', ['encode' => false]) ?>
            </div>
        </div>

        <?= $form->field($model, 'address', ['options' => ['class' => 'form-group']])
            ->textInput(['maxlength' => true, 'class' => 'form-control', 'placeholder' => 'Residential Address'])
            ->label('Address <span class="text-danger">*</span>', ['encode' => false]) ?>
    </div>

    <!-- Financial Information Section -->
    <div class="form-section">
        <h3 class="form-section-title"><i class="fas fa-money-bill-wave"></i> Financial Information</h3>
        
        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'monthly_income', ['options' => ['class' => 'form-group']])
                    ->input('number', ['step' => '0.01', 'min' => 0, 'class' => 'form-control', 'placeholder' => '0.00'])
                    ->label('Monthly Income (USD) <span class="text-danger">*</span>', ['encode' => false])
                    ->hint('Enter the monthly household income in US dollars') ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'poverty_level', ['options' => ['class' => 'form-group']])
                    ->dropDownList(Poverty::getPovertyLevels(), ['prompt' => '-- Select Poverty Level --', 'class' => 'form-select'])
                    ->label('Poverty Level <span class="text-danger">*</span>', ['encode' => false])
                    ->hint('Will be auto-calculated if left empty') ?>
            </div>
        </div>
    </div>

    <!-- Assistance Information Section -->
    <div class="form-section">
        <h3 class="form-section-title"><i class="fas fa-hands-helping"></i> Assistance Information</h3>
        
        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'assistance_type', ['options' => ['class' => 'form-group']])
                    ->dropDownList(Poverty::getAssistanceTypes(), ['prompt' => '-- Select Assistance Type --', 'class' => 'form-select'])
                    ->label('Type of Assistance Needed <span class="text-danger">*</span>', ['encode' => false]) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'status', ['options' => ['class' => 'form-group']])
                    ->dropDownList(Poverty::getStatuses(), ['class' => 'form-select'])
                    ->label('Status <span class="text-danger">*</span>', ['encode' => false]) ?>
            </div>
        </div>

        <?= $form->field($model, 'description', ['options' => ['class' => 'form-group']])
            ->textarea(['rows' => 6, 'class' => 'form-control', 'placeholder' => 'Describe the situation and circumstances...'])
            ->label('Situation Description')
            ->hint('Provide detailed information about the beneficiary\'s situation') ?>
    </div>

    <!-- Form Actions -->
    <div class="form-actions">
        <?= Html::submitButton(
            $model->isNewRecord ? '<i class="fas fa-save"></i> Create Record' : '<i class="fas fa-check"></i> Update Record',
            ['class' => 'btn btn-submit', 'encode' => false]
        ) ?>
        <?= Html::a('<i class="fas fa-times"></i> Cancel', ['index'], ['class' => 'btn btn-cancel', 'encode' => false]) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

