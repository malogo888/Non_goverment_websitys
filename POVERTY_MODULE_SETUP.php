<?php
/**
 * SETUP GUIDE FOR POVERTY MODULE
 * 
 * This file shows you the exact changes needed to enable the Poverty module in your Yii2 application.
 */

// ==============================================================================
// STEP 1: Update URL Manager Configuration
// ==============================================================================
// File: backend/config/main.php
// Add this to the 'components' array:

'urlManager' => [
    'enablePrettyUrl' => true,
    'showScriptName' => false,
    'rules' => [
        // ... your existing rules ...
        
        // Add these routes for Poverty module
        'GET,HEAD poverty' => 'poverty/index',
        'GET,HEAD poverty/view/<id:\d+>' => 'poverty/view',
        'GET,HEAD poverty/create' => 'poverty/create',
        'POST poverty/create' => 'poverty/create',
        'GET,HEAD poverty/update/<id:\d+>' => 'poverty/update',
        'POST poverty/update/<id:\d+>' => 'poverty/update',
        'POST poverty/delete/<id:\d+>' => 'poverty/delete',
        'GET,HEAD poverty/statistics' => 'poverty/statistics',
    ],
],

// ==============================================================================
// STEP 2: Run Database Migration
// ==============================================================================
// Open terminal/command prompt in your project root and run:

// For Windows:
// yii migrate

// For Linux/Mac:
// php yii migrate

// This creates the 'poverty' table with all necessary columns and indexes.

// ==============================================================================
// STEP 3: Add Menu Item (Optional)
// ==============================================================================
// File: backend/views/layouts/main.php
// Add this to your navigation menu:

/*
['label' => 'Poverty Management', 'url' => ['/poverty/index'], 'icon' => 'fa fa-users'],
*/

// ==============================================================================
// STEP 4: Update Permissions (If using RBAC)
// ==============================================================================
// Add these permissions to your RBAC system:
// - viewPoverty
// - createPoverty
// - updatePoverty
// - deletePoverty
// - viewPovertyStatistics

// Then in your PovertyController, update the access rules:

/*
'access' => [
    'class' => AccessControl::class,
    'rules' => [
        [
            'actions' => ['index', 'view', 'statistics'],
            'allow' => true,
            'roles' => ['viewPoverty'],
        ],
        [
            'actions' => ['create'],
            'allow' => true,
            'roles' => ['createPoverty'],
        ],
        [
            'actions' => ['update'],
            'allow' => true,
            'roles' => ['updatePoverty'],
        ],
        [
            'actions' => ['delete'],
            'allow' => true,
            'roles' => ['deletePoverty'],
        ],
    ],
],
*/

// ==============================================================================
// STEP 5: Access the Module
// ==============================================================================
// After completing the above steps, access your poverty module at:
// http://localhost/Non_goverment_websity/backend/web/poverty

// Available URLs:
// - List records: /poverty
// - View record: /poverty/view/1
// - Create record: /poverty/create
// - Edit record: /poverty/update/1
// - Delete record: /poverty/delete/1
// - Statistics: /poverty/statistics

// ==============================================================================
// TROUBLESHOOTING
// ==============================================================================

// Issue: "Module not found" error
// Solution: Make sure the controller file is in backend/controllers/PovertyController.php

// Issue: "Table 'poverty' doesn't exist"
// Solution: Run the migration: php yii migrate

// Issue: 404 when accessing /poverty
// Solution: Check URL manager configuration and ensure enablePrettyUrl is true

// Issue: "Access Denied" error
// Solution: Check if you're logged in. The module requires authentication.

// ==============================================================================
// SAMPLE DATA INSERTION (Optional)
// ==============================================================================
// To test the module with sample data, run this in your controller or console:

/*
$poverty = new Poverty();
$poverty->name = 'Sample Family';
$poverty->email = 'family@example.com';
$poverty->phone = '123-456-7890';
$poverty->address = '123 Sample Street';
$poverty->family_size = 5;
$poverty->monthly_income = 200;
$poverty->assistance_type = 'food';
$poverty->description = 'Sample poverty record for testing';
$poverty->status = Poverty::STATUS_ACTIVE;
$poverty->calculatePovertyLevel();
$poverty->created_by = Yii::$app->user->id;
$poverty->updated_by = Yii::$app->user->id;
$poverty->save();
*/

// ==============================================================================
// NOTES
// ==============================================================================
// 1. The Poverty model automatically tracks created_by and updated_by
// 2. Poverty levels are calculated automatically based on income and family size
// 3. All timestamps are handled by TimestampBehavior
// 4. The module includes input validation for all fields
// 5. Access is restricted to authenticated users by default
?>
