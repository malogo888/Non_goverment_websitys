<?php
/** @var yii\web\View $this */
/** @var backend\models\AssistanceCategory[] $programs */

use yii\helpers\Html;

$this->title = 'Our Programs - NGO Poverty Management';
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');
?>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark site-navbar">
    <div class="container-lg">
        <a class="navbar-brand" href="/">
            <i class="fas fa-heart"></i> NGO Poverty
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                <li class="nav-item"><a class="nav-link active" href="?r=site/programs">Programs</a></li>
                <li class="nav-item"><a class="nav-link" href="?r=site/apply">Apply Now</a></li>
                <li class="nav-item"><a class="nav-link" href="?r=site/about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="?r=site/contact">Contact</a></li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero-section">
    <div class="hero-content">
        <div class="badge-pill">Programs Designed for Families</div>
        <h1>Assistance Programs Built for Real Impact</h1>
        <p>Explore our curated support services that focus on nutrition, healthcare, education, and follow-up support to help you thrive.</p>
    </div>
</section>

<section class="programs-container">
    <div class="features-grid">
        <?php if (empty($programs)): ?>
            <div style="grid-column: 1/-1; text-align: center; padding: 40px;">
                <p style="font-size: 1.1rem; color: #4b5563;">No programs available at this time. Please check back soon.</p>
            </div>
        <?php else: ?>
            <?php foreach ($programs as $program): ?>
                <div class="program-card">
                    <div class="program-icon">
                        <i class="<?php echo !empty($program->icon) ? $program->icon : 'fas fa-hand-holding-heart'; ?>"></i>
                    </div>
                    <div class="program-content">
                        <h3><?php echo Html::encode($program->name); ?></h3>
                        <p><?php echo Html::encode($program->description); ?></p>
                        <?php if (!empty($program->budget)): ?>
                            <ul class="program-features">
                                <li>Budget: $<?php echo number_format($program->budget, 2); ?></li>
                                <li>Status: <?php echo $program->active ? '<span style="color: #16a34a;">✓ Active</span>' : '<span style="color: #dc2626;">✗ Inactive</span>'; ?></li>
                            </ul>
                        <?php endif; ?>
                        <a href="?r=site/apply" class="btn-gradient"><i class="fas fa-arrow-right"></i> Apply for This Program</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="cta">
        <h2>Interested in One of Our Programs?</h2>
        <p>Ready to take the first step towards improving your situation? Apply now and let our team help you find the right support.</p>
        <a href="?r=site/apply" class="btn-primary"><i class="fas fa-star"></i> Start Your Application</a>
    </div>
</section>

<footer>
    <p>&copy; <?= date('Y') ?> NGO Poverty Management System. All rights reserved.</p>
</footer>