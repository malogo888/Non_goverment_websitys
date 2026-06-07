<?php
/** @var yii\web\View $this */
/** @var frontend\models\Beneficiary $beneficiary */
/** @var array $applications */

$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');
?>

<style>
    body {
        background: #f5f7fa;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .navbar-custom {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .navbar-custom .navbar-brand {
        font-size: 1.5rem;
        font-weight: 700;
        color: white !important;
    }

    .navbar-custom .nav-link {
        color: rgba(255, 255, 255, 0.9) !important;
    }

    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 30px 20px;
        margin-bottom: 30px;
    }

    .page-header h1 {
        margin: 0;
        font-size: 2rem;
    }

    .container-custom {
        max-width: 1000px;
        margin: 0 auto;
        padding: 0 20px 40px;
    }

    .application-card {
        background: white;
        border-radius: 10px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        border-left: 4px solid #667eea;
    }

    .application-card:hover {
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .app-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        border-bottom: 1px solid #e0e0e0;
        padding-bottom: 15px;
    }

    .app-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: #333;
    }

    .app-date {
        color: #999;
        font-size: 0.9rem;
    }

    .app-details {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin: 15px 0;
    }

    .detail-item {
        padding: 15px;
        background: #f9f9f9;
        border-radius: 8px;
    }

    .detail-label {
        font-weight: 600;
        color: #667eea;
        font-size: 0.85rem;
        margin-bottom: 5px;
    }

    .detail-value {
        color: #333;
        font-size: 1rem;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 15px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .status-completed {
        background: #d4edda;
        color: #155724;
    }

    .status-pending {
        background: #fff3cd;
        color: #856404;
    }

    .status-rejected {
        background: #f8d7da;
        color: #721c24;
    }

    .status-approved {
        background: #cce5ff;
        color: #004085;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: white;
        border-radius: 10px;
        color: #999;
    }

    .empty-state-icon {
        font-size: 3rem;
        color: #ddd;
        margin-bottom: 15px;
    }

    .btn-back {
        display: inline-block;
        padding: 10px 20px;
        background: #667eea;
        color: white;
        text-decoration: none;
        border-radius: 8px;
        margin-top: 20px;
        transition: all 0.3s ease;
    }

    .btn-back:hover {
        background: #764ba2;
        color: white;
    }
</style>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="container-lg">
        <a class="navbar-brand" href="?r=site/index">
            <i class="fas fa-heart"></i> NOG Poverty
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="?r=site/beneficiary-dashboard">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link active" href="?r=site/beneficiary-applications">Applications</a></li>
                <li class="nav-item"><a class="nav-link" href="?r=site/beneficiary-assistance">Assistance</a></li>
                <li class="nav-item"><a class="nav-link" href="?r=site/beneficiary-followups">Follow-ups</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Page Header -->
<div class="page-header">
    <div class="container-lg">
        <h1><i class="fas fa-file-alt"></i> My Applications</h1>
    </div>
</div>

<!-- Content -->
<div class="container-custom">
    <?php if (!empty($applications)): ?>
        <?php foreach ($applications as $app): ?>
            <div class="application-card">
                <div class="app-header">
                    <div>
                        <div class="app-title">Poverty Assessment #<?= $app->id ?></div>
                        <div class="app-date">
                            <i class="fas fa-calendar"></i>
                            <?= date('M d, Y', strtotime($app->assessment_date)) ?>
                        </div>
                    </div>
                    <div>
                        <?php
                            $status = strtolower($app->status ?? 'pending');
                            $statusClass = 'status-pending';
                            $statusText = 'Pending';
                            
                            if ($status === 'completed') {
                                $statusClass = 'status-completed';
                                $statusText = 'Completed';
                            } elseif ($status === 'approved') {
                                $statusClass = 'status-approved';
                                $statusText = 'Approved';
                            } elseif ($status === 'rejected') {
                                $statusClass = 'status-rejected';
                                $statusText = 'Rejected';
                            }
                        ?>
                        <span class="status-badge <?= $statusClass ?>">
                            <i class="fas fa-<?= ($status === 'completed') ? 'check-circle' : (($status === 'pending') ? 'hourglass-half' : (($status === 'approved') ? 'thumbs-up' : 'times-circle')) ?>"></i>
                            <?= $statusText ?>
                        </span>
                    </div>
                </div>

                <div class="app-details">
                    <div class="detail-item">
                        <div class="detail-label">Monthly Income</div>
                        <div class="detail-value">$<?= number_format($app->monthly_income, 2) ?></div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Annual Income</div>
                        <div class="detail-value">$<?= number_format($app->annual_income, 2) ?></div>
                    </div>

                    <?php if ($app->povertyLevel): ?>
                        <div class="detail-item">
                            <div class="detail-label">Poverty Level</div>
                            <div class="detail-value">
                                <span style="color: <?= htmlspecialchars($app->povertyLevel->color) ?>;">
                                    <i class="<?= htmlspecialchars($app->povertyLevel->icon) ?>"></i>
                                    <?= htmlspecialchars($app->povertyLevel->name) ?>
                                </span>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="detail-item">
                        <div class="detail-label">Housing Condition</div>
                        <div class="detail-value"><?= htmlspecialchars(ucfirst($app->housing_condition ?? 'N/A')) ?></div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Food Security</div>
                        <div class="detail-value">
                            <?= ($app->food_security) ? '<span style="color: #28a745;"><i class="fas fa-check"></i> Secure</span>' : '<span style="color: #dc3545;"><i class="fas fa-times"></i> Insecure</span>' ?>
                        </div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Healthcare Access</div>
                        <div class="detail-value">
                            <?= ($app->healthcare_access) ? '<span style="color: #28a745;"><i class="fas fa-check"></i> Yes</span>' : '<span style="color: #dc3545;"><i class="fas fa-times"></i> No</span>' ?>
                        </div>
                    </div>
                </div>

                <?php if ($app->assessment_notes): ?>
                    <div style="background: #f0f4ff; padding: 15px; border-radius: 8px; margin-top: 15px;">
                        <strong style="color: #667eea;">Assessor Notes:</strong>
                        <p style="margin: 8px 0 0 0; color: #666;">
                            <?= htmlspecialchars($app->assessment_notes) ?>
                        </p>
                    </div>
                <?php endif; ?>

                <?php if ($app->reassessment_date): ?>
                    <div style="font-size: 0.9rem; color: #999; margin-top: 15px; padding-top: 15px; border-top: 1px solid #e0e0e0;">
                        <i class="fas fa-refresh"></i>
                        Next reassessment scheduled: <?= date('M d, Y', strtotime($app->reassessment_date)) ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-state-icon"><i class="fas fa-inbox"></i></div>
            <p>No applications found</p>
            <p style="font-size: 0.9rem; margin-top: 10px;">Get started by <a href="?r=site/apply" style="color: #667eea;">creating a new application</a></p>
        </div>
    <?php endif; ?>

    <a href="?r=site/beneficiary-dashboard" class="btn-back">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
