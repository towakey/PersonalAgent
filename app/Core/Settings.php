<?php

namespace App\Core;

use PDO;

class Settings {
    public static function get($key, $default = null) {
        $db = Database::getInstance();
        $result = $db->fetch("SELECT setting_value FROM settings WHERE setting_key = ?", [$key]);
        return $result ? $result['setting_value'] : $default;
    }

    public static function set($key, $value) {
        $db = Database::getInstance();
        // Check if exists
        $exists = $db->fetch("SELECT id FROM settings WHERE setting_key = ?", [$key]);
        if ($exists) {
            $db->query("UPDATE settings SET setting_value = ? WHERE setting_key = ?", [$value, $key]);
        } else {
            $db->query("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)", [$key, $value]);
        }
    }
}
