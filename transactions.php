<?php
require 'config/database.php';
customer_required();

$stmt = $pdo->prepare(
    "SELECT * FROM transactions
     WHERE user_id=?
     ORDER BY id DESC LIMIT 200"
);
$stmt->execute([$_SESSION['user_id']]);
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Transaction History</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="header">
<a class="logo" href="dashboard.php">GAMEZONE</a>
<a class="btn btn-dark" href="dashboard.php">Home</a>
</header>

<div class="container">
<h2 class="gold">Coin Transaction History</h2>
<br>
<div class="card" style="overflow-x:auto">
<table>
<tr>
<th>Type</th>
<th>Coins</th>
<th>Description</th>
<th>Date</th>
</tr>
<?php foreach ($rows as $row): ?>
<tr>
<td><?=e($row['type'])?></td>
<td><?=number_format($row['amount'])?></td>
<td><?=e($row['description'])?></td>
<td><?=e($row['created_at'])?></td>
</tr>
<?php endforeach; ?>
</table>
<?php if (!$rows): ?>
<p class="muted">No transactions yet.</p>
<?php endif; ?>
</div>
</div>
</body>
</html>