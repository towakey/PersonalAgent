<?php

namespace Plugins\TweetPost;

use App\Core\PluginInterface;
use App\Core\Settings;
use Abraham\TwitterOAuth\TwitterOAuth;

class TweetPost implements PluginInterface {
    public function getName(): string {
        return 'TweetPost';
    }

    public function getDisplayName(): string {
        return 'Tweet Post';
    }

    public function renderWidget(): string {
        // JavaScript for AJAX handling
        $js = <<<SCRIPT
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('tweet-post-form');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const textarea = form.querySelector('textarea');
            const button = form.querySelector('button');
            const messageDiv = document.getElementById('tweet-message');
            const text = textarea.value;

            button.disabled = true;
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Posting...';
            messageDiv.innerHTML = '';

            fetch('/PersonalAgent/public/api/plugin/TweetPost/post', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'tweet_text=' + encodeURIComponent(text)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    messageDiv.innerHTML = '<div class="alert success">Tweet posted successfully!</div>';
                    textarea.value = '';
                } else {
                    messageDiv.innerHTML = '<div class="alert error">Error: ' + data.error + '</div>';
                }
            })
            .catch(error => {
                messageDiv.innerHTML = '<div class="alert error">Network Error</div>';
            })
            .finally(() => {
                button.disabled = false;
                button.innerHTML = '<i class="fab fa-twitter"></i> Tweet';
            });
        });
    }
});
</script>
SCRIPT;

        $html = $js;
        $html .= '<div class="tweet-post-widget">';
        $html .= '<div id="tweet-message"></div>';
        $html .= '<form id="tweet-post-form">';
        $html .= '<div class="form-group">';
        $html .= '<textarea name="tweet_text" rows="3" placeholder="What\'s happening?" style="width: 100%; background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255, 255, 255, 0.1); color: white; padding: 10px; border-radius: 8px; resize: vertical;" required></textarea>';
        $html .= '</div>';
        $html .= '<button type="submit" class="btn-primary" style="margin-top: 10px;"><i class="fab fa-twitter"></i> Tweet</button>';
        $html .= '</form>';
        $html .= '</div>';
        
        return $html;
    }

    public function handleAjax($action, $postData, $user = null) {
        if ($action === 'post') {
            $text = $postData['tweet_text'] ?? '';
            if (empty($text)) {
                echo json_encode(['success' => false, 'error' => 'Empty text']);
                return;
            }
            
            $result = $this->postTweet($text);
            if ($result === true) {
                if ($user) {
                    \App\Core\Logger::log($user['id'], 'TWEET_POST', 'Posted tweet: ' . substr($text, 0, 30) . '...');
                }
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'error' => $result]);
            }
        }
    }

    public function getNotifications(): array {
        return [];
    }

    private function postTweet($text) {
        $consumerKey = Settings::get('twitter_consumer_key');
        $consumerSecret = Settings::get('twitter_consumer_secret');
        $accessToken = Settings::get('twitter_access_token');
        $accessSecret = Settings::get('twitter_access_secret');

        if (!$consumerKey || !$consumerSecret || !$accessToken || !$accessSecret) {
            return "API keys are missing.";
        }

        try {
            if (!class_exists('Abraham\TwitterOAuth\TwitterOAuth')) {
                return 'Twitter library not loaded.';
            }

            $connection = new TwitterOAuth($consumerKey, $consumerSecret, $accessToken, $accessSecret);
            $connection->setApiVersion('2');
            $result = $connection->post("tweets", ["text" => $text], true);

            if ($connection->getLastHttpCode() == 201) {
                return true;
            } else {
                $error = "API Error: " . $connection->getLastHttpCode();
                if (isset($result->detail)) {
                    $error .= " - " . $result->detail;
                } elseif (isset($result->title)) {
                    $error .= " - " . $result->title;
                }
                return $error;
            }
        } catch (\Throwable $e) {
            return $e->getMessage();
        }
    }
}
