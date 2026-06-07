# NOG Poverty Management System - Yii2 MVC Implementation

This is a complete MVC implementation for managing poverty records for Non-Governmental Organizations (NGOs) using Yii2 framework.

## System Components

### 1. **Model** (`backend/models/Poverty.php`)
The Poverty model handles:
- Data validation
- Database operations
- Automatic poverty level calculation based on income and family size
- Helper methods for data display

**Key Features:**
- Poverty levels: Extreme, Moderate, Mild
- Assistance types: Food, Medical, Education, Housing, Financial, Vocational
- Status management: Active, Inactive, Processed
- Timestamps for created/updated tracking
- Automatic poverty level calculation

### 2. **Controller** (`backend/controllers/PovertyController.php`)
The PovertyController implements CRUD operations:
- **actionIndex()** - List all poverty records with filtering
- **actionView()** - View single record details
- **actionCreate()** - Create new poverty record
- **actionUpdate()** - Edit existing record
- **actionDelete()** - Delete record
- **actionStatistics()** - View poverty statistics

**Features:**
- Access control for authenticated users
- Automatic audit logging (created_by, updated_by)
- Flash messages for user feedback
- Statistics aggregation

### 3. **Views**
- `index.php` - Grid view with sorting and filtering
- `view.php` - Single record detail view
- `create.php` - Create new record form
- `update.php` - Edit record form
- `_form.php` - Reusable form partial
- `statistics.php` - Dashboard with poverty statistics

## Installation & Setup

### Step 1: Run Migration
Create the database table:
```bash
php yii migrate
```

### Step 2: Update Backend Config
Add route to `backend/config/main.php`:
```php
'urlManager' => [
    'enablePrettyUrl' => true,
    'showScriptName' => false,
    'rules' => [
        // ... existing rules
        'poverty/<action>/<id:\d+>' => 'poverty/<action>',
        'poverty/<action>' => 'poverty/<action>',
    ],
],
```

### Step 3: Access the Module
Navigate to:
```
http://yourdomain/backend/poverty
```

## Usage Examples

### Creating a Poverty Record Programmatically
```php
$poverty = new Poverty();
$poverty->name = 'John Doe';
$poverty->email = 'john@example.com';
$poverty->phone = '555-1234';
$poverty->address = '123 Main St';
$poverty->family_size = 4;
$poverty->monthly_income = 150;
$poverty->assistance_type = 'food';
$poverty->description = 'Family needs food assistance';
$poverty->calculatePovertyLevel(); // Auto-calculate
$poverty->save();
```

### Querying Poverty Records
```php
// Get all extreme poverty cases
$extremeCases = Poverty::find()
    ->where(['poverty_level' => Poverty::POVERTY_LEVEL_EXTREME])
    ->all();

// Get all active records
$active = Poverty::find()
    ->where(['status' => Poverty::STATUS_ACTIVE])
    ->count();

// Get records by assistance type
$foodAssistance = Poverty::find()
    ->where(['assistance_type' => 'food'])
    ->all();
```

## Database Schema

| Column | Type | Description |
|--------|------|-------------|
| id | int | Primary Key |
| name | varchar(255) | Name of person/family |
| email | varchar(255) | Email address |
| phone | varchar(20) | Phone number |
| address | varchar(255) | Residential address |
| family_size | int | Number of family members |
| monthly_income | decimal(10,2) | Monthly income in dollars |
| poverty_level | enum | Extreme/Moderate/Mild |
| assistance_type | varchar(100) | Type of assistance needed |
| description | text | Situation description |
| status | enum | Active/Inactive/Processed |
| created_at | int | Creation timestamp |
| updated_at | int | Last update timestamp |
| created_by | int | User ID who created |
| updated_by | int | User ID who last updated |

## Poverty Level Calculation

The system automatically calculates poverty level based on:
- **World Bank poverty line**: $1.90 per person per day
- **Calculation**: 
  - Extreme: Income < 50% of poverty line × family size
  - Moderate: Income < 100% of poverty line × family size
  - Mild: Income >= poverty line

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/poverty` | List all records |
| GET | `/poverty/view/<id>` | View single record |
| GET | `/poverty/create` | Create form |
| POST | `/poverty/create` | Store new record |
| GET | `/poverty/update/<id>` | Edit form |
| POST | `/poverty/update/<id>` | Update record |
| POST | `/poverty/delete/<id>` | Delete record |
| GET | `/poverty/statistics` | View statistics |

## Features

✅ Full CRUD operations
✅ Data validation
✅ Automatic calculations
✅ Statistics dashboard
✅ Filter and search
✅ Pagination
✅ Audit logging
✅ Access control
✅ Responsive design
✅ Flash messages

## Security

- Access restricted to authenticated users
- Timestamps track who made changes
- CSRF protection via Yii2
- Input validation on all fields
- SQL injection prevention via AR

## Extending the System

### Add Custom Status
Edit `Poverty::getStatuses()` in the model:
```php
const STATUS_PENDING_REVIEW = 'pending_review';

public static function getStatuses()
{
    return [
        // ... existing statuses
        self::STATUS_PENDING_REVIEW => 'Pending Review',
    ];
}
```

### Add Export Functionality
Add to controller:
```php
public function actionExport()
{
    // Generate CSV/PDF export
}
```

### Add Advanced Reports
Create new action:
```php
public function actionReport()
{
    // Custom reporting logic
}
```

## File Structure
```
backend/
├── models/
│   └── Poverty.php
├── controllers/
│   └── PovertyController.php
├── views/
│   └── poverty/
│       ├── index.php
│       ├── view.php
│       ├── create.php
│       ├── update.php
│       ├── _form.php
│       └── statistics.php
console/
└── migrations/
    └── m250522_000000_create_poverty_table.php
```

## Support

For more information on Yii2 development, visit: https://www.yiiframework.com/
