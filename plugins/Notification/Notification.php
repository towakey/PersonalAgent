<?php

namespace Plugins\Notification;

use App\Core\PluginInterface;
use App\Core\Settings;

class Notification implements PluginInterface {
    public function getName(): string {
        return 'Notification';
    }

    public function getDisplayName(): string {
        return 'Notifications';
    }

    public function renderWidget(): string {
        $notifications = $this->getAllNotifications();
        $html = '<div class="notification-widget">';
        if (empty($notifications)) {
            $html .= '<p>No new notifications.</p>';
        } else {
            $html .= '<ul class="notification-list">';
            foreach ($notifications as $notif) {
                $html .= '<li>';
                $html .= '<span class="badge">' . htmlspecialchars($notif['source']) . '</span> ';
                $html .= htmlspecialchars($notif['text']);
                $html .= '</li>';
            }
            $html .= '</ul>';
        }
        $html .= '</div>';
        return $html;
    }

    public function getNotifications(): array {
        return [];
    }

    private function getAllNotifications() {
        $notifications = [];
        
        // 1. GitHub (Direct implementation here as requested)
        $githubToken = Settings::get('github_token');
        if ($githubToken) {
            // Fetch GitHub Notifications
            // $notifications[] = ...
        }

        // 2. Get from other plugins
        // We need access to PluginManager. 
        // For simplicity, we'll assume this plugin is loaded after others or we can't easily access them without a global instance.
        // In a real app, we'd inject PluginManager.
        // Here, we will just rely on what we can fetch directly or mock.
        
        return $notifications;
    }
}
