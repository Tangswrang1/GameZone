<?php
require 'config/database.php';
admin_required();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $id = (int)($_POST['user_id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($action === 'block' || $action === 'unblock') {
        $status = $action === 'block' ? 'blocked' : 'active';

        $stmt = $pdo->prepare(
            "UPDATE users SET status=? WHERE id=?"
        );
        $stmt->execute([$status, $id]);
        $message = 'Account status updated.';
    }

    if ($action === 'coins') {
        $amount = filter_var(
            $_POST['amount'] ?? null,
            FILTER_VALIDATE_INT
        );
        $type = $_POST['type'] ?? '';

        try {
            if (!$amount || $amount < 1 || $amount > 100000000) {
                throw new Exception('Invalid coin amount.');
            }

            change_coins(
                $pdo,
                $id,
                $amount,
                $type,
                'Admin coin adjustment'
            );

            notify_user(
                $pdo,
                $id,
                "Your account received an admin coin adjustment."
            );

            $message = 'Coins updated successfully.';
        } catch (Throwable $ex) {
            $message = $ex->getMessage();
        }
    }
}

$users = $pdo->query(
    "SELECT id,name,phone,coins,status,created_at
     FROM users ORDER BY id DESC"
)->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Manage Users</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="header">
<a class="logo" href="admin_dashboard.php">GAMEZONE</a>
<a class="btn btn-dark" href="admin_dashboard.php">Back</a>
</header>
<div class="container">
<h2 class="gold">Customer Management</h2>
<p><?=e($message)?></p>
<br>
<?php foreach ($users as $user): ?>
<div class="card">
<h3><?=e($user['name'])?></h3>
<p class="muted">Phone: <?=e($user['phone'])?></p>
<p>Coins: <strong class="gold"><?=number_format($user['coins'])?></strong></p>
<p>Status: <?=e($user['status'])?></p>
<br>

<form method="POST">
<input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<input type="hidden" name="user_id" value="<?=$user['id']?>">
<input type="hidden" name="action"
value="<?=$user['status']==='active'?'block':'unblock'?>">
<button class="btn btn-dark">
<?=$user['status']==='active'?'Block User':'Unblock User'?>
</button>
</form>

<br>
<form method="POST">
<input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<input type="hidden" name="user_id" value="<?=$user['id']?>">
<input type="hidden" name="action" value="coins">

<label>Coin Amount</label>
<input class="input" type="number" name="amount" min="1" max="100000000" required>

<select class="input" name="type">
<option value="credit">Add Coins</option>
<option value="debit">Deduct Coins</option>
</select>

<button class="btn">Apply Coins</button>
</form>
</div>
<?php endforeach; ?>
</div>
</body>
</html>