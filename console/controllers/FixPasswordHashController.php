<?php

namespace console\controllers;

use common\models\User;
use yii\console\Controller;
use Yii;

/**
 * Console command to fix plain text passwords by hashing them
 */
class FixPasswordHashController extends Controller
{
    /**
     * Fix plain text passwords in the database
     * 
     * Usage: php yii fix-password-hash/index
     */
    public function actionIndex()
    {
        $this->stdout("Starting password hash fix...\n");
        
        // Get all users
        $users = User::find()->all();
        $fixedCount = 0;
        
        foreach ($users as $user) {
            // Check if password_hash looks like a bcrypt hash (starts with $2y$ or $2a$ or $2b$)
            if (!preg_match('/^\$2[aby]\$/', $user->password_hash)) {
                $this->stdout("User '{$user->username}': password_hash is not a valid bcrypt hash. Fixing...\n");
                
                // The password_hash field contains plain text, so hash it
                $plainPassword = $user->password_hash;
                $user->setPassword($plainPassword);
                
                if ($user->save()) {
                    $this->stdout("✓ User '{$user->username}' password hashed successfully.\n");
                    $fixedCount++;
                } else {
                    $this->stdout("✗ Error saving user '{$user->username}': " . json_encode($user->getErrors()) . "\n");
                }
            } else {
                $this->stdout("User '{$user->username}': password already properly hashed.\n");
            }
        }
        
        $this->stdout("\nPassword fix complete! Fixed $fixedCount user(s).\n");
    }
}
