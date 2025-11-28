<?php
require_once __DIR__ . '/vendor/autoload.php';

use App\Core\Database;
use App\Core\Settings;

define('BASE_PATH', __DIR__);

// Load Config
if (!file_exists(BASE_PATH . '/config/config.php')) {
    die("Config not found. Please install first.");
}
$config = require BASE_PATH . '/config/config.php';

// Connect DB
Database::connect($config['db']);
$db = Database::getInstance();
$pdo = $db->getPdo();

echo "Starting Migration...\n";

// 1. Add UUID to users table
try {
    // Check if column exists
    $stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'uuid'");
    if ($stmt->rowCount() == 0) {
        echo "Adding uuid column to users table...\n";
        $pdo->exec("ALTER TABLE users ADD COLUMN uuid CHAR(36) NOT NULL AFTER id");
        $pdo->exec("ALTER TABLE users ADD UNIQUE INDEX (uuid)");
        
        // Generate UUID for existing users
        $users = $db->fetchAll("SELECT id FROM users");
        foreach ($users as $user) {
            $uuid = generate_uuid();
            $db->query("UPDATE users SET uuid = ? WHERE id = ?", [$uuid, $user['id']]);
            echo "Generated UUID for user ID {$user['id']}: $uuid\n";
        }
    } else {
        echo "uuid column already exists in users table.\n";
    }
} catch (Exception $e) {
    echo "Error updating users table: " . $e->getMessage() . "\n";
}

// 2. Generate System ID
$systemId = Settings::get('system_id');
if (!$systemId) {
    $systemId = generate_uuid();
    Settings::set('system_id', $systemId);
    echo "Generated System ID: $systemId\n";
} else {
    echo "System ID already exists: $systemId\n";
}

echo "Migration Completed.\n";

function generate_uuid() {
    return sprintf(
        '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
        mt_rand(0, 0xffff), mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0x0fff) | 0x4000,
        mt_rand(0, 0x3fff) | 0x8000,
        mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
    );
}
