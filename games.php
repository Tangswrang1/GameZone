<?php
require 'config/database.php';
customer_required();

$stmt = $pdo->prepare(
    "SELECT * FROM users WHERE id=? AND status='active'"
);
$stmt->execute([$_SESSION['user_id']]);

if (!$stmt->fetch()) {
    session_destroy();
    header('Location: login.php');
    exit;
}

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare(
        "SELECT * FROM games WHERE id=? AND status='active'"
    );
    $stmt->execute([(int)$_GET['id']]);
    $game = $stmt->fetch();

    if (!$game) {
        http_response_code(404);
        exit('Game not found.');
    }

    $url = $game['game_url'];
    $parts = parse_url($url);

    if (
        !$parts ||
        !in_array(strtolower($parts['scheme'] ?? ''), ['http','https'], true)
    ) {
        exit('Invalid game URL.');
    }
    ?>
    <!DOCTYPE html>
    <html>
    <head>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?=e($game['name'])?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    </head>
    <body>
    <header class="header">
    <a class="logo" href="dashboard.php">GAMEZONE</a>
    <a class="btn btn-dark" href="games.php">Back</a>
    </header>
    <div class="container">
    <h2 class="gold"><?=e($game['name'])?></h2>
    <br>
    <a class="btn" href="<?=e($url)?>" target="_blank"
       rel="noopener noreferrer">Open Game</a>
    </div>
    </body>
    </html>
    <?php
    exit;
}

$games = $pdo->query(
    "SELECT * FROM games WHERE status='active' ORDER BY id DESC"
)->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Games - GAMEZONE</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="header">
<a class="logo" href="dashboard.php">GAMEZONE</a>
<a class="btn btn-dark" href="dashboard.php">Home</a>
</header>
<div class="container">
<h2 class="gold">GAMEZONE ARCADE</h2>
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