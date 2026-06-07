# NOG Poverty Management System - Quick Reference

## 📁 Files Created

```
backend/
├── models/
│   └── Poverty.php                          (Data model with validation)
├── controllers/
│   └── PovertyController.php                (CRUD operations)
└── views/
    └── poverty/
        ├── index.php                        (List records)
        ├── view.php                         (View single record)
        ├── create.php                       (Create form)
        ├── update.php                       (Edit form)
        ├── _form.php                        (Form partial)
        └── statistics.php                   (Statistics dashboard)

console/
└── migrations/
    └── m250522_000000_create_poverty_table.php

Root:
├── POVERTY_MODULE_README.md                 (Full documentation)
├── POVERTY_MODULE_SETUP.php                 (Setup instructions)
└── POVERTY_MODULE_EXAMPLES.php              (Code examples)
```

## 🚀 Quick Start

### 1. Create Database Table
```bash
php yii migrate
```

### 2. Update URL Routes
Edit `backend/config/main.php`:
```php
'poverty/<action>/<id:\d+>' => 'poverty/<action>',
'poverty/<action>' => 'poverty/<action>',
```

### 3. Access Module
Navigate to: `http://localhost/Non_goverment_websity/backend/web/poverty`

## 📋 Available Routes

| Route | Action | Purpose |
|-------|--------|---------|
| `/poverty` | index | List all records |
| `/poverty/view/1` | view | View record details |
| `/poverty/create` | create | Create new record |
| `/poverty/update/1` | update | Edit record |
| `/poverty/delete/1` | delete | Delete record |
| `/poverty/statistics` | statistics | View statistics |

## 🗄️ Database Fields

- **id** - Record ID (auto-increment)
- **name** - Person/Family name
- **email** - Email address
- **phone** - Phone number
- **address** - Residential address
- **family_size** - Number of family members
- **monthly_income** - Monthly income in USD
- **poverty_level** - Level (extreme/moderate/mild)
- **assistance_type** - Food/Medical/Education/Housing/Financial/Vocational
- **description** - Situation description
- **status** - Active/Inactive/Processed
- **created_at** - Creation timestamp
- **updated_at** - Last update timestamp
- **created_by** - User ID who created
- **updated_by** - User ID who updated

## 💻 Model Methods

```php
// Get all poverty records
$records = Poverty::find()->all();

// Find by ID
$record = Poverty::findOne(1);

// Get extreme poverty cases
$extreme = Poverty::find()
    ->where(['poverty_level' => 'extreme'])
    ->all();

// Count records
$count = Poverty::find()->count();

// Calculate poverty level
$poverty = new Poverty();
$poverty->family_size = 4;
$poverty->monthly_income = 150;
$poverty->calculatePovertyLevel();
```

## 🎯 Key Features

✅ Full CRUD operations
✅ Automatic poverty level calculation
✅ Statistics dashboard with charts
✅ Filter and search functionality
✅ Audit logging (created_by, updated_by)
✅ Data validation
✅ Access control
✅ Pagination
✅ Responsive design

## 📊 Poverty Level Calculation

- **Extreme**: Income < $28.50/month (< $0.95/day per person)
- **Moderate**: Income < $57.00/month (< $1.90/day per person)
- **Mild**: Income ≥ $57.00/month

Based on World Bank poverty line of $1.90/person/day

## 🔐 Security Features

- Authentication required (logged-in users only)
- User ID tracking (who created/updated records)
- Input validation on all fields
- SQL injection prevention
- CSRF protection
- Secure password handling

## 📱 Controller Methods

```php
// List records
public function actionIndex()

// View single record
public function actionView($id)

// Create new record
public function actionCreate()

// Update existing record
public function actionUpdate($id)

// Delete record
public function actionDelete($id)

// View statistics
public function actionStatistics()
```

## 🎨 View Templates

- **index.php** - Grid view with sorting/filtering
- **view.php** - Detailed record view
- **create.php** - Create record form
- **update.php** - Edit record form
- **_form.php** - Reusable form component
- **statistics.php** - Dashboard with stats

## 🔄 Assistance Types

- `food` - Food Assistance
- `medical` - Medical Assistance
- `education` - Education Support
- `housing` - Housing Support
- `financial` - Financial Assistance
- `vocational` - Vocational Training

## 📊 Statistics Available

- Total records
- Extreme poverty count
- Moderate poverty count
- Mild poverty count
- Average monthly income
- Average family size
- Poverty level distribution

## 💡 Usage Examples

### Create New Record
```php
$poverty = new Poverty();
$poverty->name = 'John Doe';
$poverty->email = 'john@example.com';
$poverty->phone = '555-1234';
$poverty->address = '123 Main St';
$poverty->family_size = 4;
$poverty->monthly_income = 150;
$poverty->assistance_type = 'food';
$poverty->calculatePovertyLevel();
$poverty->save();
```

### Find Records
```php
// All records
$all = Poverty::find()->all();

// By poverty level
$extreme = Poverty::find()
    ->where(['poverty_level' => 'extreme'])
    ->all();

// By status
$active = Poverty::find()
    ->where(['status' => 'active'])
    ->all();
```

## 🔧 Configuration

Edit `backend/config/main.php`:

```php
'components' => [
    'urlManager' => [
        'enablePrettyUrl' => true,
        'showScriptName' => false,
        'rules' => [
            'poverty/<action>/<id:\d+>' => 'poverty/<action>',
            'poverty/<action>' => 'poverty/<action>',
        ],
    ],
],
```

## 📞 Support

For more information:
- Yii2 Docs: https://www.yiiframework.com/
- File: POVERTY_MODULE_README.md (full documentation)
- File: POVERTY_MODULE_EXAMPLES.php (code examples)
- File: POVERTY_MODULE_SETUP.php (setup guide)

## ✨ Next Steps

1. Run migration to create table
2. Update URL routes in config
3. Add menu item to navigation (optional)
4. Set up user permissions (optional)
5. Start creating poverty records
6. View statistics dashboard

---

**Created for:** Non-Government Organization (NGO) Poverty Management
**Framework:** Yii2 PHP
**Pattern:** MVC (Model-View-Controller)
