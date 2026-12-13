<?php
require 'config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username=?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int)$admin['id'];
        header('Location: admin_dashboard.php');
        exit;
    }

    $error = 'Invalid admin credentials.';
}
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Login</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="form-box card">
<h1 class="logo">GAMEZONE</h1>
<h2>Admin Login</h2>
<br>
<?php if ($error): ?><p style="color:#ff7777"><?=e($error)?></p><?php endif; ?>
<form method="POST">
<input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<label>Username</label>
<input class="input" name="username" required>
<label>Password</label>
<input class="input" type="password" name="password" required>
<button class="btn" style="width:100%">Admin Login</button>
</form>
</div>
</body>
</html>