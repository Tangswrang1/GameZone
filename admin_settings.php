<?php
require 'config/database.php';
admin_required();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $action = $_POST['action'] ?? '';

    if ($action === 'site') {
        $name = trim($_POST['site_name'] ?? '');

        if ($name === '') {
            $error = 'Website name cannot be empty.';
        } else {
            $stmt = $pdo->prepare(
                "INSERT INTO settings(setting_key,setting_value)
                 VALUES('site_name',?)
                 ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)"
            );
            $stmt->execute([$name]);
            $message = 'Website settings updated.';
        }
    }

    if ($action === 'password') {
        $old = $_POST['old_password'] ?? '';
        $new = $_POST['new_password'] ?? '';

        $stmt = $pdo->prepare(
            "SELECT password FROM admins WHERE id=?"
        );
        $stmt->execute([$_SESSION['admin_id']]);
        $admin = $stmt->fetch();

        if (!$admin || !password_verify($old,$admin['password'])) {
            $error = 'Current password is incorrect.';
        } elseif (strlen($new) < 10) {
            $error = 'New password must be at least 10 characters.';
        } else {
            $stmt = $pdo->prepare(
                "UPDATE admins SET password=? WHERE id=?"
            );
            $stmt->execute([
                password_hash($new,PASSWORD_DEFAULT),
                $_SESSION['admin_id']
            ]);

            session_regenerate_id(true);
            $message = 'Admin password changed.';
        }
    }
}

$siteName = $pdo->query(
    "SELECT setting_value FROM settings WHERE setting_key='site_name'"
)->fetchColumn() ?: 'GAMEZONE';
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Website Settings</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="header">
<a class="logo" href="admin_dashboard.php">GAMEZONE</a>
<a class="btn btn-dark" href="admin_dashboard.php">Back</a>
</header>

<div class="container">
<h2 class="gold">Website Settings</h2>
<br>
<?php if ($message): ?><p class="gold"><?=e($message)?></p><?php endif; ?>
<?php if ($error): ?><p style="color:#ff7777"><?=e($error)?></p><?php endif; ?>

<div class="card">
<h3>Website Branding</h3>
<br>
<form method="POST">
<input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<input type="hidden" name="action" value="site">
<label>Website Name</label>
<input class="input" name="site_name" value="<?=e($siteName)?>" required>
<button class="btn">Save Settings</button>
</form>
</div>

<div class="card">
<h3>Change Admin Password</h3>
<br>
<form method="POST">
<input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<input type="hidden" name="action" value="password">

<label>Current Password</label>
<input class="input" type="password" name="old_password" required>

<label>New Password</label>
<input class="input" type="password" name="new_password" minlength="10" required>

<button class="btn">Change Password</button>
</form>
</div>
</div>
</body>
</html>