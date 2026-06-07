<?php

use yii\helpers\Html;
use backend\models\Poverty;

/* @var $this yii\web\View */
/* @var $totalRecords integer */
/* @var $extremePoverty integer */
/* @var $moderatePoverty integer */
/* @var $mildPoverty integer */
/* @var $averageIncome float */
/* @var $averageFamilySize float */

$this->title = 'Poverty Statistics Dashboard';
$this->params['breadcrumbs'][] = ['label' => 'Poverty Records', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

?>

<div class="poverty-statistics">
    
    <div class="back-button">
        <?= Html::a('<i class="fas fa-arrow-left"></i> Back to Records', ['index'], ['class' => 'btn']) ?>
    </div>

    <div class="stats-header">
        <h1><i class="fas fa-chart-pie"></i> Poverty Statistics Dashboard</h1>
        <p>Overview of poverty records and beneficiary analysis</p>
    </div>

    <!-- Key Metrics -->
    <div class="stats-grid">
        <div class="stat-card total">
            <div class="stat-icon"><i class="fas fa-database"></i></div>
            <div class="stat-title">Total Records</div>
            <div class="stat-value"><?= $totalRecords ?></div>
            <div class="stat-percentage">All registered beneficiaries</div>
        </div>

        <div class="stat-card extreme">
            <div class="stat-icon"><i class="fas fa-exclamation-circle"></i></div>
            <div class="stat-title">Extreme Poverty</div>
            <div class="stat-value"><?= $extremePoverty ?></div>
            <div class="stat-percentage">
                <strong><?= $totalRecords > 0 ? round(($extremePoverty / $totalRecords) * 100, 1) : 0 ?>%</strong> of total
            </div>
        </div>

        <div class="stat-card moderate">
            <div class="stat-icon"><i class="fas fa-warning"></i></div>
            <div class="stat-title">Moderate Poverty</div>
            <div class="stat-value"><?= $moderatePoverty ?></div>
            <div class="stat-percentage">
                <strong><?= $totalRecords > 0 ? round(($moderatePoverty / $totalRecords) * 100, 1) : 0 ?>%</strong> of total
            </div>
        </div>

        <div class="stat-card mild">
            <div class="stat-icon"><i class="fas fa-info-circle"></i></div>
            <div class="stat-title">Mild Poverty</div>
            <div class="stat-value"><?= $mildPoverty ?></div>
            <div class="stat-percentage">
                <strong><?= $totalRecords > 0 ? round(($mildPoverty / $totalRecords) * 100, 1) : 0 ?>%</strong> of total
            </div>
        </div>
    </div>

    <!-- Financial Metrics -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon" style="color: #28a745;"><i class="fas fa-money-bill-wave"></i></div>
            <div class="stat-title">Average Monthly Income</div>
            <div class="stat-value">$<?= number_format($averageIncome, 2) ?></div>
            <div class="stat-percentage">Per household</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="color: #17a2b8;"><i class="fas fa-users"></i></div>
            <div class="stat-title">Average Family Size</div>
            <div class="stat-value"><?= round($averageFamilySize, 1) ?></div>
            <div class="stat-percentage">Members per household</div>
        </div>
    </div>

    <!-- Charts and Visualizations -->
    <div class="chart-container">
        <div class="chart-title"><i class="fas fa-chart-pie"></i> Poverty Level Distribution</div>
        
        <div class="progress-bar-container">
            <div class="progress-label">
                <span>Extreme</span>
                <span><?= $extremePoverty ?> records</span>
            </div>
            <div class="progress-bar-rail">
                <div class="progress-bar-section progress-bar-extreme" 
                     style="width: <?= $totalRecords > 0 ? ($extremePoverty / $totalRecords) * 100 : 0 ?>%;">
                    <?= $extremePoverty > 0 ? round(($extremePoverty / $totalRecords) * 100, 0) . '%' : '' ?>
                </div>
            </div>
        </div>

        <div class="progress-bar-container">
            <div class="progress-label">
                <span>Moderate</span>
                <span><?= $moderatePoverty ?> records</span>
            </div>
            <div class="progress-bar-rail">
                <div class="progress-bar-section progress-bar-moderate" 
                     style="width: <?= $totalRecords > 0 ? ($moderatePoverty / $totalRecords) * 100 : 0 ?>%;">
                    <?= $moderatePoverty > 0 ? round(($moderatePoverty / $totalRecords) * 100, 0) . '%' : '' ?>
                </div>
            </div>
        </div>

        <div class="progress-bar-container">
            <div class="progress-label">
                <span>Mild</span>
                <span><?= $mildPoverty ?> records</span>
            </div>
            <div class="progress-bar-rail">
                <div class="progress-bar-section progress-bar-mild" 
                     style="width: <?= $totalRecords > 0 ? ($mildPoverty / $totalRecords) * 100 : 0 ?>%;">
                    <?= $mildPoverty > 0 ? round(($mildPoverty / $totalRecords) * 100, 0) . '%' : '' ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary -->
    <div class="chart-container">
        <div class="chart-title"><i class="fas fa-file-alt"></i> Summary Report</div>
        <table class="table table-striped">
            <thead style="background-color: #f8f9fa;">
                <tr>
                    <th>Metric</th>
                    <th>Value</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Total Beneficiaries</strong></td>
                    <td><?= $totalRecords ?></td>
                </tr>
                <tr>
                    <td><strong>Total Family Members</strong></td>
                    <td><?= Poverty::find()->select('SUM(family_size) as total')->asArray()->one()['total'] ?? 0 ?></td>
                </tr>
                <tr>
                    <td><strong>Average Monthly Income</strong></td>
                    <td>$<?= number_format($averageIncome, 2) ?></td>
                </tr>
                <tr>
                    <td><strong>Average Family Size</strong></td>
                    <td><?= round($averageFamilySize, 2) ?> members</td>
                </tr>
                <tr>
                    <td><strong>Highest Priority Cases (Extreme Poverty)</strong></td>
                    <td><?= $extremePoverty ?> (<?= $totalRecords > 0 ? round(($extremePoverty / $totalRecords) * 100, 1) : 0 ?>%)</td>
                </tr>
                <tr>
                    <td><strong>Moderate Poverty Cases</strong></td>
                    <td><?= $moderatePoverty ?> (<?= $totalRecords > 0 ? round(($moderatePoverty / $totalRecords) * 100, 1) : 0 ?>%)</td>
                </tr>
            </tbody>
        </table>
    </div>

</div>

