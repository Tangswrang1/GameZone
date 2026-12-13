<?php
require 'config/database.php';
customer_required();

$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $name = trim($_POST['name'] ?? '');
    $old = $_POST['old_password'] ?? '';
    $new = $_POST['new_password'] ?? '';

    if (strlen($name) < 2) {
        $error = 'Enter a valid name.';
    } elseif ($new !== '') {
        if (!password_verify($old, $user['password'])) {
            $error = 'Current password is incorrect.';
        } elseif (strlen($new) < 8) {
            $error = 'New password must contain at least 8 characters.';
        } else {
            $stmt = $pdo->prepare(
                "UPDATE users SET name=?,password=? WHERE id=?"
            );
            $stmt->execute([
                $name,
                password_hash($new, PASSWORD_DEFAULT),
                $user['id']
            ]);
            $message = 'Profile and password updated.';
        }
    } else {
        $stmt = $pdo->prepare("UPDATE users SET name=? WHERE id=?");
        $stmt->execute([$name, $user['id']]);
        $message = 'Profile updated.';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>My Profile</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="header">
<a class="logo" href="dashboard.php">GAMEZONE</a>
<a class="btn btn-dark" href="logout.php">Logout</a>
</header>

<div class="container">
<div class="card">
<h2 class="gold">My Profile</h2>
<br>

<?php if ($message): ?><p class="gold"><?=e($message)?></p><?php endif; ?>
<?php if ($error): ?><p style="color:#ff7777"><?=e($error)?></p><?php endif; ?>

<p>Phone: <?=e($user['phone'])?></p>
<p>Coins: <?=number_format($user['coins'])?></p>
<br>

<form method="POST">
<input type="hidden" name="csrf" value="<?=e(csrf_token())?>">

<label>Full Name</label>
<input class="input" name="name" value="<?=e($user['name'])?>" required>

<label>Current Password (required to change password)</label>
<input class="input" type="password" name="old_password">

<label>New Password (leave blank to keep current password)</label>
<input class="input" type="password" name="new_password" minlength="8">

<button class="btn">Save Changes</button>
</form>
</div>
</div>
</body>
</html>