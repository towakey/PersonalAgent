<?php

namespace Plugins\TimeLine;

use App\Core\PluginInterface;
use App\Core\Settings;
use Abraham\TwitterOAuth\TwitterOAuth;

class TimeLine implements PluginInterface {
    public function getName(): string {
        return 'TimeLine';
    }

    public function getDisplayName(): string {
        return 'Twitter TimeLine';
    }

    public function renderWidget(): string {
        $tweets = $this->getTweets();
        $uniqueId = 'timeline-' . uniqid();
        
        $html = '<div class="timeline-widget" id="' . $uniqueId . '">';
        $html .= '<div class="timeline-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">';
        $html .= '<span>Latest Tweets</span>';
        $html .= '<button class="refresh-btn" onclick="refreshTimeline(\'' . $uniqueId . '\')" style="background: none; border: none; cursor: pointer; color: #666;"><i class="fas fa-sync-alt"></i></button>';
        $html .= '</div>';
        
        $html .= '<div class="timeline-content">';
        $html .= $this->renderTweetList($tweets);
        $html .= '</div>';
        
        $html .= '<script>
            function refreshTimeline(widgetId) {
                const widget = document.getElementById(widgetId);
                const btn = widget.querySelector(".refresh-btn i");
                const content = widget.querySelector(".timeline-content");
                
                btn.classList.add("fa-spin");
                
                const formData = new FormData();
                formData.append("action", "refresh");
                
                fetch(APP_BASE_URL + "/api/plugin/TimeLine/refresh", {
                    method: "POST",
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.html) {
                        content.innerHTML = data.html;
                    } else if (data.error) {
                        console.error("Timeline Error:", data.error);
                    }
                })
                .catch(error => console.error("Error:", error))
                .finally(() => {
                    btn.classList.remove("fa-spin");
                });
            }
        </script>';
        
        $html .= '</div>';
        return $html;
    }

    public function handleAjax(string $action, array $postData, array $user): void {
        if ($action === 'refresh') {
            $tweets = $this->getTweets();
            echo json_encode(['html' => $this->renderTweetList($tweets)]);
            exit;
        }
    }

    private function renderTweetList(array $tweets): string {
        $html = '';
        if (empty($tweets)) {
            $html .= '<p>No tweets found or API not configured.</p>';
        } else {
            $html .= '<ul class="tweet-list">';
            foreach ($tweets as $tweet) {
                $html .= '<li>';
                $html .= '<strong>' . htmlspecialchars($tweet['user']) . '</strong>: ';
                $html .= htmlspecialchars($tweet['text']);
                $html .= '</li>';
            }
            $html .= '</ul>';
        }
        return $html;
    }

    public function getNotifications(): array {
        // In a real app, this would fetch mentions
        return [];
    }

    private function getTweets() {
        $consumerKey = Settings::get('twitter_consumer_key');
        $consumerSecret = Settings::get('twitter_consumer_secret');
        $accessToken = Settings::get('twitter_access_token');
        $accessSecret = Settings::get('twitter_access_secret');

        if (!$consumerKey || !$consumerSecret || !$accessToken || !$accessSecret) {
            return [];
        }

        try {
            // Check if class exists (composer might have failed)
            if (!class_exists('Abraham\TwitterOAuth\TwitterOAuth')) {
                return [['user' => 'System', 'text' => 'Twitter library not loaded.']];
            }

            $connection = new TwitterOAuth($consumerKey, $consumerSecret, $accessToken, $accessSecret);
            $connection->setApiVersion('2');
            
            // Get User ID first
            $me = $connection->get("users/me");
            if ($connection->getLastHttpCode() != 200) {
                throw new \Exception("Could not fetch user info: " . ($me->detail ?? 'Unknown Error'));
            }
            $userId = $me->data->id;

            // Get Timeline
            $content = $connection->get("users/{$userId}/timelines/reverse_chronological", ["max_results" => 5]);

            if ($connection->getLastHttpCode() == 200) {
                $tweets = [];
                if (isset($content->data)) {
                    foreach ($content->data as $tweet) {
                        $tweets[] = [
                            'user' => $me->data->name, // v2 timeline doesn't include user expansion by default without extra params, using 'me' for now
                            'text' => $tweet->text
                        ];
                    }
                }
                return $tweets;
            } else {
                // Return API Error
                $error = "API Error: " . $connection->getLastHttpCode();
                if (isset($content->detail)) {
                     $error .= " - " . $content->detail;
                }
                return [['user' => 'System', 'text' => $error]];
            }
        } catch (\Throwable $e) {
            return [['user' => 'Error', 'text' => $e->getMessage()]];
        }

        return [];
    }
}
