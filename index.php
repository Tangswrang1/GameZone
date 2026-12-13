<?php
require 'config/database.php';

$games = $pdo->query(
    "SELECT * FROM games WHERE status='active' ORDER BY id DESC LIMIT 8"
)->fetchAll();

$notices = $pdo->query(
    "SELECT * FROM notices ORDER BY id DESC LIMIT 5"
)->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>GAMEZONE Premium Gaming</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="header">
<a href="index.php" class="logo">GAMEZONE</a>
<a href="login.php" class="btn">Login</a>
</header>

<div class="container">

<section class="hero">
<p class="gold">WELCOME TO PREMIUM ARCADE</p>
<h1>PLAY. ENJOY. REPEAT.</h1>
<p class="muted">Your gaming world starts here.</p>
<br>
<a href="register.php" class="btn">Create Free Account</a>
</section>

<h2 class="gold">Announcements</h2>
<br>

<?php foreach ($notices as $notice): ?>
<div class="notice">
<strong><?=e($notice['title'])?></strong>
<p><?=nl2br(e($notice['message']))?></p>
</div>
<?php endforeach; ?>

<br>
<h2 class="gold">Featured Games</h2>
<br>

<div class="game-grid">
<?php foreach ($games as $game): ?>
<div class="card game">
<?php if ($game['image']): ?>
<img src="<?=e($game['image'])?>" alt="<?=e($game['name'])?>">
<?php endif; ?>
<h3><?=e($game['name'])?></h3>
<br>
<a class="btn" href="login.php">Play Game</a>
</div>
<?php endforeach; ?>

<?php if (!$games): ?>
<div class="card">Games coming soon!</div>
<?php endif; ?>
</div>

</div>
<script src="assets/js/app.js"></script>
</body>
</html>