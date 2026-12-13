<?php
require 'config/database.php';
admin_required();

$stats = [
    'users' => "SELECT COUNT(*) FROM users",
    'active' => "SELECT COUNT(*) FROM users WHERE status='active'",
    'coins' => "SELECT COALESCE(SUM(coins),0) FROM users",
    'games' => "SELECT COUNT(*) FROM games",
    'transactions' => "SELECT COUNT(*) FROM transactions"
];
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="header">
<a class="logo" href="admin_dashboard.php">GAMEZONE ADMIN</a>
<a class="btn btn-dark" href="admin_logout.php">Logout</a>
</header>

<nav class="nav">
<a href="admin_dashboard.php">Dashboard</a>
<a href="admin_users.php">Users</a>
<a href="admin_games.php">Games</a>
<a href="admin_notices.php">Notices</a>
<a href="admin_settings.php">Settings</a>
</nav>

<div class="container">
<h2 class="gold">ADMIN CONTROL CENTER</h2>
<br>
<div class="grid">
<?php foreach ($stats as $name => $sql): ?>
<div class="stat">
<span class="muted"><?=e(ucfirst($name))?></span>
<strong><?=number_format((int)$pdo->query($sql)->fetchColumn())?></strong>
</div>
<?php endforeach; ?>
</div>
<br>
<div class="card">
<h3 class="gold">Website Management</h3>
<br>
<a class="btn" href="admin_users.php">Manage Users</a>
<a class="btn" href="admin_games.php">Manage Games</a>
<a class="btn" href="admin_notices.php">Publish Notices</a>
<a class="btn" href="admin_settings.php">Settings</a>
</div>
</div>
</body>
</html>