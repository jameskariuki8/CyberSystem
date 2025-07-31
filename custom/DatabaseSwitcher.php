<?php
namespace app\custom;

use Yii;

class DatabaseSwitcher
{
    public static function switchToDatabase($dbName)
{
    $db = Yii::$app->db;

    // Close current connection if active
    if ($db->isActive) {
        $db->close();
    }

    // Configure new connection
    $db->dsn = "mysql:host=localhost;dbname={$dbName}";
    $db->username = 'root'; // Update with your credentials
    $db->password = '';     // Update with your credentials
    $db->charset = 'utf8';

    try {
        $db->open();
        Yii::info("Successfully switched to database: {$dbName}", __METHOD__);
        return true;
    } catch (\Exception $e) {
        Yii::error("Failed to switch to database {$dbName}: " . $e->getMessage(), __METHOD__);
        throw $e;
    }
}
}
