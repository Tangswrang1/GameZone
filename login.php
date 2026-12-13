<?php
require 'config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare(
        "SELECT * FROM users WHERE phone=? LIMIT 1"
    );
    $stmt->execute([$phone]);
    $user = $stmt->fetch();

    if (
        $user &&
        $user['status'] === 'active' &&
        password_verify($password, $user['password'])
    ) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];

        if (!empty($_POST['remember'])) {
            // Session cookie lasts 30 days.
            setcookie(session_name(), session_id(), [
                'expires' => time() + 2592000,
                'path' => '/',
                'secure' => !empty($_SERVER['HTTPS']),
                'httponly' => true,
                'samesite' => 'Lax'
            ]);
        }

        header('Location: dashboard.php');
        exit;
    }

    $error = 'Incorrect phone/password or account blocked.';
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login - GAMEZONE</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="form-box card">
<h1 class="logo">GAMEZONE</h1>
<h2 style="margin:20px 0">Welcome Back</h2>

<?php if ($error): ?>
<p style="color:#ff7777"><?=e($error)?></p>
<?php endif; ?>

<form method="POST">
<input type="hidden" name="csrf" value="<?=e(csrf_token())?>">

<label>Phone Number</label>
<input class="input" name="phone" required>

<label>Password</label>
<input class="input" type="password" name="password" required>

<label>
<input type="checkbox" name="remember" value="1">
Remember Me
</label>

<br><br>
<button class="btn" style="width:100%">Login</button>
</form>

<p style="margin-top:20px">
<a class="gold" href="forgot_password.php">Forgot Password?</a>
</p>
<p class="muted" style="margin-top:12px">
New customer? <a class="gold" href="register.php">Create Account</a>
</p>
</div>
</body>
</html>