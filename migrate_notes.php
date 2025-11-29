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

echo "Starting Notes Migration...\n";

try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS notes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        content TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )");
    echo "Created notes table.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "Migration Completed.\n";
