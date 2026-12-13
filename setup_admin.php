<?php
require 'config/database.php';

$count = (int)$pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();

if ($count > 0) {
    exit('Admin already exists. Delete setup_admin.php.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!preg_match('/^[a-zA-Z0-9_]{4,50}$/', $username) ||
        strlen($password) < 10) {
        $error = 'Use a valid username and password of at least 10 characters.';
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO admins(username,password) VALUES(?,?)"
        );
        $stmt->execute([
            $username,
            password_hash($password, PASSWORD_DEFAULT)
        ]);

        exit('Admin created. Delete setup_admin.php now.');
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Setup Admin</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container card">
<h1 class="logo">GAMEZONE ADMIN SETUP</h1>
<?php if ($error): ?><p><?=e($error)?></p><?php endif; ?>
<form method="POST">
<input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<label>Admin Username</label>
<input class="input" name="username" required>
<label>Admin Password</label>
<input class="input" type="password" name="password" minlength="10" required>
<button class="btn">Create Admin</button>
</form>
</div>
</body>
</html>