<?php

namespace backend\controllers;

use yii\web\Controller;
use Yii;

class CheckController extends Controller
{
    public function actionForeignKeys()
    {
        $db = Yii::$app->db;
        
        $query = "SELECT CONSTRAINT_NAME, TABLE_NAME, COLUMN_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME 
                  FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
                  WHERE TABLE_SCHEMA = 'ngo_data_base' 
                  AND REFERENCED_TABLE_NAME IS NOT NULL 
                  ORDER BY TABLE_NAME, COLUMN_NAME";
        
        $result = $db->createCommand($query)->queryAll();
        
        echo "<h2>🔍 Foreign Keys in ngo_data_base</h2>";
        
        if (empty($result)) {
            echo "<p style='color: red;'><strong>❌ No foreign keys found!</strong></p>";
            echo "<p>Foreign key constraints may not be applied to the database.</p>";
        } else {
            echo "<table border='1' style='border-collapse: collapse; padding: 10px;'>";
            echo "<thead style='background-color: #667eea; color: white;'>";
            echo "<tr>
                    <th>Constraint Name</th>
                    <th>Table</th>
                    <th>Column (FK)</th>
                    <th>→</th>
                    <th>Referenced Table</th>
                    <th>Referenced Column (PK)</th>
                  </tr>";
            echo "</thead>";
            echo "<tbody>";
            
            foreach ($result as $row) {
                echo "<tr>";
                echo "<td><strong>" . htmlspecialchars($row['CONSTRAINT_NAME']) . "</strong></td>";
                echo "<td><strong>" . htmlspecialchars($row['TABLE_NAME']) . "</strong></td>";
                echo "<td style='color: #dc3545;'>" . htmlspecialchars($row['COLUMN_NAME']) . "</td>";
                echo "<td style='font-weight: bold;'>→</td>";
                echo "<td><strong>" . htmlspecialchars($row['REFERENCED_TABLE_NAME']) . "</strong></td>";
                echo "<td style='color: #28a745;'>" . htmlspecialchars($row['REFERENCED_COLUMN_NAME']) . "</td>";
                echo "</tr>";
            }
            
            echo "</tbody>";
            echo "</table>";
            echo "<p style='margin-top: 20px;'><strong>✅ Total Foreign Keys Found: " . count($result) . "</strong></p>";
        }
    }
}
?>
