<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model backend\models\Poverty */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Poverty Records', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>

<div class="poverty-view">

    <div class="record-header">
        <h1><i class="fas fa-user-shield"></i> <?= Html::encode($this->title) ?></h1>
        <div class="info-badge">
            <i class="fas fa-calendar-alt"></i> Record #<?= $model->id ?>
        </div>
    </div>

    <!-- Personal Information -->
    <div class="detail-card">
        <div class="detail-card-header">
            <i class="fas fa-id-card"></i> Personal Information
        </div>
        <div class="detail-card-body">
            <div class="detail-row">
                <div class="detail-label">Name:</div>
                <div class="detail-value"><strong><?= Html::encode($model->name) ?></strong></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Email:</div>
                <div class="detail-value">
                    <?= Html::a($model->email, 'mailto:' . $model->email, ['target' => '_blank']) ?>
                </div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Phone:</div>
                <div class="detail-value">
                    <?= Html::a($model->phone, 'tel:' . $model->phone) ?>
                </div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Address:</div>
                <div class="detail-value"><?= Html::encode($model->address) ?></div>
            </div>
        </div>
    </div>

    <!-- Family & Income Information -->
    <div class="detail-card">
        <div class="detail-card-header">
            <i class="fas fa-chart-bar"></i> Family & Income Information
        </div>
        <div class="detail-card-body">
            <div class="detail-row">
                <div class="detail-label">Family Size:</div>
                <div class="detail-value"><?= $model->family_size ?> members</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Monthly Income:</div>
                <div class="detail-value"><strong>$<?= number_format($model->monthly_income, 2) ?></strong></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Poverty Level:</div>
                <div class="detail-value">
                    <span class="badge badge-<?= $model->poverty_level ?>">
                        <?= $model->getPovertyLevelLabel() ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Assistance & Status -->
    <div class="detail-card">
        <div class="detail-card-header">
            <i class="fas fa-hands-helping"></i> Assistance & Status
        </div>
        <div class="detail-card-body">
            <div class="detail-row">
                <div class="detail-label">Assistance Type:</div>
                <div class="detail-value"><?= $model->getAssistanceTypeLabel() ?></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Status:</div>
                <div class="detail-value">
                    <span class="badge badge-<?= $model->status ?>">
                        <?= $model->getStatusLabel() ?>
                    </span>
                </div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Description:</div>
                <div class="detail-value"><?= Html::encode($model->description) ?></div>
            </div>
        </div>
    </div>

    <!-- Audit Information -->
    <div class="detail-card">
        <div class="detail-card-header">
            <i class="fas fa-history"></i> Record Information
        </div>
        <div class="detail-card-body">
            <div class="detail-row">
                <div class="detail-label">Created:</div>
                <div class="detail-value"><?= date('F j, Y \a\t H:i', $model->created_at) ?></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Last Updated:</div>
                <div class="detail-value"><?= date('F j, Y \a\t H:i', $model->updated_at) ?></div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="action-buttons">
        <?= Html::a('<i class="fas fa-edit"></i> Edit Record', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('<i class="fas fa-trash"></i> Delete Record', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this record?',
                'method' => 'post',
            ],
        ]) ?>
        <?= Html::a('<i class="fas fa-arrow-left"></i> Back to List', ['index'], ['class' => 'btn btn-secondary']) ?>
    </div>

</div>

