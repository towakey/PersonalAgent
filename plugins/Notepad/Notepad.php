<?php

namespace Plugins\Notepad;

use App\Core\PluginInterface;
use App\Core\Database;
use App\Core\Session;

class Notepad implements PluginInterface {
    public function getName(): string {
        return 'Notepad';
    }

    public function getDisplayName(): string {
        return 'Notepad';
    }

    public function renderWidget(): string {
        $user = Session::get('user');
        $notes = $this->getNotes($user['id']);
        $uniqueId = 'notepad-' . uniqid();
        
        // CSS for Twitter-like UI
        $css = '
        <style>
            .notepad-widget {
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
                background: #fff;
                /* border-radius: 15px; */ /* Dashboard widget already has border/radius usually, but lets keep it clean */
                /* border: 1px solid #eff3f4; */
                max-width: 100%;
                margin: 0 auto;
            }
            .notepad-header {
                padding: 15px;
                border-bottom: 1px solid #eff3f4;
                font-weight: bold;
                font-size: 19px;
                display: none; /* Widget header already exists in dashboard */
            }
            .notepad-input-area {
                padding: 10px 0;
                border-bottom: 1px solid #eff3f4;
                display: flex;
            }
            .notepad-form {
                flex-grow: 1;
            }
            .notepad-textarea {
                width: 100%;
                border: none;
                resize: none;
                font-size: 16px;
                outline: none;
                margin-bottom: 10px;
                font-family: inherit;
                padding: 10px 0;
            }
            .notepad-footer {
                display: flex;
                justify-content: flex-end;
            }
            .notepad-btn {
                background-color: #1d9bf0;
                color: white;
                border: none;
                border-radius: 9999px;
                padding: 8px 16px;
                font-weight: bold;
                cursor: pointer;
                font-size: 14px;
                transition: background-color 0.2s;
            }
            .notepad-btn:hover {
                background-color: #1a8cd8;
            }
            .notepad-btn:disabled {
                opacity: 0.5;
                cursor: default;
            }
            .notepad-note-item {
                padding: 15px 0;
                border-bottom: 1px solid #eff3f4;
                display: flex;
                transition: background-color 0.2s;
            }
            .notepad-note-item:hover {
                background-color: rgba(0,0,0,0.03);
            }
            .notepad-note-content {
                flex-grow: 1;
            }
            .notepad-note-header {
                margin-bottom: 2px;
            }
            .notepad-note-author {
                font-weight: bold;
                color: #0f1419;
            }
            .notepad-note-time {
                color: #536471;
                font-size: 14px;
            }
            .notepad-note-text {
                color: #0f1419;
                font-size: 15px;
                line-height: 20px;
                white-space: pre-wrap;
                word-break: break-word;
            }
            .notepad-list {
                max-height: 400px;
                overflow-y: auto;
                scrollbar-width: thin;
            }
        </style>
        ';

        $html = $css . '<div class="notepad-widget" id="' . $uniqueId . '">';
        
        // Input Area
        $html .= '<div class="notepad-input-area">';
        //$html .= '<div class="notepad-avatar" style="background-image: url(\'https://ui-avatars.com/api/?name=' . urlencode($user['username']) . '&background=random\'); background-size: cover;"></div>';
        $html .= '<div class="notepad-form">';
        $html .= '<textarea class="notepad-textarea" placeholder="What\'s happening?" rows="2"></textarea>';
        $html .= '<div class="notepad-footer">';
        $html .= '<button class="notepad-btn" type="button" onclick="postNote(\'' . $uniqueId . '\')">write</button>';
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div>';
        
        // List Area
        $html .= '<div class="notepad-list">';
        $html .= $this->renderNotesList($notes);
        $html .= '</div>';
        
        // Script
        $html .= '<script>
            if (typeof postNote === "undefined") {
                window.postNote = function(widgetId) {
                    const widget = document.getElementById(widgetId);
                    const textarea = widget.querySelector(".notepad-textarea");
                    const btn = widget.querySelector(".notepad-btn");
                    const list = widget.querySelector(".notepad-list");
                    
                    const content = textarea.value.trim();
                    if (!content) return;
                    
                    btn.disabled = true;
                    
                    const formData = new FormData();
                    formData.append("action", "add");
                    formData.append("content", content);
                    
                    fetch(APP_BASE_URL + "/api/plugin/Notepad/add", {
                        method: "POST",
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            textarea.value = "";
                            // Refresh list
                            return fetch(APP_BASE_URL + "/api/plugin/Notepad/refresh", {
                                method: "POST",
                                body: new FormData() // Empty body for refresh
                            });
                        } else {
                            alert("Error: " + (data.error || "Unknown error"));
                        }
                    })
                    .then(response => response ? response.json() : null)
                    .then(data => {
                        if (data && data.html) {
                            list.innerHTML = data.html;
                        }
                    })
                    .catch(error => console.error("Error:", error))
                    .finally(() => {
                        btn.disabled = false;
                    });
                };
            }
        </script>';
        
        $html .= '</div>';
        return $html;
    }

    public function handleAjax(string $action, array $postData, array $user): void {
        $db = Database::getInstance();
        
        if ($action === 'add') {
            $content = trim($postData['content'] ?? '');
            if ($content) {
                try {
                    $db->query("INSERT INTO notes (user_id, content) VALUES (?, ?)", [$user['id'], $content]);
                    echo json_encode(['success' => true]);
                } catch (\Exception $e) {
                    echo json_encode(['error' => $e->getMessage()]);
                }
            } else {
                echo json_encode(['error' => 'Empty content']);
            }
            exit;
        }
        
        if ($action === 'refresh') {
            $notes = $this->getNotes($user['id']);
            echo json_encode(['html' => $this->renderNotesList($notes)]);
            exit;
        }
    }

    private function getNotes($userId) {
        $db = Database::getInstance();
        return $db->fetchAll("SELECT * FROM notes WHERE user_id = ? ORDER BY created_at DESC", [$userId]);
    }

    private function renderNotesList(array $notes): string {
        $html = '';
        if (empty($notes)) {
            $html .= '<div style="padding: 20px; text-align: center; color: #536471;">No notes yet.</div>';
        } else {
            $user = Session::get('user');
            foreach ($notes as $note) {
                $html .= '<div class="notepad-note-item">';
                //$html .= '<div class="notepad-avatar" style="background-image: url(\'https://ui-avatars.com/api/?name=' . urlencode($user['username']) . '&background=random\'); background-size: cover;"></div>';
                $html .= '<div class="notepad-note-content">';
                $html .= '<div class="notepad-note-header">';
                $html .= '<span class="notepad-note-author">' . htmlspecialchars($user['username']) . '</span> ';
                $html .= '<span class="notepad-note-time">· ' . $this->timeAgo($note['created_at']) . '</span>';
                $html .= '</div>';
                $html .= '<div class="notepad-note-text">' . nl2br(htmlspecialchars($note['content'])) . '</div>';
                $html .= '</div>';
                $html .= '</div>';
            }
        }
        return $html;
    }

    private function timeAgo($datetime) {
        $time = strtotime($datetime);
        $diff = time() - $time;
        
        if ($diff < 60) return 'Just now';
        if ($diff < 3600) return floor($diff / 60) . 'm';
        if ($diff < 86400) return floor($diff / 3600) . 'h';
        return date('M j', $time);
    }

    public function getNotifications(): array {
        return [];
    }
}
