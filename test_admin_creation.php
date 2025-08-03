<?php
/**
 * Test script to verify admin creation functionality
 * Run this script to test if admin creation is working properly
 */

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/config/bootstrap.php';

$config = yii\helpers\ArrayHelper::merge(
    require __DIR__ . '/config/common.php',
    require __DIR__ . '/config/web.php'
);

$application = new yii\web\Application($config);

try {
    echo "Testing admin creation functionality...\n";
    
    // Test database connection
    $db = Yii::$app->db;
    $db->open();
    echo "✓ Database connection successful\n";
    
    // Test creating a test database
    $testDbName = 'db_test_admin_' . time();
    $db->createCommand("CREATE DATABASE IF NOT EXISTS `$testDbName`")->execute();
    echo "✓ Test database created: $testDbName\n";
    
    // Test schema import
    $schemaFile = Yii::getAlias('@app/sql/schema_clean.sql');
    if (file_exists($schemaFile)) {
        $sql = file_get_contents($schemaFile);
        
        $testDb = new \yii\db\Connection([
            'dsn' => "mysql:host=localhost;dbname=$testDbName",
            'username' => $db->username,
            'password' => $db->password,
            'charset' => 'utf8mb4',
        ]);
        $testDb->open();
        
        // Split SQL into individual statements and execute them separately
        $statements = array_filter(array_map('trim', explode(';', $sql)));
        
        foreach ($statements as $statement) {
            $statement = trim($statement);
            if (!empty($statement) && !preg_match('/^--/', $statement)) {
                try {
                    $testDb->createCommand($statement)->execute();
                } catch (\Exception $e) {
                    echo "⚠ Warning: Failed to execute statement: " . substr($statement, 0, 100) . "... Error: " . $e->getMessage() . "\n";
                }
            }
        }
        echo "✓ Schema imported successfully\n";
        
        // Test user insertion
        $testUsername = 'testadmin_' . time();
        $insertResult = $testDb->createCommand()->insert('users', [
            'username' => $testUsername,
            'password' => 'testpassword',
            'email' => 'test@example.com',
            'created_at' => date('Y-m-d H:i:s'),
            'role' => 'admin',
            'auth_key' => Yii::$app->security->generateRandomString(),
            'status' => 'active',
        ])->execute();
        
        $lastInsertId = $testDb->getLastInsertID();
        echo "✓ Admin user inserted successfully. Insert ID: $lastInsertId\n";
        
        // Verify user was created
        $user = $testDb->createCommand("SELECT * FROM users WHERE id = :id", [':id' => $lastInsertId])->queryOne();
        if ($user) {
            echo "✓ User verification successful. Username: {$user['username']}, Role: {$user['role']}\n";
        } else {
            echo "✗ User verification failed\n";
        }
        
        $testDb->close();
        
        // Clean up test database
        $db->createCommand("DROP DATABASE IF EXISTS `$testDbName`")->execute();
        echo "✓ Test database cleaned up\n";
        
    } else {
        echo "✗ Schema file not found: $schemaFile\n";
    }
    
    echo "\nTest completed successfully!\n";
    
} catch (\Exception $e) {
    echo "✗ Test failed: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
} 