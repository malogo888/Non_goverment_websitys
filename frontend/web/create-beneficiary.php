<?php
/**
 * Create Beneficiary Account Script
 * GUI form to create beneficiary accounts for testing the login portal
 */

// Initialize Yii
$basePath = dirname(__DIR__);
$autoloader = require $basePath . '/vendor/autoload.php';

if (!class_exists('Yii')) {
    require $basePath . '/vendor/yiisoft/yii2/Yii.php';
}

require $basePath . '/common/config/bootstrap.php';
require $basePath . '/frontend/config/bootstrap.php';

$config = yii\helpers\ArrayHelper::merge(
    require $basePath . '/common/config/main.php',
    require $basePath . '/common/config/main-local.php',
    require $basePath . '/frontend/config/main.php',
    require $basePath . '/frontend/config/main-local.php'
);

$app = new yii\web\Application($config);

$message = '';
$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = $_POST['first_name'] ?? '';
    $lastName = $_POST['last_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $familySize = (int)($_POST['family_size'] ?? 1);
    $address = $_POST['address'] ?? '';

    // Validation
    if (empty($firstName) || empty($lastName) || empty($email) || empty($password)) {
        $error = 'First Name, Last Name, Email, and Password are required.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        // Check if beneficiary already exists
        $existing = \backend\models\Beneficiary::find()
            ->where(['email' => $email])
            ->one();

        if ($existing) {
            $error = 'A beneficiary account with this email already exists.';
        } else {
            try {
                // Create beneficiary
                $beneficiary = new \backend\models\Beneficiary();
                $beneficiary->first_name = $firstName;
                $beneficiary->last_name = $lastName;
                $beneficiary->email = $email;
                $beneficiary->phone = $phone;
                $beneficiary->family_size = $familySize ?: 1;
                $beneficiary->address = $address;
                $beneficiary->status = 'active';
                $beneficiary->registration_date = date('Y-m-d H:i:s');
                
                // Hash password
                $beneficiary->password_hash = Yii::$app->security->generatePasswordHash($password);
                
                // Generate initial access token
                $beneficiary->generateAuthKey();

                if ($beneficiary->save()) {
                    $success = true;
                    $message = "✓ Beneficiary account created successfully!\n\n";
                    $message .= "Email: " . htmlspecialchars($email) . "\n";
                    $message .= "Name: " . htmlspecialchars("$firstName $lastName") . "\n\n";
                    $message .= "Login URL: http://localhost/Non_goverment_websity/frontend/web/index.php?r=site/beneficiary-login\n";
                    $message .= "Test it with these credentials above.";
                } else {
                    $error = 'Failed to save beneficiary: ' . implode(', ', $beneficiary->getErrorSummary(true));
                }
            } catch (Exception $e) {
                $error = 'Error: ' . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Beneficiary Account</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }

        .container-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            width: 100%;
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .card-header h1 {
            font-size: 1.5rem;
            margin: 0;
            font-weight: 700;
        }

        .card-body {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 20px;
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

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .btn-submit {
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

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
            color: white;
        }

        .alert {
            border-radius: 8px;
            margin-bottom: 20px;
            padding: 15px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .success-details {
            background: #f0f4ff;
            padding: 15px;
            border-radius: 8px;
            border-left: 3px solid #667eea;
            margin-top: 15px;
            font-family: monospace;
            white-space: pre-wrap;
            word-wrap: break-word;
            font-size: 0.9rem;
        }

        .info-box {
            background: #e7f3ff;
            border-left: 3px solid #667eea;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            color: #004085;
        }

        .info-box strong {
            color: #667eea;
        }

        @media (max-width: 600px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .card-header h1 {
                font-size: 1.2rem;
            }

            .card-body {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container-card">
        <div class="card-header">
            <h1><i class="fas fa-user-plus"></i> Create Beneficiary Account</h1>
        </div>

        <div class="card-body">
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <strong><i class="fas fa-check-circle"></i> Success!</strong>
                    <div class="success-details"><?= htmlspecialchars($message) ?></div>
                </div>
                <form method="post">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-plus"></i> Create Another Account
                    </button>
                </form>
            <?php else: ?>
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger">
                        <strong><i class="fas fa-exclamation-circle"></i> Error!</strong><br>
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <div class="info-box">
                    <i class="fas fa-info-circle"></i>
                    <strong>Welcome!</strong> Create a new beneficiary account to test the login portal.
                </div>

                <form method="post">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="first_name">First Name *</label>
                            <input type="text" class="form-control" id="first_name" name="first_name" 
                                   value="<?= htmlspecialchars($_POST['first_name'] ?? '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="last_name">Last Name *</label>
                            <input type="text" class="form-control" id="last_name" name="last_name" 
                                   value="<?= htmlspecialchars($_POST['last_name'] ?? '') ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">Email Address *</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               placeholder="test@example.com"
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="phone">Phone Number</label>
                        <input type="tel" class="form-control" id="phone" name="phone" 
                               value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="address">Address</label>
                        <input type="text" class="form-control" id="address" name="address" 
                               value="<?= htmlspecialchars($_POST['address'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="family_size">Family Size</label>
                        <input type="number" class="form-control" id="family_size" name="family_size" 
                               value="<?= htmlspecialchars($_POST['family_size'] ?? '1') ?>" min="1">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="password">Password *</label>
                            <input type="password" class="form-control" id="password" name="password" 
                                   placeholder="At least 6 characters" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="confirm_password">Confirm Password *</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                                   placeholder="Repeat password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="fas fa-user-check"></i> Create Account
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
