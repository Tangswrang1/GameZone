<?php
require 'config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';

    if (
        strlen($name) < 2 ||
        !preg_match('/^[0-9]{10,15}$/', $phone) ||
        strlen($password) < 8
    ) {
        $error = 'Enter valid details. Password must be at least 8 characters.';
    } else {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO users (name,phone,password)
                 VALUES (?,?,?)"
            );

            $stmt->execute([
                $name,
                $phone,
                password_hash($password, PASSWORD_DEFAULT)
            ]);

            $id = (int)$pdo->lastInsertId();

            change_coins(
                $pdo,
                $id,
                1000,
                'credit',
                'Welcome bonus'
            );

            session_regenerate_id(true);
            $_SESSION['user_id'] = $id;

            header('Location: dashboard.php');
            exit;

        } catch (PDOException $ex) {
            $error = 'Phone number already registered.';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Create Account - GAMEZONE</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="form-box card">
<h1 class="logo">GAMEZONE</h1>
<h2 style="margin:20px 0">Create Account</h2>

<?php if ($error): ?>
<p style="color:#ff7777"><?=e($error)?></p>
<?php endif; ?>

<form method="POST">
<input type="hidden" name="csrf" value="<?=e(csrf_token())?>">

<label>Full Name</label>
<input class="input" name="name" required maxlength="100">

<label>Phone Number</label>
<input class="input" name="phone" inputmode="numeric" required>

<label>Password</label>
<input class="input" type="password" name="password" minlength="8" required>

<button class="btn" style="width:100%">Create Account</button>
</form>

<p class="muted" style="margin-top:20px">
Already registered? <a class="gold" href="login.php">Login</a>
</p>
</div>
</body>
</html>