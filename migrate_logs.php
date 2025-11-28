<?php
require_once __DIR__ . '/vendor/autoload.php';

use App\Core\Database;

define('BASE_PATH', __DIR__);

// Load Config
if (!file_exists(BASE_PATH . '/config/config.php')) {
    die("Config not found. Please install first.");
}
$config = require BASE_PATH . '/config/config.php';

// Connect DB
Database::connect($config['db']);
$pdo = Database::getInstance()->getPdo();

echo "Starting Log Migration...\n";

try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS activity_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        action VARCHAR(50) NOT NULL,
        description TEXT,
        ip_address VARCHAR(45),
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )");
    echo "Created activity_logs table.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "Migration Completed.\n";
