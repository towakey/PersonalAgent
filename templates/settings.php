<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Personal Agent</title>
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/style.css?v=<?= time() ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <button class="mobile-menu-toggle" onclick="document.querySelector('.sidebar').classList.toggle('active')">
            <i class="fas fa-bars"></i>
        </button>
        <aside class="sidebar">
            <div class="logo">
                <img src="<?= $baseUrl ?>/assets/images/logo.png" alt="Agent Logo" style="max-width: 100%; height: auto; border-radius: 50%;">
                <h2 style="margin-top: 10px;">Agent</h2>
            </div>
            <nav>
                <ul>
                    <li><a href="<?= $baseUrl ?>/"><i class="fas fa-home"></i> Dashboard</a></li>
                    <li><a href="<?= $baseUrl ?>/logs"><i class="fas fa-list"></i> Activity Logs</a></li>
                    <li><a href="<?= $baseUrl ?>/settings" class="active"><i class="fas fa-cog"></i> Settings</a></li>
                    <li><a href="<?= $baseUrl ?>/logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </nav>
        </aside>
        
        <main class="main-content">
            <header class="top-bar">
                <h1>Settings</h1>
            </header>

            <div class="settings-container">
                <!-- System Info -->
                <div class="widget" style="margin-bottom: 20px;">
                    <div class="widget-header">
                        <h3>System Information</h3>
                    </div>
                    <div class="form-group">
                        <label>System ID</label>
                        <input type="text" value="<?= htmlspecialchars(\App\Core\Settings::get('system_id', 'Not Set')) ?>" readonly style="background: rgba(0,0,0,0.3); color: #aaa;">
                    </div>
                    <?php
                        // Fetch current user UUID
                        // Assuming Session stores 'user_id' or we can fetch by username if stored
                        // For now, let's fetch the first admin or the user if we had auth details
                        // Since we don't have a full User model loaded here, let's do a quick query
                        $db = \App\Core\Database::getInstance();
                        // In a real app, use the logged-in user's ID. 
                        // For this demo, we'll just show the first user's UUID or 'Unknown'
                        $user = $db->fetch("SELECT uuid FROM users LIMIT 1"); 
                        $userUuid = $user['uuid'] ?? 'Unknown';
                    ?>
                    <div class="form-group">
                        <label>Your User ID</label>
                        <input type="text" value="<?= htmlspecialchars($userUuid) ?>" readonly style="background: rgba(0,0,0,0.3); color: #aaa;">
                    </div>
                </div>

                <!-- Import Settings -->
                <div class="widget" style="margin-bottom: 20px;">
                    <div class="widget-header">
                        <h3>Import Settings</h3>
                    </div>
                    <form method="POST" action="<?= $baseUrl ?>/settings" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Upload JSON File</label>
                            <input type="file" name="settings_json" accept=".json" required>
                            <p style="font-size: 0.8em; color: #aaa; margin-top: 5px;">
                                Upload a JSON file containing API settings. Keys should match the field names below (e.g., "twitter_consumer_key").
                            </p>
                        </div>
                        <button type="submit" class="btn-primary" style="margin-top: 10px;">Import</button>
                    </form>
                </div>

                <form method="POST" action="<?= $baseUrl ?>/settings">
                    <div class="widget">
                        <div class="widget-header">
                            <h3>Twitter API</h3>
                        </div>
                        <div class="form-group">
                            <label>Consumer Key</label>
                            <input type="text" name="twitter_consumer_key" value="<?= htmlspecialchars(\App\Core\Settings::get('twitter_consumer_key', '')) ?>">
                        </div>
                        <div class="form-group">
                            <label>Consumer Secret</label>
                            <input type="password" name="twitter_consumer_secret" value="<?= htmlspecialchars(\App\Core\Settings::get('twitter_consumer_secret', '')) ?>">
                        </div>
                        <div class="form-group">
                            <label>Access Token</label>
                            <input type="text" name="twitter_access_token" value="<?= htmlspecialchars(\App\Core\Settings::get('twitter_access_token', '')) ?>">
                        </div>
                        <div class="form-group">
                            <label>Access Secret</label>
                            <input type="password" name="twitter_access_secret" value="<?= htmlspecialchars(\App\Core\Settings::get('twitter_access_secret', '')) ?>">
                        </div>
                    </div>

                    <div class="widget" style="margin-top: 20px;">
                        <div class="widget-header">
                            <h3>Google API</h3>
                        </div>
                        <div class="form-group">
                            <label>Client ID</label>
                            <input type="text" name="google_client_id" value="<?= htmlspecialchars(\App\Core\Settings::get('google_client_id', '')) ?>">
                        </div>
                        <div class="form-group">
                            <label>Client Secret</label>
                            <input type="password" name="google_client_secret" value="<?= htmlspecialchars(\App\Core\Settings::get('google_client_secret', '')) ?>">
                        </div>
                    </div>

                    <div class="widget" style="margin-top: 20px;">
                        <div class="widget-header">
                            <h3>GitHub API</h3>
                        </div>
                        <div class="form-group">
                            <label>Personal Access Token</label>
                            <input type="password" name="github_token" value="<?= htmlspecialchars(\App\Core\Settings::get('github_token', '')) ?>">
                        </div>
                    </div>

                    <div style="margin-top: 20px;">
                        <button type="submit" class="btn-primary">Save Settings</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
