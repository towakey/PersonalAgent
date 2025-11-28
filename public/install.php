<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Installer;

define('BASE_PATH', dirname(__DIR__));

$installer = new Installer();
$requirements = $installer->checkRequirements();
$canInstall = !in_array(false, $requirements);
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $canInstall) {
    try {
        if ($installer->install($_POST)) {
            // Redirect to index.php (relative)
            header('Location: ./');
            exit;
        }
    } catch (Exception $e) {
        $message = $e->getMessage();
    }
}
$baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Agent Setup</title>
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
</head>
<body class="setup-body">
    <div class="setup-container">
        <header class="setup-header">
            <h1>Personal Agent</h1>
            <p>セットアップウィザード</p>
        </header>

        <?php if ($message): ?>
            <div class="alert alert-error"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <?php if (!$canInstall): ?>
            <div class="requirements-list">
                <h2>要件チェック</h2>
                <ul>
                    <li class="<?= $requirements['php'] ? 'success' : 'error' ?>">PHP 8.0+ <?= $requirements['php'] ? '✓' : '✗' ?></li>
                    <li class="<?= $requirements['pdo'] ? 'success' : 'error' ?>">PDO Extension <?= $requirements['pdo'] ? '✓' : '✗' ?></li>
                    <li class="<?= $requirements['mysql'] ? 'success' : 'error' ?>">MySQL Driver <?= $requirements['mysql'] ? '✓' : '✗' ?></li>
                    <li class="<?= $requirements['write_config'] ? 'success' : 'error' ?>">Config Writable <?= $requirements['write_config'] ? '✓' : '✗' ?></li>
                </ul>
                <p>サーバー環境を確認してください。</p>
            </div>
        <?php else: ?>
            <form method="POST" class="setup-form">
                <section>
                    <h2>データベース設定</h2>
                    <div class="form-group">
                        <label>ホスト名</label>
                        <input type="text" name="db_host" value="localhost" required>
                    </div>
                    <div class="form-group">
                        <label>データベース名</label>
                        <input type="text" name="db_name" value="personal_agent" required>
                    </div>
                    <div class="form-group">
                        <label>ユーザー名</label>
                        <input type="text" name="db_user" value="root" required>
                    </div>
                    <div class="form-group">
                        <label>パスワード</label>
                        <input type="password" name="db_pass">
                    </div>
                </section>

                <section>
                    <h2>管理者設定</h2>
                    <div class="form-group">
                        <label>ユーザー名</label>
                        <input type="text" name="admin_user" required>
                    </div>
                    <div class="form-group">
                        <label>パスワード</label>
                        <input type="password" name="admin_pass" required>
                    </div>
                </section>

                <button type="submit" class="btn-primary">インストール</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
