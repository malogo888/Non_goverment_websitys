<?php
/**
 * Admin User Setup Script
 * Access this file via: http://localhost/Non_goverment_websity/backend/web/create-admin.php
 */

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', '1');

// Define base path
$baseDir = dirname(dirname(dirname(__FILE__)));

// Load Composer autoloader
require_once $baseDir . '/vendor/autoload.php';

// Load Yii framework
require_once $baseDir . '/vendor/yiisoft/yii2/Yii.php';

// Load common bootstrap config
require_once $baseDir . '/common/config/bootstrap.php';

// Merge config files
$config = yii\helpers\ArrayHelper::merge(
    require $baseDir . '/common/config/main.php',
    @require $baseDir . '/common/config/main-local.php',
    require $baseDir . '/backend/config/main.php',
    @require $baseDir . '/backend/config/main-local.php'
);

// Create Yii app
$app = new yii\web\Application($config);

// Import needed classes
use common\models\User;

// Initialize
$message = '';
$type = '';
$username = '';
$email = '';
$password = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create'])) {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Validate inputs
    if (empty($username) || empty($email) || empty($password)) {
        $message = '❌ All fields are required!';
        $type = 'error';
    } elseif (strlen($password) < 6) {
        $message = '❌ Password must be at least 6 characters!';
        $type = 'error';
    } else {
        try {
            // Check if user exists by username or email
            $existingUser = User::findByUsername($username);
            $existingEmail = User::findOne(['email' => $email]);

            if ($existingUser) {
                $message = "❌ User '$username' already exists!";
                $type = 'error';
            } elseif ($existingEmail) {
                $message = "❌ The email '$email' is already registered. Please use a different email or log in with that account.";
                $type = 'error';
            } else {
                // Create user
                $user = new User();
                $user->username = $username;
                $user->email = $email;
                $user->setPassword($password);
                $user->generateAuthKey();
                $user->status = User::STATUS_ACTIVE;

                if ($user->save()) {
                    $message = "✅ Success! Admin user '<strong>$username</strong>' created successfully! You can now <a href='index.php' style='color: inherit;'>log in here</a>.";
                    $type = 'success';
                    $username = '';
                    $email = '';
                    $password = '';
                } else {
                    $errors = $user->getErrors();
                    $errorMsg = '';
                    foreach ($errors as $field => $fieldErrors) {
                        foreach ($fieldErrors as $error) {
                            $errorMsg .= "$field: $error<br>";
                        }
                    }
                    $message = '❌ Error creating user:<br>' . $errorMsg;
                    $type = 'error';
                }
            }
        } catch (Exception $e) {
            $message = '❌ Database Error: ' . $e->getMessage();
            $type = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Admin User - NGO Poverty Management</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .setup-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            max-width: 500px;
            width: 100%;
            padding: 40px;
        }
        .setup-header {
            text-align: center;
            margin-bottom: 30px;
            color: #667eea;
        }
        .setup-header h1 {
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .setup-header p {
            color: #666;
            margin: 0;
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
            padding: 10px 15px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s ease;
            font-size: 1rem;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .alert {
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .alert-success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        .alert-error {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
        .help-text {
            font-size: 0.9rem;
            color: #666;
            margin-top: 5px;
        }
        .info-box {
            background-color: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin-top: 30px;
            border-radius: 5px;
        }
        .info-box h4 {
            color: #667eea;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .info-box p {
            margin: 5px 0;
            font-size: 0.95rem;
            color: #555;
        }
        .info-box code {
            background: white;
            padding: 3px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
        }
    </style>
</head>
<body>
    <div class="setup-container">
        <div class="setup-header">
            <h1><i class="fas fa-user-shield"></i> Create Admin User</h1>
            <p>Set up your backend administrator account</p>
        </div>

        <?php if (isset($message)): ?>
            <div class="alert alert-<?= $type === 'success' ? 'success' : 'error' ?>">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input 
                    type="text" 
                    id="username" 
                    name="username" 
                    class="form-control" 
                    value="<?= htmlspecialchars($username) ?>"
                    placeholder="Enter username"
                    required
                >
                <div class="help-text">
                    <i class="fas fa-info-circle"></i> Used to log in to the backend
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    class="form-control" 
                    value="<?= htmlspecialchars($email) ?>"
                    placeholder="Enter email address"
                    required
                >
                <div class="help-text">
                    <i class="fas fa-info-circle"></i> For account recovery and notifications
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    class="form-control" 
                    value="<?= htmlspecialchars($password) ?>"
                    placeholder="Enter password"
                    required
                >
                <div class="help-text">
                    <i class="fas fa-info-circle"></i> At least 6 characters recommended
                </div>
            </div>

            <button type="submit" name="create" value="1" class="btn-submit">
                <i class="fas fa-user-plus"></i> Create Admin User
            </button>
        </form>

        <div class="info-box">
            <h4><i class="fas fa-lightbulb"></i> Default Values</h4>
            <p><strong>Username:</strong> <code>admin</code></p>
            <p><strong>Email:</strong> <code>admin@example.com</code></p>
            <p><strong>Password:</strong> <code>admin</code></p>
            <p style="margin-top: 15px; color: #c00;"><strong>⚠️ Important:</strong> Change the password after first login!</p>
        </div>

        <div class="info-box" style="border-left-color: #28a745; margin-top: 15px;">
            <h4><i class="fas fa-check-circle"></i> Next Steps</h4>
            <p>1. Create the admin user using the form above</p>
            <p>2. Log in at <code>/backend/web</code> with your credentials</p>
            <p>3. Change your password in account settings</p>
            <p>4. Delete this file for security (<code>create-admin.php</code>)</p>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
