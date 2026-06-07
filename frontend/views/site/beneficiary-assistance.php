<?php
/** @var yii\web\View $this */
/** @var frontend\models\Beneficiary $beneficiary */
/** @var array $assistance */

$this->title = 'Assistance History - NGO Poverty Management';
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

    .assistance-table {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    }

    .table {
        margin: 0;
    }

    .table thead {
        background: #f8f9fa;
        border-bottom: 2px solid #667eea;
    }

    .table th {
        color: #667eea;
        font-weight: 700;
        padding: 20px;
        border: none;
    }

    .table td {
        padding: 20px;
        border: 1px solid #e0e0e0;
        vertical-align: middle;
    }

    .table tbody tr:hover {
        background: #f9f9f9;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.85rem;
    }

    .status-active {
        background: #d4edda;
        color: #155724;
    }

    .status-pending {
        background: #fff3cd;
        color: #856404;
    }

    .status-completed {
        background: #cce5ff;
        color: #004085;
    }

    .status-cancelled {
        background: #f8d7da;
        color: #721c24;
    }

    .amount {
        font-weight: 700;
        color: #667eea;
        font-size: 1.1rem;
    }

    .category-badge {
        display: inline-block;
        padding: 4px 12px;
        background: #f0f4ff;
        color: #667eea;
        border-radius: 5px;
        font-size: 0.9rem;
        font-weight: 600;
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

    .stats-summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-bottom: 30px;
    }

    .summary-card {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        text-align: center;
    }

    .summary-value {
        font-size: 1.8rem;
        font-weight: 700;
        color: #667eea;
        margin-bottom: 8px;
    }

    .summary-label {
        color: #999;
        font-size: 0.9rem;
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

    @media (max-width: 768px) {
        .table th, .table td {
            padding: 12px;
            font-size: 0.9rem;
        }

        .amount {
            font-size: 1rem;
        }

        .stats-summary {
            grid-template-columns: 1fr;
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
                <li class="nav-item"><a class="nav-link active" href="?r=site/beneficiary-assistance">Assistance</a></li>
                <li class="nav-item"><a class="nav-link" href="?r=site/beneficiary-followups">Follow-ups</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Page Header -->
<div class="page-header">
    <div class="container-lg">
        <h1><i class="fas fa-box"></i> Assistance History</h1>
    </div>
</div>

<!-- Content -->
<div class="container-custom">
    <?php if (!empty($assistance)): ?>
        <!-- Summary Statistics -->
        <?php
            $totalAmount = 0;
            $activeCount = 0;
            $pendingCount = 0;
            $completedCount = 0;
            
            foreach ($assistance as $item) {
                $totalAmount += $item->amount ?? 0;
                if ($item->status === 'active') $activeCount++;
                elseif ($item->status === 'pending') $pendingCount++;
                elseif ($item->status === 'completed') $completedCount++;
            }
        ?>
        
        <div class="stats-summary">
            <div class="summary-card">
                <div class="summary-value">$<?= number_format($totalAmount, 2) ?></div>
                <div class="summary-label">Total Assistance</div>
            </div>
            <div class="summary-card">
                <div class="summary-value"><?= $activeCount ?></div>
                <div class="summary-label">Active Assistance</div>
            </div>
            <div class="summary-card">
                <div class="summary-value"><?= $pendingCount ?></div>
                <div class="summary-label">Pending Requests</div>
            </div>
            <div class="summary-card">
                <div class="summary-value"><?= $completedCount ?></div>
                <div class="summary-label">Completed</div>
            </div>
        </div>

        <!-- Assistance Table -->
        <div class="assistance-table">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th><i class="fas fa-folder"></i> Category</th>
                        <th><i class="fas fa-dollar-sign"></i> Amount</th>
                        <th><i class="fas fa-truck"></i> Delivery Method</th>
                        <th><i class="fas fa-calendar"></i> Date</th>
                        <th><i class="fas fa-check"></i> Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($assistance as $item): ?>
                        <tr>
                            <td>
                                <?php if ($item->category): ?>
                                    <span class="category-badge">
                                        <i class="<?= htmlspecialchars($item->category->icon ?? 'fas fa-box') ?>"></i>
                                        <?= htmlspecialchars($item->category->name) ?>
                                    </span>
                                <?php else: ?>
                                    <span style="color: #999;">N/A</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="amount">$<?= number_format($item->amount ?? 0, 2) ?></span>
                                <?php if ($item->quantity): ?>
                                    <br><small style="color: #999;">Qty: <?= $item->quantity ?> <?= htmlspecialchars($item->unit ?? '') ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <i class="fas fa-<?php
                                    echo match($item->delivery_method ?? 'unknown') {
                                        'cash' => 'money-bill-wave',
                                        'voucher' => 'ticket-alt',
                                        'goods' => 'box',
                                        'service' => 'handshake',
                                        default => 'ellipsis-h'
                                    };
                                ?>"></i>
                                <?= htmlspecialchars(ucfirst($item->delivery_method ?? 'N/A')) ?>
                            </td>
                            <td>
                                <?= date('M d, Y', strtotime($item->provision_date ?? date('Y-m-d'))) ?>
                            </td>
                            <td>
                                <?php
                                    $status = strtolower($item->status ?? 'pending');
                                    $statusClass = match($status) {
                                        'active' => 'status-active',
                                        'completed' => 'status-completed',
                                        'pending' => 'status-pending',
                                        'cancelled' => 'status-cancelled',
                                        default => 'status-pending'
                                    };
                                ?>
                                <span class="status-badge <?= $statusClass ?>">
                                    <i class="fas fa-<?php
                                        echo match($status) {
                                            'active' => 'check-circle',
                                            'completed' => 'check-double',
                                            'pending' => 'hourglass-half',
                                            'cancelled' => 'ban',
                                            default => 'ellipsis-h'
                                        };
                                    ?>"></i>
                                    <?= ucfirst($status) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-state-icon"><i class="fas fa-inbox"></i></div>
            <p>No assistance records found</p>
            <p style="font-size: 0.9rem; margin-top: 10px;">Start by <a href="?r=site/apply" style="color: #667eea;">applying for assistance</a></p>
        </div>
    <?php endif; ?>

    <a href="?r=site/beneficiary-dashboard" class="btn-back">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
