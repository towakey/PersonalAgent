<?php

namespace App\Core;

class PluginManager {
    protected $plugins = [];

    public function loadPlugins() {
        $pluginDir = BASE_PATH . '/plugins';
        if (!is_dir($pluginDir)) {
            return;
        }

        $dirs = array_filter(glob($pluginDir . '/*'), 'is_dir');
        foreach ($dirs as $dir) {
            $pluginName = basename($dir);
            $className = "Plugins\\$pluginName\\$pluginName";
            $file = $dir . "/$pluginName.php";

            if (file_exists($file)) {
                require_once $file;
                if (class_exists($className)) {
                    $plugin = new $className();
                    if ($plugin instanceof PluginInterface) {
                        $this->plugins[$pluginName] = $plugin;
                    }
                }
            }
        }
    }

    public function getPlugins() {
        return $this->plugins;
    }

    public function getPlugin($name) {
        return $this->plugins[$name] ?? null;
    }

    public function getNotifications() {
        $notifications = [];
        foreach ($this->plugins as $plugin) {
            $notifications = array_merge($notifications, $plugin->getNotifications());
        }
        return $notifications;
    }
}
