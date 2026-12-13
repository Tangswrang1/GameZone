<?php
require 'config/database.php';
customer_required();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $stmt = $pdo->prepare(
        "UPDATE notifications SET is_read=1 WHERE user_id=?"
    );
    $stmt->execute([$_SESSION['user_id']]);
}

$stmt = $pdo->prepare(
    "SELECT * FROM notifications WHERE user_id=?
     ORDER BY id DESC LIMIT 100"
);
$stmt->execute([$_SESSION['user_id']]);
$notifications = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Notifications</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="header">
<a class="logo" href="dashboard.php">GAMEZONE</a>
<a class="btn btn-dark" href="dashboard.php">Home</a>
</header>
<div class="container">
<h2 class="gold">Notifications</h2>
<br>

<form method="POST">
<input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<button class="btn btn-dark">Mark All as Read</button>
</form>
<br>

<?php foreach ($notifications as $notification): ?>
<div class="card">
<p><?=nl2br(e($notification['message']))?></p>
<p class="muted"><?=e($notification['created_at'])?></p>
<span class="status">
<?=$notification['is_read'] ? 'Read' : 'New'?>
</span>
</div>
<?php endforeach; ?>

<?php if (!$notifications): ?>
<p class="muted">No notifications available.</p>
<?php endif; ?>
</div>
</body>
</html>