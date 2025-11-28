<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Logs - Personal Agent</title>
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/style.css?v=<?= time() ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .log-table {
            width: 100%;
            border-collapse: collapse;
            color: #fff;
        }
        .log-table th, .log-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .log-table th {
            background: rgba(255, 255, 255, 0.05);
            font-weight: 600;
        }
        .log-table tr:hover {
            background: rgba(255, 255, 255, 0.02);
        }
        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-login { background: #3b82f6; color: white; }
        .badge-logout { background: #64748b; color: white; }
        .badge-tweet { background: #1d9bf0; color: white; }
        .badge-settings { background: #f59e0b; color: white; }
    </style>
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
                    <li><a href="<?= $baseUrl ?>/logs" class="active"><i class="fas fa-list"></i> Activity Logs</a></li>
                    <li><a href="<?= $baseUrl ?>/settings"><i class="fas fa-cog"></i> Settings</a></li>
                    <li><a href="<?= $baseUrl ?>/logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </nav>
        </aside>
        
        <main class="main-content">
            <header class="top-bar">
                <h1>Activity Logs</h1>
                <div class="user-info">
                    <span><?= htmlspecialchars($user['username']) ?> (<?= htmlspecialchars($user['role']) ?>)</span>
                </div>
            </header>

            <div class="widget">
                <div class="widget-header">
                    <h3>Recent Activities</h3>
                </div>
                <div class="widget-content" style="overflow-x: auto;">
                    <table class="log-table">
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>User</th>
                                <th>Action</th>
                                <th>Description</th>
                                <th>IP</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($logs)): ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; padding: 20px;">No logs found.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($logs as $log): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($log['created_at']) ?></td>
                                        <td><?= htmlspecialchars($log['username']) ?></td>
                                        <td>
                                            <?php
                                                $class = 'badge';
                                                if (strpos($log['action'], 'LOGIN') !== false) $class .= ' badge-login';
                                                elseif (strpos($log['action'], 'LOGOUT') !== false) $class .= ' badge-logout';
                                                elseif (strpos($log['action'], 'TWEET') !== false) $class .= ' badge-tweet';
                                                elseif (strpos($log['action'], 'SETTINGS') !== false) $class .= ' badge-settings';
                                            ?>
                                            <span class="<?= $class ?>"><?= htmlspecialchars($log['action']) ?></span>
                                        </td>
                                        <td><?= htmlspecialchars($log['description']) ?></td>
                                        <td><?= htmlspecialchars($log['ip_address']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
