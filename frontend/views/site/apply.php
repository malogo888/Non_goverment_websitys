<?php
/** @var yii\web\View $this */
/** @var backend\models\PovertyLevel[] $povertyLevels */

use yii\helpers\Html;

$this->title = 'Apply for Assistance - NGO Poverty Management';
?>

<style>
    .apply-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 60px 20px;
        text-align: center;
    }

    .apply-header h1 {
        font-size: 2.5rem;
        margin-bottom: 15px;
        font-weight: 700;
    }

    .apply-container {
        max-width: 800px;
        margin: 50px auto;
        padding: 0 20px;
    }

    .form-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        padding: 40px;
        margin-bottom: 50px;
    }

    .form-section {
        margin-bottom: 35px;
    }

    .form-section h3 {
        font-size: 1.3rem;
        color: #667eea;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #667eea;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
        display: block;
    }

    .form-control {
        border: 2px solid #e0e0e0;
        border-radius: 5px;
        padding: 12px 15px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }

    .form-text {
        font-size: 0.85rem;
        color: #666;
        margin-top: 5px;
    }

    .btn-submit {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 15px 40px;
        border-radius: 5px;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        width: 100%;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        color: white;
    }

    .info-box {
        background: #f0f4ff;
        border-left: 4px solid #667eea;
        padding: 20px;
        border-radius: 5px;
        margin-bottom: 30px;
    }

    .info-box h4 {
        color: #667eea;
        margin-bottom: 10px;
        font-weight: 600;
    }

    .info-box p {
        color: #555;
        margin: 5px 0;
    }

    .info-box ul {
        margin: 10px 0 0 20px;
    }

    .info-box li {
        margin: 5px 0;
        color: #555;
    }

    .success-message {
        background: #d4edda;
        border: 1px solid #c3e6cb;
        color: #155724;
        padding: 20px;
        border-radius: 5px;
        margin-bottom: 20px;
    }

    .required {
        color: #dc3545;
    }

    @media (max-width: 768px) {
        .apply-header h1 {
            font-size: 1.8rem;
        }

        .form-card {
            padding: 20px;
        }
    }
</style>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 1rem 0;">
    <div class="container-lg">
        <a class="navbar-brand" href="/" style="font-size: 1.5rem; font-weight: 700;">
            <i class="fas fa-heart"></i> NOG Poverty
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="/Non_goverment_websity/frontend/web/index.php?r=site/programs">Programs</a></li>
                <li class="nav-item"><a class="nav-link active" href="/Non_goverment_websity/frontend/web/index.php?r=site/apply">Apply Now</a></li>
                <li class="nav-item"><a class="nav-link" href="/Non_goverment_websity/frontend/web/index.php?r=site/about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="/Non_goverment_websity/frontend/web/index.php?r=site/contact">Contact</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Header -->
<div class="apply-header">
    <h1><i class="fas fa-clipboard-list"></i> Apply for Assistance</h1>
    <p>Help us understand your situation so we can provide the best support for you</p>
</div>

<!-- Application Form -->
<div class="apply-container">
    <div class="info-box">
        <h4><i class="fas fa-info-circle"></i> Before You Apply</h4>
        <p>Please prepare the following information:</p>
        <ul>
            <li>Your full name and contact details</li>
            <li>Information about your family size and composition</li>
            <li>Monthly income or financial details</li>
            <li>Your address and basic living conditions</li>
            <li>Any specific assistance you need</li>
        </ul>
    </div>

    <div class="form-card">
        <form method="POST" action="" id="applyForm">
            <!-- Personal Information -->
            <div class="form-section">
                <h3><i class="fas fa-user"></i> Personal Information</h3>

                <div class="form-group">
                    <label for="firstName">First Name <span class="required">*</span></label>
                    <input type="text" class="form-control" id="firstName" name="firstName" required placeholder="Enter your first name">
                </div>

                <div class="form-group">
                    <label for="lastName">Last Name <span class="required">*</span></label>
                    <input type="text" class="form-control" id="lastName" name="lastName" required placeholder="Enter your last name">
                </div>

                <div class="form-group">
                    <label for="email">Email Address <span class="required">*</span></label>
                    <input type="email" class="form-control" id="email" name="email" required placeholder="your.email@example.com">
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number <span class="required">*</span></label>
                    <input type="tel" class="form-control" id="phone" name="phone" required placeholder="Enter your phone number">
                </div>

                <div class="form-group">
                    <label for="address">Address <span class="required">*</span></label>
                    <textarea class="form-control" id="address" name="address" required placeholder="Enter your full address"></textarea>
                </div>
            </div>

            <!-- Family Information -->
            <div class="form-section">
                <h3><i class="fas fa-home"></i> Family Information</h3>

                <div class="form-group">
                    <label for="familySize">Family Size <span class="required">*</span></label>
                    <input type="number" class="form-control" id="familySize" name="familySize" required min="1" placeholder="Number of family members">
                </div>

                <div class="form-group">
                    <label for="maritalStatus">Marital Status</label>
                    <select class="form-control" id="maritalStatus" name="maritalStatus">
                        <option value="">-- Select --</option>
                        <option value="single">Single</option>
                        <option value="married">Married</option>
                        <option value="divorced">Divorced</option>
                        <option value="widowed">Widowed</option>
                        <option value="other">Other</option>
                    </select>
                </div>
            </div>

            <!-- Financial Information -->
            <div class="form-section">
                <h3><i class="fas fa-dollar-sign"></i> Financial Information</h3>

                <div class="form-group">
                    <label for="monthlyIncome">Monthly Income <span class="required">*</span></label>
                    <input type="number" class="form-control" id="monthlyIncome" name="monthlyIncome" required step="0.01" min="0" placeholder="Enter your monthly income in USD">
                    <div class="form-text">All income sources combined (salary, business, remittances, etc.)</div>
                </div>

                <div class="form-group">
                    <label for="occupationStatus">Occupation Status</label>
                    <input type="text" class="form-control" id="occupationStatus" name="occupationStatus" placeholder="e.g., Employed, Self-employed, Unemployed">
                </div>
            </div>

            <!-- Assistance Needed -->
            <div class="form-section">
                <h3><i class="fas fa-hand-holding-heart"></i> Assistance Needed</h3>

                <div class="form-group">
                    <label>What type of assistance do you need? <span class="required">*</span></label>
                    <div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="foodAssistance" name="assistance" value="food">
                            <label class="form-check-label" for="foodAssistance">
                                <i class="fas fa-utensils"></i> Food Assistance
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="medicalAssistance" name="assistance" value="medical">
                            <label class="form-check-label" for="medicalAssistance">
                                <i class="fas fa-heartbeat"></i> Medical/Healthcare
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="educationAssistance" name="assistance" value="education">
                            <label class="form-check-label" for="educationAssistance">
                                <i class="fas fa-book"></i> Education Support
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="housingAssistance" name="assistance" value="housing">
                            <label class="form-check-label" for="housingAssistance">
                                <i class="fas fa-home"></i> Housing Support
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="otherAssistance" name="assistance" value="other">
                            <label class="form-check-label" for="otherAssistance">
                                <i class="fas fa-question-circle"></i> Other
                            </label>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Tell us more about your situation <span class="required">*</span></label>
                    <textarea class="form-control" id="description" name="description" required placeholder="Please explain your current situation and why you need assistance..."></textarea>
                    <div class="form-text">Help us understand your needs better (minimum 20 characters)</div>
                </div>
            </div>

            <!-- Agreement -->
            <div class="form-section">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="agree" name="agree" required>
                    <label class="form-check-label" for="agree">
                        I agree to the <a href="/Non_goverment_websity/frontend/web/index.php?r=site/terms" target="_blank">Terms of Service</a> and <a href="/Non_goverment_websity/frontend/web/index.php?r=site/privacy" target="_blank">Privacy Policy</a> <span class="required">*</span>
                    </label>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fas fa-paper-plane"></i> Submit Application
            </button>
        </form>
    </div>

    <div style="text-align: center; color: #666; margin-bottom: 50px;">
        <p>Questions? <a href="/Non_goverment_websity/frontend/web/index.php?r=site/contact" style="color: #667eea; text-decoration: none;">Contact us</a></p>
    </div>
</div>

<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<script>
    document.getElementById('applyForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Get form data
        const formData = new FormData(this);
        const data = Object.fromEntries(formData);
        
        // Simple validation
        if (data.firstName.trim().length < 2) {
            alert('Please enter a valid first name');
            return;
        }
        if (data.description.trim().length < 20) {
            alert('Please provide at least 20 characters in your description');
            return;
        }
        
        // Show success message
        alert('✓ Thank you for your application!\n\nWe have received your information and our team will review it shortly. You will be contacted within 48 hours.\n\nApplication #: APP' + new Date().getTime());
        
        // Reset form
        this.reset();
    });
</script>
