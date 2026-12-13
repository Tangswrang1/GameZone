<?php
require 'config/database.php';
customer_required();

$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user || $user['status'] !== 'active') {
    session_destroy();
    header('Location: login.php');
    exit;
}

$games = $pdo->query(
    "SELECT * FROM games WHERE status='active' ORDER BY id DESC"
)->fetchAll();

$stmt = $pdo->prepare(
    "SELECT * FROM notices ORDER BY id DESC LIMIT 5"
);
$stmt->execute();
$notices = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard - GAMEZONE</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="header">
<a class="logo" href="dashboard.php">GAMEZONE</a>
<a class="btn btn-dark" href="logout.php">Logout</a>
</header>

<nav class="nav">
<a href="dashboard.php">Home</a>
<a href="games.php">Games</a>
<a href="profile.php">Profile</a>
<a href="transactions.php">History</a>
<a href="notifications.php">Notifications</a>
</nav>

<div class="container">

<section class="hero">
<p class="gold">WELCOME BACK</p>
<h1><?=e($user['name'])?></h1>
<p class="muted">Your GAMEZONE gaming dashboard</p>
</section>

<div class="grid">
<div class="stat">
<span class="muted">Available Coins</span>
<strong><?=number_format($user['coins'])?></strong>
</div>

<div class="stat">
<span class="muted">Account Status</span>
<strong style="font-size:18px">ACTIVE</strong>
</div>
</div>

<br>
<h2 class="gold">Latest Notices</h2>
<br>

<?php foreach ($notices as $notice): ?>
<div class="notice">
<strong><?=e($notice['title'])?></strong>
<p><?=nl2br(e($notice['message']))?></p>
</div>
<?php endforeach; ?>

<br>
<h2 class="gold">Available Games</h2>
<br>

<div class="game-grid">
<?php foreach ($games as $game): ?>
<div class="card game">
<?php if ($game['image']): ?>
<img src="<?=e($game['image'])?>" alt="">
<?php endif; ?>
<h3><?=e($game['name'])?></h3>
<br>
<a class="btn" href="games.php?id=<?=$game['id']?>">Play Now</a>
</div>
<?php endforeach; ?>
</div>

</div>
</body>
</html>