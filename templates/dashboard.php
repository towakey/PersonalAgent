<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Agent Dashboard</title>
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/style.css?v=<?= time() ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        const APP_BASE_URL = "<?= $baseUrl ?>";
    </script>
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
                    <li><a href="<?= $baseUrl ?>/" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
                    <li><a href="<?= $baseUrl ?>/logs"><i class="fas fa-list"></i> Activity Logs</a></li>
                    <li><a href="<?= $baseUrl ?>/settings"><i class="fas fa-cog"></i> Settings</a></li>
                    <li><a href="<?= $baseUrl ?>/logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </nav>
        </aside>
        
        <main class="main-content">
            <header class="top-bar">
                <h1>Dashboard</h1>
                <div class="user-info">
                    <span>Welcome, User</span>
                </div>
            </header>

            <div class="widgets-grid">
                <?php foreach ($plugins as $plugin): ?>
                    <div class="widget">
                        <div class="widget-header">
                            <h3><?= htmlspecialchars($plugin->getDisplayName()) ?></h3>
                        </div>
                        <div class="widget-content">
                            <?= $plugin->renderWidget() ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </main>
    </div>
</body>
</html>
