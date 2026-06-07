<?php

use yii\helpers\Html;
use yii\helpers\Url;
use backend\models\Poverty;

/* @var yii\web\View $this */

$this->title = 'Admin Dashboard';
$recordCount = Poverty::find()->count();
$averageIncome = Poverty::find()->average('monthly_income') ?? 0;
$averageFamilySize = Poverty::find()->average('family_size') ?? 0;
$extremeCount = Poverty::find()->where(['poverty_level' => 'extreme'])->count();
$moderateCount = Poverty::find()->where(['poverty_level' => 'moderate'])->count();
$mildCount = Poverty::find()->where(['poverty_level' => 'mild'])->count();
$recentRecords = Poverty::find()->orderBy(['created_at' => SORT_DESC])->limit(3)->all();
?>

<div class="dashboard-home">
    <div class="dashboard-hero">
        <div class="hero-copy">
            <div class="hero-tag">Admin Dashboard</div>
            <h1>Welcome to the NGO Admin Panel</h1>
            <p>Track beneficiary records, manage assessments, and access the backend toolkit with clean, modern navigation.</p>
        </div>
        <div class="hero-summary">
            <div class="hero-summary-card hero-summary-card--primary">
                <div class="hero-summary-icon"><i class="fas fa-users"></i></div>
                <div>
                    <div class="hero-summary-label">Total Records</div>
                    <div class="hero-summary-value"><?= number_format($recordCount) ?></div>
                </div>
            </div>
            <div class="hero-summary-card hero-summary-card--accent">
                <div class="hero-summary-icon"><i class="fas fa-wallet"></i></div>
                <div>
                    <div class="hero-summary-label">Avg. Income</div>
                    <div class="hero-summary-value">$<?= number_format($averageIncome, 2) ?></div>
                </div>
            </div>
            <div class="hero-summary-card hero-summary-card--success">
                <div class="hero-summary-icon"><i class="fas fa-home"></i></div>
                <div>
                    <div class="hero-summary-label">Avg. Family</div>
                    <div class="hero-summary-value"><?= round($averageFamilySize, 1) ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="action-grid">
        <?= Html::a('<div><i class="fas fa-plus-circle"></i>Add New Record</div><span>Register a beneficiary quickly</span>', Url::to(['poverty/create']), ['class' => 'action-tile', 'encode' => false]) ?>
        <?= Html::a('<div><i class="fas fa-chart-bar"></i>View Reports</div><span>Analyze poverty trends</span>', Url::to(['poverty/statistics']), ['class' => 'action-tile', 'encode' => false]) ?>
        <?= Html::a('<div><i class="fas fa-list"></i>Manage Records</div><span>Open the full list of cases</span>', Url::to(['poverty/index']), ['class' => 'action-tile', 'encode' => false]) ?>
        <?= Html::a('<div><i class="fas fa-cog"></i>System Settings</div><span>Access configuration tools</span>', Url::to(['site/index']), ['class' => 'action-tile', 'encode' => false]) ?>
    </div>

    <div class="stats-panel">
        <div class="stats-cards">
            <div class="stats-card stats-card--danger">
                <div class="stats-card-label">Extreme Poverty</div>
                <div class="stats-card-value"><?= $extremeCount ?></div>
            </div>
            <div class="stats-card stats-card--warning">
                <div class="stats-card-label">Moderate Poverty</div>
                <div class="stats-card-value"><?= $moderateCount ?></div>
            </div>
            <div class="stats-card stats-card--info">
                <div class="stats-card-label">Mild Poverty</div>
                <div class="stats-card-value"><?= $mildCount ?></div>
            </div>
        </div>

        <div class="overview-grid">
            <div class="overview-card">
                <div class="overview-card-header">
                    <h3>Poverty Level Distribution</h3>
                    <p>Urgency breakdown across recorded cases.</p>
                </div>
                <div class="overview-card-body">
                    <div class="stat-row"><span>Extreme</span><span><?= $extremeCount ?></span></div>
                    <div class="stat-row"><span>Moderate</span><span><?= $moderateCount ?></span></div>
                    <div class="stat-row"><span>Mild</span><span><?= $mildCount ?></span></div>
                </div>
            </div>

            <div class="overview-card overview-card--secondary">
                <div class="overview-card-header">
                    <h3>Recent Beneficiary Records</h3>
                    <p>Latest entries added to the system.</p>
                </div>
                <div class="overview-card-body recent-list">
                    <?php if (empty($recentRecords)): ?>
                        <div class="recent-empty">No records found yet.</div>
                    <?php endif; ?>
                    <?php foreach ($recentRecords as $record): ?>
                        <div class="recent-item">
                            <div class="recent-item-title"><?= Html::encode($record->name) ?></div>
                            <div class="recent-item-meta"><?= Html::encode($record->poverty_level) ?> · $<?= number_format($record->monthly_income, 2) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
