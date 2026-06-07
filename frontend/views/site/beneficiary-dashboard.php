<?php
/** @var yii\web\View $this */
/** @var frontend\models\Beneficiary $beneficiary */
/** @var array $statistics */
/** @var array|null $povertyStatus */
/** @var array $recentFollowUps */
/** @var array $activeAssistance */

$this->title = 'My Dashboard - NGO Poverty Management';
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');
?>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: #f5f7fa;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Navbar */
    .navbar-custom {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        padding: 1rem 0;
    }

    .navbar-custom .navbar-brand {
        font-size: 1.5rem;
        font-weight: 700;
        color: white !important;
    }

    .navbar-custom .nav-link {
        color: rgba(255, 255, 255, 0.9) !important;
        margin: 0 10px;
        transition: all 0.3s ease;
    }

    .navbar-custom .nav-link:hover {
        color: white !important;
        transform: translateY(-2px);
    }

    .navbar-custom .btn-logout {
        background: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.5);
        color: white;
        padding: 6px 15px;
        border-radius: 20px;
        transition: all 0.3s ease;
    }

    .navbar-custom .btn-logout:hover {
        background: rgba(255, 255, 255, 0.3);
        color: white;
    }

    /* Header Section */
    .dashboard-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 40px 20px;
        margin-bottom: 30px;
    }

    .dashboard-header h1 {
        font-size: 2rem;
        margin-bottom: 10px;
    }

    .dashboard-header p {
        opacity: 0.9;
        margin: 0;
    }

    .welcome-text {
        font-size: 1rem;
        opacity: 0.95;
    }

    /* Main Container */
    .dashboard-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px 40px;
    }

    /* Statistics Cards */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }

    .stat-card {
        background: white;
        border-radius: 10px;
        padding: 25px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        border-left: 4px solid #667eea;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .stat-icon {
        font-size: 2rem;
        color: #667eea;
        margin-bottom: 15px;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 5px;
    }

    .stat-label {
        color: #999;
        font-size: 0.95rem;
    }

    /* Poverty Status */
    .poverty-status {
        background: white;
        border-radius: 10px;
        padding: 25px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        margin-bottom: 30px;
        border-left: 4px solid #764ba2;
    }

    .poverty-status h3 {
        margin-bottom: 20px;
        color: #333;
    }

    .status-badge {
        display: inline-block;
        padding: 10px 20px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 1.1rem;
    }

    .status-date {
        color: #999;
        font-size: 0.9rem;
        margin-top: 10px;
    }

    /* Content Sections */
    .section {
        background: white;
        border-radius: 10px;
        padding: 25px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        margin-bottom: 30px;
    }

    .section h2 {
        font-size: 1.5rem;
        margin-bottom: 20px;
        color: #333;
        border-bottom: 2px solid #667eea;
        padding-bottom: 10px;
    }

    .section-link {
        display: inline-block;
        margin-left: 15px;
        float: right;
        color: #667eea;
        text-decoration: none;
        font-size: 0.9rem;
    }

    .section-link:hover {
        text-decoration: underline;
    }

    /* List Items */
    .list-group {
        margin: 0;
        border: none;
    }

    .list-group-item {
        border: 1px solid #e0e0e0;
        padding: 15px;
        margin-bottom: 10px;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .list-group-item:last-child {
        margin-bottom: 0;
    }

    .list-group-item:hover {
        background: #f9f9f9;
        border-color: #667eea;
    }

    .item-title {
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
    }

    .item-date {
        font-size: 0.85rem;
        color: #999;
    }

    .item-description {
        color: #666;
        font-size: 0.95rem;
        margin-top: 8px;
    }

    .badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        margin-left: 10px;
    }

    .badge-active {
        background: #d4edda;
        color: #155724;
    }

    .badge-pending {
        background: #fff3cd;
        color: #856404;
    }

    .badge-completed {
        background: #cce5ff;
        color: #004085;
    }

    /* Buttons */
    .btn-group-custom {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 10px;
        margin-top: 20px;
    }

    .btn {
        padding: 12px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        text-align: center;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        color: white;
    }

    .btn-secondary {
        background: #e0e0e0;
        color: #333;
    }

    .btn-secondary:hover {
        background: #d0d0d0;
        color: #333;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #999;
    }

    .empty-state-icon {
        font-size: 2.5rem;
        color: #ddd;
        margin-bottom: 15px;
    }

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .dashboard-header h1 {
            font-size: 1.5rem;
        }

        .section h2 {
            font-size: 1.2rem;
        }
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
                <li class="nav-item"><a class="nav-link" href="?r=site/beneficiary-applications">Applications</a></li>
                <li class="nav-item"><a class="nav-link" href="?r=site/beneficiary-assistance">Assistance</a></li>
                <li class="nav-item"><a class="nav-link" href="?r=site/beneficiary-followups">Follow-ups</a></li>
                <li class="nav-item">
                    <form method="post" style="display: inline;">
                        <?= \yii\helpers\Html::hiddenInput(\Yii::$app->request->csrfParam, \Yii::$app->request->getCsrfToken()) ?>
                        <button type="submit" class="btn btn-logout" formaction="?r=site/beneficiary-logout">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Header -->
<div class="dashboard-header">
    <div class="container-lg">
        <h1><i class="fas fa-tachometer-alt"></i> My Dashboard</h1>
        <p class="welcome-text">Welcome, <strong><?= htmlspecialchars($beneficiary->getFullName()) ?></strong></p>
    </div>
</div>

<!-- Main Content -->
<div class="dashboard-container">
    <!-- Statistics -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-list-check"></i></div>
            <div class="stat-value"><?= $statistics['assessments'] ?></div>
            <div class="stat-label">Assessments</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            <div class="stat-value"><?= $statistics['active_assistance'] ?></div>
            <div class="stat-label">Active Assistance</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-hourglass-half"></i></div>
            <div class="stat-value"><?= $statistics['pending_assistance'] ?></div>
            <div class="stat-label">Pending Requests</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-dollar-sign"></i></div>
            <div class="stat-value">$<?= number_format($statistics['total_value'], 0) ?></div>
            <div class="stat-label">Total Assistance</div>
        </div>
    </div>

    <!-- Poverty Status -->
    <?php if ($povertyStatus): ?>
        <div class="poverty-status">
            <h3><i class="fas fa-chart-pie"></i> Current Poverty Status</h3>
            <div class="status-badge" style="background: <?= htmlspecialchars($povertyStatus['color'] ?: '#ddd') ?>30; color: <?= htmlspecialchars($povertyStatus['color'] ?: '#333') ?>;">
                <i class="<?= htmlspecialchars($povertyStatus['icon'] ?: 'fas fa-info-circle') ?>"></i>
                <?= htmlspecialchars($povertyStatus['level']) ?>
            </div>
            <div class="status-date">
                <i class="fas fa-calendar"></i>
                Last assessed: <?= date('M d, Y', strtotime($povertyStatus['date'])) ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Active Assistance -->
    <div class="section">
        <h2>
            <i class="fas fa-box"></i> Active Assistance
            <a href="?r=site/beneficiary-assistance" class="section-link">View All →</a>
        </h2>

        <?php if (!empty($activeAssistance)): ?>
            <div class="list-group">
                <?php foreach ($activeAssistance as $item): ?>
                    <div class="list-group-item">
                        <div class="item-title">
                            <?= htmlspecialchars($item->category->name ?? 'Unknown Category') ?>
                            <span class="badge badge-active">
                                <i class="fas fa-check-circle"></i> Active
                            </span>
                        </div>
                        <div class="item-description">
                            <strong>Amount:</strong> $<?= number_format($item->amount, 2) ?> 
                            <strong style="margin-left: 20px;">Method:</strong> <?= ucfirst(htmlspecialchars($item->delivery_method ?? 'N/A')) ?>
                        </div>
                        <div class="item-date">
                            <i class="fas fa-calendar"></i>
                            Provided: <?= date('M d, Y', strtotime($item->provision_date)) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-state-icon"><i class="fas fa-box-open"></i></div>
                <p>No active assistance at this time</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Recent Follow-ups -->
    <div class="section">
        <h2>
            <i class="fas fa-handshake"></i> Recent Follow-ups
            <a href="?r=site/beneficiary-followups" class="section-link">View All →</a>
        </h2>

        <?php if (!empty($recentFollowUps)): ?>
            <div class="list-group">
                <?php foreach ($recentFollowUps as $followUp): ?>
                    <div class="list-group-item">
                        <div class="item-title">
                            <?= htmlspecialchars(ucfirst($followUp->follow_up_type ?? 'Follow-up')) ?>
                            <span class="badge" style="background: <?php
                                echo ($followUp->status === 'completed') ? '#d4edda' : (($followUp->status === 'pending') ? '#fff3cd' : '#cce5ff');
                            ?>; color: <?php
                                echo ($followUp->status === 'completed') ? '#155724' : (($followUp->status === 'pending') ? '#856404' : '#004085');
                            ?>;">
                                <?= ucfirst(htmlspecialchars($followUp->status)) ?>
                            </span>
                        </div>
                        <div class="item-description">
                            <?= htmlspecialchars($followUp->notes ?: 'No notes') ?>
                        </div>
                        <div class="item-date">
                            <i class="fas fa-calendar"></i>
                            <?= date('M d, Y H:i', strtotime($followUp->follow_up_date)) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-state-icon"><i class="fas fa-comments"></i></div>
                <p>No follow-ups yet</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Action Buttons -->
    <div class="btn-group-custom">
        <a href="?r=site/beneficiary-applications" class="btn btn-primary">
            <i class="fas fa-file-alt"></i> My Applications
        </a>
        <a href="?r=site/beneficiary-assistance" class="btn btn-primary">
            <i class="fas fa-history"></i> Assistance History
        </a>
        <a href="?r=site/beneficiary-followups" class="btn btn-primary">
            <i class="fas fa-list"></i> All Follow-ups
        </a>
        <a href="?r=site/programs" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Home
        </a>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
