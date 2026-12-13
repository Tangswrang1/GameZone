<?php
require 'config/database.php';
admin_required();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $url = trim($_POST['url'] ?? '');
        $image = trim($_POST['image'] ?? '');

        $parts = parse_url($url);

        if (
            $name === '' ||
            !$parts ||
            !in_array(strtolower($parts['scheme'] ?? ''), ['https','http'], true) ||
            empty($parts['host'])
        ) {
            $message = 'Enter a valid game name and URL.';
        } else {
            if ($id > 0) {
                $stmt = $pdo->prepare(
                    "UPDATE games SET name=?,game_url=?,image=? WHERE id=?"
                );
                $stmt->execute([$name,$url,$image,$id]);
            } else {
                $stmt = $pdo->prepare(
                    "INSERT INTO games(name,game_url,image) VALUES(?,?,?)"
                );
                $stmt->execute([$name,$url,$image]);
            }

            $message = 'Game saved.';
        }
    }

    if ($action === 'toggle') {
        $id = (int)$_POST['id'];

        $stmt = $pdo->prepare(
            "UPDATE games SET status=
             IF(status='active','inactive','active') WHERE id=?"
        );
        $stmt->execute([$id]);
        $message = 'Game status changed.';
    }

    if ($action === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM games WHERE id=?");
        $stmt->execute([(int)$_POST['id']]);
        $message = 'Game deleted.';
    }
}

$edit = null;

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM games WHERE id=?");
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}

$games = $pdo->query("SELECT * FROM games ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Game Management</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="header">
<a class="logo" href="admin_dashboard.php">GAMEZONE</a>
<a class="btn btn-dark" href="admin_dashboard.php">Back</a>
</header>

<div class="container">
<h2 class="gold">Game Management</h2>
<p><?=e($message)?></p>

<div class="card">
<h3>Add / Edit Game</h3>
<br>
<form method="POST">
<input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<input type="hidden" name="action" value="save">
<input type="hidden" name="id" value="<?=e($edit['id'] ?? 0)?>">

<label>Game Name</label>
<input class="input" name="name"
value="<?=e($edit['name'] ?? '')?>" required>

<label>Game URL</label>
<input class="input" type="url" name="url"
value="<?=e($edit['game_url'] ?? '')?>" required>

<label>Image URL (HTTPS recommended)</label>
<input class="input" type="url" name="image"
value="<?=e($edit['image'] ?? '')?>">

<button class="btn">Save Game</button>
</form>
</div>

<?php foreach ($games as $game): ?>
<div class="card">
<h3><?=e($game['name'])?></h3>
<p>Status: <?=e($game['status'])?></p>
<p class="muted"><?=e($game['game_url'])?></p>

<a class="btn btn-dark" href="?edit=<?=$game['id']?>">Edit</a>

<form method="POST" style="display:inline">
<input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<input type="hidden" name="id" value="<?=$game['id']?>">
<input type="hidden" name="action" value="toggle">
<button class="btn">Toggle Status</button>
</form>

<form method="POST" style="display:inline">
<input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<input type="hidden" name="id" value="<?=$game['id']?>">
<input type="hidden" name="action" value="delete">
<button class="btn btn-danger"
onclick="return confirm('Delete this game?')">Delete</button>
</form>
</div>
<?php endforeach; ?>
</div>
</body>
</html>