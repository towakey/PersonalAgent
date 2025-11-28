<?php

namespace Plugins\Mail;

use App\Core\PluginInterface;
use App\Core\Settings;
use Google\Client;
use Google\Service\Gmail;

class Mail implements PluginInterface {
    public function getName(): string {
        return 'Mail';
    }

    public function getDisplayName(): string {
        return 'Gmail';
    }

    public function renderWidget(): string {
        $messages = $this->getMessages();
        $html = '<div class="mail-widget">';
        if (empty($messages)) {
            $html .= '<p>No new mails or API not configured.</p>';
        } else {
            $html .= '<ul class="mail-list">';
            foreach ($messages as $msg) {
                $html .= '<li>';
                $html .= '<strong>' . htmlspecialchars($msg['from']) . '</strong>: ';
                $html .= htmlspecialchars($msg['subject']);
                $html .= '</li>';
            }
            $html .= '</ul>';
        }
        $html .= '</div>';
        return $html;
    }

    public function getNotifications(): array {
        // Return unread count as notification
        $count = 0; // Implement count logic
        if ($count > 0) {
            return [[
                'source' => 'Gmail',
                'text' => "$count new emails"
            ]];
        }
        return [];
    }

    private function getMessages() {
        // Placeholder for Google API implementation
        // Real implementation requires OAuth2 flow which is complex to set up without user interaction
        // For this demo, we'll return mock data if keys are missing, or try to use API if present
        
        $clientId = Settings::get('google_client_id');
        if (!$clientId) {
            return [];
        }

        // ... Google API Logic ...
        return [];
    }
}
