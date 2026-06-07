<?php
/** @var yii\web\View $this */
/** @var frontend\models\Beneficiary $beneficiary */
/** @var array $followUps */

$this->title = 'Follow-ups - NGO Poverty Management';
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

    .followup-card {
        background: white;
        border-radius: 10px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        border-left: 4px solid #667eea;
        transition: all 0.3s ease;
    }

    .followup-card:hover {
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        transform: translateY(-3px);
    }

    .followup-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #e0e0e0;
    }

    .followup-type {
        font-size: 1.2rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 8px;
    }

    .followup-date {
        color: #999;
        font-size: 0.9rem;
    }

    .type-icon {
        display: inline-block;
        width: 40px;
        height: 40px;
        background: #f0f4ff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #667eea;
        font-size: 1.2rem;
        margin-right: 10px;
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

    .status-planned {
        background: #e2e3e5;
        color: #383d41;
    }

    .status-cancelled {
        background: #f8d7da;
        color: #721c24;
    }

    .priority-badge {
        display: inline-block;
        margin-left: 10px;
        padding: 4px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.8rem;
    }

    .priority-high {
        background: #f8d7da;
        color: #721c24;
    }

    .priority-medium {
        background: #fff3cd;
        color: #856404;
    }

    .priority-low {
        background: #d1ecf1;
        color: #0c5460;
    }

    .followup-content {
        margin: 15px 0;
    }

    .contact-info {
        background: #f9f9f9;
        padding: 15px;
        border-radius: 8px;
        margin: 15px 0;
    }

    .contact-item {
        margin: 8px 0;
        color: #666;
    }

    .contact-item strong {
        color: #333;
    }

    .notes {
        background: #f0f4ff;
        padding: 15px;
        border-radius: 8px;
        color: #333;
        border-left: 3px solid #667eea;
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

    .timeline {
        position: relative;
        padding: 20px 0;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #ddd;
    }

    .timeline-item {
        margin-bottom: 30px;
        padding-left: 60px;
        position: relative;
    }

    .timeline-item::before {
        content: '';
        position: absolute;
        left: 5px;
        top: 8px;
        width: 20px;
        height: 20px;
        background: white;
        border: 3px solid #667eea;
        border-radius: 50%;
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

    .filter-badges {
        margin-bottom: 20px;
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .filter-badge {
        padding: 6px 12px;
        background: #f0f4ff;
        color: #667eea;
        border-radius: 20px;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .filter-badge:hover {
        background: #667eea;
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
                <li class="nav-item"><a class="nav-link" href="?r=site/beneficiary-applications">Applications</a></li>
                <li class="nav-item"><a class="nav-link" href="?r=site/beneficiary-assistance">Assistance</a></li>
                <li class="nav-item"><a class="nav-link active" href="?r=site/beneficiary-followups">Follow-ups</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Page Header -->
<div class="page-header">
    <div class="container-lg">
        <h1><i class="fas fa-handshake"></i> Follow-ups & Interactions</h1>
    </div>
</div>

<!-- Content -->
<div class="container-custom">
    <?php if (!empty($followUps)): ?>
        <!-- Statistics -->
        <?php
            $completed = 0;
            $pending = 0;
            $planned = 0;
            
            foreach ($followUps as $fu) {
                if ($fu->status === 'completed') $completed++;
                elseif ($fu->status === 'pending') $pending++;
                elseif ($fu->status === 'planned') $planned++;
            }
        ?>
        
        <div class="filter-badges">
            <span class="filter-badge"><i class="fas fa-check-circle"></i> Completed: <?= $completed ?></span>
            <span class="filter-badge"><i class="fas fa-hourglass-half"></i> Pending: <?= $pending ?></span>
            <span class="filter-badge"><i class="fas fa-calendar"></i> Planned: <?= $planned ?></span>
        </div>

        <!-- Follow-ups Timeline -->
        <div class="timeline">
            <?php foreach ($followUps as $followUp): ?>
                <div class="timeline-item">
                    <div class="followup-card">
                        <div class="followup-header">
                            <div style="flex: 1;">
                                <div class="followup-type">
                                    <i class="fas fa-<?php
                                        echo match($followUp->follow_up_type ?? 'meeting') {
                                            'call' => 'phone',
                                            'visit' => 'home',
                                            'meeting' => 'handshake',
                                            'email' => 'envelope',
                                            default => 'ellipsis-h'
                                        };
                                    ?>"></i>
                                    <?= htmlspecialchars(ucfirst($followUp->follow_up_type ?? 'Follow-up')) ?>
                                </div>
                                <div class="followup-date">
                                    <i class="fas fa-calendar"></i>
                                    <?= date('F d, Y \a\t H:i', strtotime($followUp->follow_up_date)) ?>
                                </div>
                            </div>
                            <div>
                                <?php
                                    $status = strtolower($followUp->status ?? 'pending');
                                    $statusClass = match($status) {
                                        'completed' => 'status-completed',
                                        'pending' => 'status-pending',
                                        'planned' => 'status-planned',
                                        'cancelled' => 'status-cancelled',
                                        default => 'status-pending'
                                    };
                                    $statusText = ucfirst($status);
                                ?>
                                <span class="status-badge <?= $statusClass ?>">
                                    <i class="fas fa-<?php
                                        echo match($status) {
                                            'completed' => 'check-circle',
                                            'pending' => 'clock',
                                            'planned' => 'calendar-alt',
                                            'cancelled' => 'ban',
                                            default => 'ellipsis-h'
                                        };
                                    ?>"></i>
                                    <?= $statusText ?>
                                </span>

                                <?php if ($followUp->priority): ?>
                                    <?php
                                        $priority = strtolower($followUp->priority);
                                        $priorityClass = match($priority) {
                                            'high' => 'priority-high',
                                            'medium' => 'priority-medium',
                                            'low' => 'priority-low',
                                            default => 'priority-low'
                                        };
                                    ?>
                                    <span class="priority-badge <?= $priorityClass ?>">
                                        <i class="fas fa-exclamation-circle"></i> <?= ucfirst($priority) ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Contact Information -->
                        <?php if ($followUp->contact_method): ?>
                            <div class="contact-info">
                                <strong><i class="fas fa-phone"></i> Contact Method:</strong>
                                <div class="contact-item">
                                    <?= htmlspecialchars(ucfirst($followUp->contact_method)) ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Notes -->
                        <?php if ($followUp->notes): ?>
                            <div class="notes">
                                <strong><i class="fas fa-sticky-note"></i> Notes:</strong>
                                <p style="margin: 10px 0 0 0;">
                                    <?= htmlspecialchars($followUp->notes) ?>
                                </p>
                            </div>
                        <?php else: ?>
                            <div class="notes" style="opacity: 0.6;">
                                <i class="fas fa-info-circle"></i> No notes available
                            </div>
                        <?php endif; ?>

                        <!-- Officer Info -->
                        <?php if ($followUp->user): ?>
                            <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #e0e0e0; font-size: 0.9rem; color: #999;">
                                <i class="fas fa-user"></i>
                                Handled by: <strong style="color: #333;"><?= htmlspecialchars($followUp->user->username ?? 'Unknown') ?></strong>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-state-icon"><i class="fas fa-comments"></i></div>
            <p>No follow-ups yet</p>
            <p style="font-size: 0.9rem; margin-top: 10px;">Our team will check in with you soon regarding your application and assistance</p>
        </div>
    <?php endif; ?>

    <a href="?r=site/beneficiary-dashboard" class="btn-back">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
