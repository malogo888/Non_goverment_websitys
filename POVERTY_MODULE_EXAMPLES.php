<?php
/**
 * POVERTY MODULE - COMPLETE GUIDE & CODE EXAMPLES
 * Non-Governmental Organization (NGO) Poverty Management System
 */

// ==============================================================================
// 1. DATABASE SCHEMA
// ==============================================================================
// The poverty table stores information about individuals/families in poverty

$tableSql = "
CREATE TABLE poverty (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  address VARCHAR(255) NOT NULL,
  family_size INT NOT NULL,
  monthly_income DECIMAL(10,2) NOT NULL,
  poverty_level ENUM('extreme', 'moderate', 'mild') DEFAULT 'moderate',
  assistance_type VARCHAR(100) NOT NULL,
  description LONGTEXT,
  status ENUM('active', 'inactive', 'processed') DEFAULT 'active',
  created_at INT,
  updated_at INT,
  created_by INT,
  updated_by INT,
  KEY idx_poverty_level (poverty_level),
  KEY idx_status (status),
  KEY idx_created_at (created_at),
  KEY idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";

// ==============================================================================
// 2. YIIN2 MODEL USAGE - Creating and Saving Records
// ==============================================================================

// Example 1: Create a new poverty record
$poverty = new Poverty();
$poverty->name = 'Ahmed Hassan';
$poverty->email = 'ahmed@example.com';
$poverty->phone = '+20-123-456-7890';
$poverty->address = '45 Main Street, Cairo, Egypt';
$poverty->family_size = 6;
$poverty->monthly_income = 180.50;
$poverty->assistance_type = 'food';
$poverty->description = 'Family struggling with food insecurity, needs immediate assistance';
$poverty->status = Poverty::STATUS_ACTIVE;
$poverty->calculatePovertyLevel(); // Auto-calculates based on income and family size
$poverty->created_by = Yii::$app->user->id;
$poverty->updated_by = Yii::$app->user->id;

if ($poverty->save()) {
    echo "Record created successfully with ID: " . $poverty->id;
}

// ==============================================================================
// 3. QUERYING RECORDS - Find Operations
// ==============================================================================

// Example 1: Get all records
$allRecords = Poverty::find()->all();

// Example 2: Find by ID
$record = Poverty::findOne(1);

// Example 3: Get all extreme poverty cases
$extremeCases = Poverty::find()
    ->where(['poverty_level' => Poverty::POVERTY_LEVEL_EXTREME])
    ->all();

// Example 4: Get records with multiple conditions
$results = Poverty::find()
    ->where([
        'poverty_level' => Poverty::POVERTY_LEVEL_EXTREME,
        'status' => Poverty::STATUS_ACTIVE
    ])
    ->orderBy('monthly_income ASC')
    ->all();

// Example 5: Count active records
$activeCount = Poverty::find()
    ->where(['status' => Poverty::STATUS_ACTIVE])
    ->count();

// Example 6: Get records needing food assistance
$foodAssistance = Poverty::find()
    ->where(['assistance_type' => 'food'])
    ->orderBy('family_size DESC')
    ->all();

// ==============================================================================
// 4. AGGREGATION QUERIES
// ==============================================================================

// Example 1: Average monthly income
$avgIncome = Poverty::find()
    ->select(['AVG(monthly_income) as avg_income'])
    ->asArray()
    ->one();
echo "Average Income: $" . $avgIncome['avg_income'];

// Example 2: Total records by poverty level
$levelStats = Poverty::find()
    ->select('poverty_level, COUNT(*) as count')
    ->groupBy('poverty_level')
    ->asArray()
    ->all();

// Example 3: Get assistance type distribution
$assistanceStats = Poverty::find()
    ->select('assistance_type, COUNT(*) as count')
    ->groupBy('assistance_type')
    ->asArray()
    ->all();

// Example 4: Calculate total family members in poverty
$totalFamilySize = Poverty::find()
    ->select(['SUM(family_size) as total_members'])
    ->asArray()
    ->one();

// Example 5: Get average family size by poverty level
$familySizeStats = Poverty::find()
    ->select('poverty_level, AVG(family_size) as avg_size')
    ->groupBy('poverty_level')
    ->asArray()
    ->all();

// ==============================================================================
// 5. FILTERING AND SEARCH
// ==============================================================================

// Example 1: Search by name (partial match)
$search = 'Ahmed';
$results = Poverty::find()
    ->where(['like', 'name', $search])
    ->all();

// Example 2: Search by email domain
$results = Poverty::find()
    ->where(['like', 'email', '%@gmail.com'])
    ->all();

// Example 3: Filter by income range
$results = Poverty::find()
    ->where(['>=', 'monthly_income', 100])
    ->andWhere(['<=', 'monthly_income', 300])
    ->all();

// Example 4: Get records created in last 30 days
$thirtyDaysAgo = time() - (30 * 24 * 60 * 60);
$recentRecords = Poverty::find()
    ->where(['>=', 'created_at', $thirtyDaysAgo])
    ->orderBy('created_at DESC')
    ->all();

// ==============================================================================
// 6. UPDATING RECORDS
// ==============================================================================

// Example 1: Update single record
$poverty = Poverty::findOne(1);
if ($poverty) {
    $poverty->status = Poverty::STATUS_PROCESSED;
    $poverty->updated_by = Yii::$app->user->id;
    $poverty->save();
}

// Example 2: Batch update (mark all processed)
Poverty::updateAll(
    ['status' => Poverty::STATUS_PROCESSED],
    ['poverty_level' => Poverty::POVERTY_LEVEL_EXTREME]
);

// ==============================================================================
// 7. DELETING RECORDS
// ==============================================================================

// Example 1: Delete single record
$poverty = Poverty::findOne(1);
if ($poverty) {
    $poverty->delete();
}

// Example 2: Delete multiple records
Poverty::deleteAll(['status' => Poverty::STATUS_INACTIVE]);

// ==============================================================================
// 8. CONTROLLER ACTION EXAMPLES
// ==============================================================================

class PovertyController extends Controller {
    
    // List all records with pagination
    public function actionIndex() {
        $dataProvider = new ActiveDataProvider([
            'query' => Poverty::find(),
            'pagination' => ['pageSize' => 20],
        ]);
        return $this->render('index', ['dataProvider' => $dataProvider]);
    }

    // Advanced search
    public function actionSearch($q = '') {
        $query = Poverty::find();
        
        if (!empty($q)) {
            $query->where(['like', 'name', $q])
                  ->orWhere(['like', 'email', $q])
                  ->orWhere(['like', 'address', $q]);
        }
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 20],
        ]);
        
        return $this->render('search', ['dataProvider' => $dataProvider]);
    }

    // Get statistics
    public function actionStatistics() {
        $stats = [
            'total' => Poverty::find()->count(),
            'extreme' => Poverty::find()->where(['poverty_level' => 'extreme'])->count(),
            'moderate' => Poverty::find()->where(['poverty_level' => 'moderate'])->count(),
            'mild' => Poverty::find()->where(['poverty_level' => 'mild'])->count(),
            'avg_income' => Poverty::find()->select('AVG(monthly_income)')->scalar(),
            'avg_family_size' => Poverty::find()->select('AVG(family_size)')->scalar(),
        ];
        return $this->asJson($stats);
    }

    // Export to CSV
    public function actionExportCsv() {
        $records = Poverty::find()->all();
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="poverty_records.csv"');
        
        $fp = fopen('php://output', 'w');
        
        // CSV header
        fputcsv($fp, [
            'ID', 'Name', 'Email', 'Phone', 'Address', 'Family Size',
            'Monthly Income', 'Poverty Level', 'Assistance Type', 'Status'
        ]);
        
        // CSV data
        foreach ($records as $record) {
            fputcsv($fp, [
                $record->id,
                $record->name,
                $record->email,
                $record->phone,
                $record->address,
                $record->family_size,
                $record->monthly_income,
                $record->getPovertyLevelLabel(),
                $record->getAssistanceTypeLabel(),
                $record->getStatusLabel(),
            ]);
        }
        
        fclose($fp);
        Yii::$app->end();
    }
}

// ==============================================================================
// 9. VALIDATION RULES (In Model)
// ==============================================================================

public function rules() {
    return [
        // Required fields
        [['name', 'email', 'phone', 'address', 'family_size', 'monthly_income', 'poverty_level', 'assistance_type'], 'required'],
        
        // Data types
        [['family_size', 'created_by', 'updated_by'], 'integer'],
        [['monthly_income'], 'number'],
        [['description'], 'string'],
        
        // String lengths
        [['name', 'email', 'address'], 'string', 'max' => 255],
        [['phone'], 'string', 'max' => 20],
        
        // Email validation
        [['email'], 'email'],
        
        // Enum validation
        [['poverty_level'], 'in', 'range' => ['extreme', 'moderate', 'mild']],
        [['status'], 'in', 'range' => ['active', 'inactive', 'processed']],
        
        // Phone format validation
        [['phone'], 'match', 'pattern' => '/^[0-9\-\+\s]+$/', 'message' => 'Invalid phone format'],
        
        // Custom validation
        [['monthly_income'], 'validateIncome'],
        [['family_size'], 'validateFamilySize'],
    ];
}

public function validateIncome($attribute, $params) {
    if ($this->$attribute < 0) {
        $this->addError($attribute, 'Income cannot be negative');
    }
}

public function validateFamilySize($attribute, $params) {
    if ($this->$attribute < 1 || $this->$attribute > 20) {
        $this->addError($attribute, 'Family size must be between 1 and 20');
    }
}

// ==============================================================================
// 10. USEFUL HELPER METHODS
// ==============================================================================

// Get statistics for dashboard
public static function getStatistics() {
    return [
        'total_records' => self::find()->count(),
        'extreme_poverty' => self::find()->where(['poverty_level' => 'extreme'])->count(),
        'moderate_poverty' => self::find()->where(['poverty_level' => 'moderate'])->count(),
        'mild_poverty' => self::find()->where(['poverty_level' => 'mild'])->count(),
        'active_records' => self::find()->where(['status' => 'active'])->count(),
        'total_people_affected' => self::find()->select('SUM(family_size) as total')->asArray()->one()['total'],
        'average_income' => self::find()->select('AVG(monthly_income) as avg')->asArray()->one()['avg'],
    ];
}

// Get records by priority
public static function getByPriority() {
    return self::find()
        ->where(['poverty_level' => 'extreme'])
        ->andWhere(['status' => 'active'])
        ->orderBy('monthly_income ASC, family_size DESC')
        ->all();
}

// ==============================================================================
// 11. ACCESSING VIA CONTROLLER ACTIONS
// ==============================================================================

// URL: /poverty/index
// Shows all records with pagination and filtering

// URL: /poverty/view/1
// Shows details for record with ID 1

// URL: /poverty/create
// Shows form to create new record

// URL: /poverty/update/1
// Shows form to edit record with ID 1

// URL: /poverty/delete/1
// Deletes record with ID 1

// URL: /poverty/statistics
// Shows poverty statistics dashboard

?>
