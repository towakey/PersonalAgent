<?php
require_once __DIR__ . '/vendor/autoload.php';
use App\Core\Database;

$config = require __DIR__ . '/config/config.php';
Database::connect($config['db']);
$db = Database::getInstance();

echo "Users in DB:\n";
$users = $db->fetchAll("SELECT * FROM users");
foreach ($users as $u) {
    echo "ID: {$u['id']}, Username: {$u['username']}, Role: {$u['role']}\n";
}

$username = 'testuser';
$password = password_hash('password', PASSWORD_DEFAULT);
$uuid = 'test-uuid-' . time();

// Check if user exists
$user = $db->fetch("SELECT * FROM users WHERE username = ?", [$username]);

if ($user) {
    $db->query("UPDATE users SET password = ? WHERE username = ?", [$password, $username]);
    echo "Updated testuser password.\n";
} else {
    $db->query("INSERT INTO users (username, password, role, uuid) VALUES (?, ?, 'user', ?)", [$username, $password, $uuid]);
    echo "Created testuser.\n";
}
