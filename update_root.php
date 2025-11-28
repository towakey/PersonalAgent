<?php
require_once __DIR__ . '/vendor/autoload.php';
use App\Core\Database;

$config = require __DIR__ . '/config/config.php';
Database::connect($config['db']);
$db = Database::getInstance();

$username = 'root';
$password = password_hash('password', PASSWORD_DEFAULT);

$db->query("UPDATE users SET password = ? WHERE username = ?", [$password, $username]);
echo "Updated root password.\n";
