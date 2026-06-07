<?php
/** @var yii\web\View $this */
/** @var frontend\models\BeneficiaryLoginForm $model */

$this->title = 'Beneficiary Login - NGO Poverty Management';
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css');
?>

<style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .login-container {
        background: white;
        border-radius: 10px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        overflow: hidden;
        max-width: 450px;
        width: 100%;
        margin: 20px;
    }

    .login-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 40px 20px;
        text-align: center;
    }

    .login-header h1 {
        font-size: 1.8rem;
        margin-bottom: 10px;
        font-weight: 700;
    }

    .login-header p {
        opacity: 0.9;
        margin: 0;
    }

    .login-body {
        padding: 40px;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-label {
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
        display: block;
    }

    .form-control {
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        padding: 12px 15px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    .invalid-feedback {
        display: block;
        color: #dc3545;
        font-size: 0.85rem;
        margin-top: 5px;
    }

    .btn-login {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 12px 30px;
        font-weight: 600;
        border-radius: 8px;
        width: 100%;
        transition: all 0.3s ease;
        cursor: pointer;
        font-size: 1rem;
    }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        color: white;
    }

    .form-check {
        margin-bottom: 20px;
    }

    .form-check-input {
        width: 18px;
        height: 18px;
        margin-top: 3px;
        border: 2px solid #667eea;
        cursor: pointer;
    }

    .form-check-input:checked {
        background-color: #667eea;
        border-color: #667eea;
    }

    .form-check-label {
        margin-left: 8px;
        cursor: pointer;
    }

    .login-footer {
        border-top: 1px solid #e0e0e0;
        padding: 20px;
        text-align: center;
        color: #666;
    }

    .login-footer a {
        color: #667eea;
        text-decoration: none;
        font-weight: 600;
    }

    .login-footer a:hover {
        text-decoration: underline;
    }

    .alert {
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .helptext {
        font-size: 0.85rem;
        color: #999;
        margin-top: 8px;
    }
</style>

<div class="login-container">
    <div class="login-header">
        <h1><i class="fas fa-sign-in-alt"></i> Beneficiary Login</h1>
        <p>Access your assistance account</p>
    </div>

    <div class="login-body">
        <?php if ($model->hasErrors()): ?>
            <div class="alert alert-danger">
                <strong>Login Failed!</strong>
                <?php foreach ($model->getErrors() as $errors): ?>
                    <?php foreach ($errors as $error): ?>
                        <div><?= $error ?></div>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <?= \yii\helpers\Html::hiddenInput(\Yii::$app->request->csrfParam, \Yii::$app->request->getCsrfToken()) ?>

            <div class="form-group">
                <label class="form-label" for="email">
                    <i class="fas fa-envelope"></i> Email Address
                </label>
                <input type="email" class="form-control <?= $model->hasError('email') ? 'is-invalid' : '' ?>" 
                       id="email" name="BeneficiaryLoginForm[email]" 
                       value="<?= htmlspecialchars($model->email) ?>" 
                       placeholder="Enter your email" required>
                <?php if ($model->hasError('email')): ?>
                    <div class="invalid-feedback">
                        <?= $model->getFirstError('email') ?>
                    </div>
                <?php endif; ?>
                <div class="helptext">We'll never share your email with anyone else</div>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">
                    <i class="fas fa-lock"></i> Password
                </label>
                <input type="password" class="form-control <?= $model->hasError('password') ? 'is-invalid' : '' ?>" 
                       id="password" name="BeneficiaryLoginForm[password]" 
                       placeholder="Enter your password" required>
                <?php if ($model->hasError('password')): ?>
                    <div class="invalid-feedback">
                        <?= $model->getFirstError('password') ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="rememberMe" 
                       name="BeneficiaryLoginForm[rememberMe]" 
                       value="1" <?= $model->rememberMe ? 'checked' : '' ?>>
                <label class="form-check-label" for="rememberMe">
                    Remember me on this device
                </label>
            </div>

            <button type="submit" class="btn-login">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>
        </form>
    </div>

    <div class="login-footer">
        <p>Don't have an account? <a href="?r=site/apply"><i class="fas fa-user-plus"></i> Apply Now</a></p>
        <p><a href="?r=site/index"><i class="fas fa-arrow-left"></i> Back to Home</a></p>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
