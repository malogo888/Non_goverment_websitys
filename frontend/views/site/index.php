<?php
/** @var yii\web\View $this */

$this->title = 'NGO Poverty Management - Fighting Poverty Together';
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');
?>
<style>
    .moving-banner {
        background: #0d3b66;
        color: #fff;
        overflow: hidden;
        padding: 12px 0;
        position: relative;
        font-weight: 700;
        letter-spacing: 1px;
        height: 90px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .moving-banner span {
        display: inline-block;
        white-space: nowrap;
        animation: moveUpDown 4s ease-in-out infinite;
        font-size: 50px;
        line-height: 1;
    }
    @keyframes moveUpDown {
        0% { transform: translateY(-50%); }
        50% { transform: translateY(50%); }
        100% { transform: translateY(-50%); }
    }
</style>
<div class="moving-banner"><span>NON-GOVERNMENT ENGINE OF POVERTY</span></div>

<section class="hero-section">
    <img src="/Non_goverment_websity/frontend/web/image/ngo.jpg" alt="NGO Poverty Logo">
    <div class="hero-content">
        <div class="badge-pill">Trusted Community Assistance</div>
        <h1>Fighting Poverty Together with Compassionate Support</h1>
        <p>Access food, healthcare, education and follow-up support through our easy assistance programs built for families in need.</p>
        <div class="hero-actions">
            <a href="?r=site/apply" class="btn-gradient"><i class="fas fa-hand-holding-heart"></i> Apply for Assistance</a>
            <a href="?r=site/programs" class="btn-gradient outline"><i class="fas fa-info-circle"></i> Explore Programs</a>
        </div>
    </div>
</section>

<section class="stats">
    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <div class="stat-number">2,500+</div>
            <div class="stat-label">Beneficiaries Served</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-dollar-sign"></i></div>
            <div class="stat-number">$500K+</div>
            <div class="stat-label">Assistance Delivered</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-handshake"></i></div>
            <div class="stat-number">50+</div>
            <div class="stat-label">Partner Organizations</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-globe"></i></div>
            <div class="stat-number">15</div>
            <div class="stat-label">Districts Covered</div>
        </div>
    </div>
</section>

<section class="features">
    <div class="section-title">How We <span>Help</span></div>
    <p class="section-subtitle">Our services are designed to support families with fast assessments, trusted aid delivery, and ongoing follow-up care.</p>
    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon"><i class="fas fa-clipboard-check"></i></div>
            <h3>Fast Assessments</h3>
            <p>We quickly evaluate your needs so help can arrive without delay.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon"><i class="fas fa-box"></i></div>
            <h3>Trusted Assistance</h3>
            <p>Get support for food, shelter, healthcare, and essential services with dignity.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon"><i class="fas fa-handshake"></i></div>
            <h3>Community Follow-up</h3>
            <p>We stay connected after support is provided to help you build a stronger future.</p>
        </div>
    </div>
</section>

<section class="cta">
    <h2>Ready to Receive Help?</h2>
    <p>Apply today and let our team guide you through every step of the assistance process.</p>
    <a href="?r=site/apply" class="btn-primary">Start Your Application</a>
</section>

<footer>
    <p>&copy; <?= date('Y') ?> NGO Poverty Management System. All rights reserved.</p>
    <div style="margin-top: 14px;">
        <a href="?r=site/privacy">Privacy Policy</a>
        <a href="?r=site/terms">Terms of Service</a>
        <a href="?r=site/contact">Contact Us</a>
    </div>
</footer>
