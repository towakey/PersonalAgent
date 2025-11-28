<?php

namespace App\Core;

class Logger {
    public static function log($userId, $action, $description = '') {
        $db = Database::getInstance();
        $pdo = $db->getPdo();
        
        $ip = $_SERVER['REMOTE_ADDR'] ?? null;
        
        $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, description, ip_address) VALUES (?, ?, ?, ?)");
        $stmt->execute([$userId, $action, $description, $ip]);
    }

    public static function getLogs($userId = null, $limit = 100) {
        $db = Database::getInstance();
        $pdo = $db->getPdo();
        
        if ($userId) {
            $stmt = $pdo->prepare("SELECT l.*, u.username FROM activity_logs l JOIN users u ON l.user_id = u.id WHERE l.user_id = ? ORDER BY l.created_at DESC LIMIT ?");
            $stmt->bindValue(1, $userId, \PDO::PARAM_INT);
            $stmt->bindValue(2, $limit, \PDO::PARAM_INT);
            $stmt->execute();
        } else {
            $stmt = $pdo->prepare("SELECT l.*, u.username FROM activity_logs l JOIN users u ON l.user_id = u.id ORDER BY l.created_at DESC LIMIT ?");
            $stmt->bindValue(1, $limit, \PDO::PARAM_INT);
            $stmt->execute();
        }
        
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
