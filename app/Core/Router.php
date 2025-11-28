<?php

namespace App\Core;

class Router {
    protected $routes = [];

    public function get($path, $callback) {
        $this->routes['GET'][$path] = $callback;
    }

    public function post($path, $callback) {
        $this->routes['POST'][$path] = $callback;
    }

    public function dispatch($uri) {
        // Basic routing logic
        // Strip query string
        $path = parse_url($uri, PHP_URL_PATH);
        // Remove script name if present (e.g. /index.php)
        $scriptName = dirname($_SERVER['SCRIPT_NAME']);
        if ($scriptName !== '/' && strpos($path, $scriptName) === 0) {
            $path = substr($path, strlen($scriptName));
        }
        if ($path === '') {
            $path = '/';
        }

        // Check if installer is needed (handled in index.php, but double check here if needed)
        
        echo "Requested Path: " . htmlspecialchars($path);
    }
}
