<?php

namespace app\commands;

use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\helpers\Console;

/**
 * Command to set up activity log table in all databases
 */
class SetupActivityLogController extends Controller
{
    /**
     * Set up activity log table in all databases
     * 
     * @return int
     */
    public function actionIndex()
    {
        $this->stdout("Setting up activity log table in all databases...\n");
        
        try {
            // Get all databases
            $dbList = Yii::$app->db->createCommand("SHOW DATABASES LIKE 'db_%'")->queryColumn();
            $dbList[] = 'cms'; // Include main database
            
            $successCount = 0;
            $errorCount = 0;
            
            foreach ($dbList as $dbName) {
                try {
                    $this->stdout("Setting up activity log table in database: $dbName... ");
                    
                    $db = new \yii\db\Connection([
                        'dsn' => "mysql:host=localhost;dbname=$dbName",
                        'username' => Yii::$app->db->username,
                        'password' => Yii::$app->db->password,
                        'charset' => 'utf8mb4',
                    ]);
                    $db->open();
                    
                    // Create activity_log table
                    $sql = "
                    CREATE TABLE IF NOT EXISTS `activity_log` (
                      `id` int NOT NULL AUTO_INCREMENT,
                      `action` varchar(100) NOT NULL,
                      `user_id` int DEFAULT NULL,
                      `username` varchar(255) DEFAULT NULL,
                      `email` varchar(255) DEFAULT NULL,
                      `role` varchar(50) DEFAULT NULL,
                      `database_name` varchar(100) DEFAULT NULL,
                      `details` text,
                      `ip_address` varchar(45) DEFAULT NULL,
                      `user_agent` text,
                      `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
                      `status` enum('success','error','warning') DEFAULT 'success',
                      PRIMARY KEY (`id`),
                      KEY `idx_created_at` (`created_at`),
                      KEY `idx_action` (`action`),
                      KEY `idx_user_id` (`user_id`),
                      KEY `idx_database_name` (`database_name`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
                    ";
                    
                    $db->createCommand($sql)->execute();
                    $db->close();
                    
                    $this->stdout("SUCCESS\n", Console::FG_GREEN);
                    $successCount++;
                    
                } catch (\Exception $e) {
                    $this->stdout("FAILED: " . $e->getMessage() . "\n", Console::FG_RED);
                    $errorCount++;
                }
            }
            
            $this->stdout("\nSetup completed:\n");
            $this->stdout("Successfully set up: $successCount databases\n", Console::FG_GREEN);
            if ($errorCount > 0) {
                $this->stdout("Failed to set up: $errorCount databases\n", Console::FG_RED);
            }
            
            return ExitCode::OK;
            
        } catch (\Exception $e) {
            $this->stderr("Error: " . $e->getMessage() . "\n", Console::FG_RED);
            return ExitCode::UNSPECIFIED_ERROR;
        }
    }
} 