<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;
use App\Core\Database;
use App\Core\Session;

// Define base path
define('BASE_PATH', dirname(__DIR__));

// Start session
Session::start();

// Check for configuration
if (!file_exists(BASE_PATH . '/config/config.php')) {
    // If config doesn't exist, route to installer
    $uri = $_SERVER['REQUEST_URI'];
    // Check if we are already on install.php or loading assets
    if (strpos($uri, '/install.php') === false && strpos($uri, '/assets') === false) {
        $baseDir = dirname($_SERVER['SCRIPT_NAME']);
        $baseDir = rtrim($baseDir, '/');
        header("Location: $baseDir/install.php");
        exit;
    }
} else {
    // Load configuration
    $config = require BASE_PATH . '/config/config.php';
    
// Initialize Database
    \App\Core\Database::connect($config['db']);
}

// Initialize Plugin Manager
$pluginManager = new \App\Core\PluginManager();
$pluginManager->loadPlugins();
$plugins = $pluginManager->getPlugins();

// Router Logic
$uri = $_SERVER['REQUEST_URI'];
$path = parse_url($uri, PHP_URL_PATH);

// Remove script name if present
$scriptName = dirname($_SERVER['SCRIPT_NAME']);
if ($scriptName !== '/' && strpos($path, $scriptName) === 0) {
    $path = substr($path, strlen($scriptName));
}
if ($path === '') {
    $path = '/';
}

$baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');

// Auth Check
$user = Session::get('user');
if (!$user && $path !== '/login') {
    header("Location: $baseUrl/login");
    exit;
}

if ($path === '/login') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        
        $db = \App\Core\Database::getInstance();
        $userRecord = $db->fetch("SELECT * FROM users WHERE username = ?", [$username]);
        
        if ($userRecord && password_verify($password, $userRecord['password'])) {
            Session::set('user', $userRecord);
            \App\Core\Logger::log($userRecord['id'], 'LOGIN', 'User logged in');
            header("Location: $baseUrl/");
            exit;
        } else {
            $error = "Invalid username or password";
            require BASE_PATH . '/templates/login.php';
            exit;
        }
    }
    require BASE_PATH . '/templates/login.php';
    exit;
}

if ($path === '/') {
    // Render Dashboard
    require BASE_PATH . '/templates/dashboard.php';
} elseif ($path === '/settings') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Handle JSON File Upload
        if (isset($_FILES['settings_json']) && $_FILES['settings_json']['error'] === UPLOAD_ERR_OK) {
            $jsonContent = file_get_contents($_FILES['settings_json']['tmp_name']);
            $settings = json_decode($jsonContent, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($settings)) {
                $count = 0;
                foreach ($settings as $key => $value) {
                    // Basic validation: ensure key is string and value is string/numeric
                    if (is_string($key) && (is_string($value) || is_numeric($value))) {
                        \App\Core\Settings::set($key, (string)$value);
                        $count++;
                    }
                }
                \App\Core\Logger::log($user['id'], 'SETTINGS_IMPORT', "Imported $count settings from JSON");
            } else {
                // Ideally show an error message, but for now just log it
                \App\Core\Logger::log($user['id'], 'SETTINGS_IMPORT_ERROR', 'Invalid JSON file');
            }
            header("Location: $baseUrl/settings");
            exit;
        }

        foreach ($_POST as $key => $value) {
            \App\Core\Settings::set($key, $value);
        }
        \App\Core\Logger::log($user['id'], 'SETTINGS_UPDATE', 'Updated settings');
        header("Location: $baseUrl/settings");
        exit;
    }
    require BASE_PATH . '/templates/settings.php';
} elseif ($path === '/logs') {
    $logs = [];
    if ($user['role'] === 'admin') {
        $logs = \App\Core\Logger::getLogs();
    } else {
        $logs = \App\Core\Logger::getLogs($user['id']);
    }
    require BASE_PATH . '/templates/logs.php';
} elseif (strpos($path, '/api/plugin/') === 0) {
    // Format: /api/plugin/{PluginName}/{Action}
    $parts = explode('/', trim($path, '/'));
    // parts: [0=>api, 1=>plugin, 2=>PluginName, 3=>Action]
    
    $pluginName = $parts[2] ?? null;
    $action = $parts[3] ?? null;

    if ($pluginName && $plugin = $pluginManager->getPlugin($pluginName)) {
        if (method_exists($plugin, 'handleAjax')) {
            header('Content-Type: application/json');
            // Inject User ID for logging inside plugins if needed
            $plugin->handleAjax($action, $_POST, $user); 
            exit;
        }
    }
    http_response_code(400);
    echo json_encode(['error' => 'Invalid plugin or action']);
    exit;
} elseif ($path === '/logout') {
    \App\Core\Logger::log($user['id'], 'LOGOUT', 'User logged out');
    Session::destroy();
    header("Location: $baseUrl/login");
    exit;
} else {
    http_response_code(404);
    echo "404 Not Found";
}
