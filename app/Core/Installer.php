<?php

namespace App\Core;

use PDO;
use PDOException;

class Installer {
    public function checkRequirements() {
        $requirements = [
            'php' => version_compare(PHP_VERSION, '8.0.0', '>='),
            'pdo' => extension_loaded('pdo'),
            'mysql' => extension_loaded('pdo_mysql'),
            'write_config' => is_writable(BASE_PATH . '/config'),
        ];
        return $requirements;
    }

    public function tryConnect($host, $db, $user, $pass) {
        try {
            $dsn = "mysql:host=$host;charset=utf8mb4";
            $pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ]);
            
            // Create database if not exists
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $pdo->exec("USE `$db`");
            
            return $pdo;
        } catch (PDOException $e) {
            return false;
        }
    }

    public function install($data) {
        $host = $data['db_host'];
        $name = $data['db_name'];
        $user = $data['db_user'];
        $pass = $data['db_pass'];
        
        $adminUser = $data['admin_user'];
        $adminPass = password_hash($data['admin_pass'], PASSWORD_DEFAULT);

        $pdo = $this->tryConnect($host, $name, $user, $pass);
        if (!$pdo) {
            throw new \Exception("Could not connect to database.");
        }

        // Create Tables
        $this->createTables($pdo);

        // Generate UUIDs
        $adminUuid = $this->generateUuid();
        $systemId = $this->generateUuid();

        // Create Admin User
        $stmt = $pdo->prepare("INSERT INTO users (username, password, role, uuid, created_at) VALUES (?, ?, 'admin', ?, NOW()) ON DUPLICATE KEY UPDATE password = VALUES(password)");
        $stmt->execute([$adminUser, $adminPass, $adminUuid]);

        // Set System ID
        $stmt = $pdo->prepare("INSERT IGNORE INTO settings (setting_key, setting_value) VALUES ('system_id', ?)");
        $stmt->execute([$systemId]);

        // Write Config
        $configContent = "<?php\n\nreturn [\n    'db' => [\n        'host' => '$host',\n        'database' => '$name',\n        'username' => '$user',\n        'password' => '$pass',\n        'charset' => 'utf8mb4',\n    ],\n    'app_url' => '{$_SERVER['HTTP_HOST']}',\n];\n";
        
        file_put_contents(BASE_PATH . '/config/config.php', $configContent);
        
        return true;
    }

    private function createTables($pdo) {
        // Users Table
        $pdo->exec("CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            uuid CHAR(36) NOT NULL UNIQUE,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role VARCHAR(20) DEFAULT 'user',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )");

        // Settings Table (Key-Value store for plugins)
        $pdo->exec("CREATE TABLE IF NOT EXISTS settings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            setting_key VARCHAR(100) NOT NULL UNIQUE,
            setting_value TEXT,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )");
    }

    private function generateUuid() {
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );
    }
}
