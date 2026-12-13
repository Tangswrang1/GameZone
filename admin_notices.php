<?php
require 'config/database.php';
admin_required();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $action = $_POST['action'] ?? '';

    if ($action === 'publish') {
        $title = trim($_POST['title'] ?? '');
        $body = trim($_POST['message'] ?? '');

        if ($title === '' || $body === '') {
            $message = 'Enter title and message.';
        } else {
            $stmt = $pdo->prepare(
                "INSERT INTO notices(title,message) VALUES(?,?)"
            );
            $stmt->execute([$title,$body]);

            $users = $pdo->query(
                "SELECT id FROM users WHERE status='active'"
            )->fetchAll();

            $stmt = $pdo->prepare(
                "INSERT INTO notifications(user_id,message) VALUES(?,?)"
            );

            foreach ($users as $user) {
                $stmt->execute([
                    $user['id'],
                    'New announcement: '.$title
                ]);
            }

            $message = 'Notice published and customers notified.';
        }
    }

    if ($action === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM notices WHERE id=?");
        $stmt->execute([(int)$_POST['id']]);
        $message = 'Notice deleted.';
    }
}

$notices = $pdo->query(
    "SELECT * FROM notices ORDER BY id DESC"
)->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Notices</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="header">
<a class="logo" href="admin_dashboard.php">GAMEZONE</a>
<a class="btn btn-dark" href="admin_dashboard.php">Back</a>
</header>

<div class="container">
<h2 class="gold">Notice Management</h2>
<p><?=e($message)?></p>

<div class="card">
<form method="POST">
<input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<input type="hidden" name="action" value="publish">

<label>Notice Title</label>
<input class="input" name="title" required maxlength="200">

<label>Notice Message</label>
<textarea class="input" name="message" rows="5" required></textarea>

<button class="btn">Publish Notice</button>
</form>
</div>

<h3 class="gold">Published Notices</h3>

<?php foreach ($notices as $notice): ?>
<div class="card">
<h3><?=e($notice['title'])?></h3>
<p><?=nl2br(e($notice['message']))?></p>
<br>
<form method="POST">
<input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<input type="hidden" name="id" value="<?=$notice['id']?>">
<input type="hidden" name="action" value="delete">
<button class="btn btn-danger"
onclick="return confirm('Delete notice?')">Delete</button>
</form>
</div>
<?php endforeach; ?>
</div>
</body>
</html>