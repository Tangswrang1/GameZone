<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']),
        'samesite' => 'Lax'
    ]);
    session_start();
}

$host = "localhost";
$db   = "gamezone";
$user = "root";
$pass = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    exit("Database connection failed. Check config/database.php");
}

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function verify_csrf(): void {
    if (
        $_SERVER['REQUEST_METHOD'] === 'POST' &&
        !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')
    ) {
        http_response_code(403);
        exit('Invalid security token. Refresh and try again.');
    }
}

function customer_required(): void {
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

function admin_required(): void {
    if (empty($_SESSION['admin_id'])) {
        header('Location: admin_login.php');
        exit;
    }
}

function notify_user(PDO $pdo, int $userId, string $message): void {
    $stmt = $pdo->prepare(
        "INSERT INTO notifications (user_id,message) VALUES (?,?)"
    );
    $stmt->execute([$userId, $message]);
}

function change_coins(
    PDO $pdo,
    int $userId,
    int $amount,
    string $type,
    string $description
): void {
    if ($amount <= 0 || !in_array($type, ['credit','debit'], true)) {
        throw new InvalidArgumentException('Invalid coin transaction.');
    }

    $pdo->beginTransaction();

    try {
        $stmt = $pdo->prepare(
            "SELECT coins FROM users WHERE id=? AND status='active' FOR UPDATE"
        );
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        if (!$user) {
            throw new Exception('User not found or blocked.');
        }

        if ($type === 'debit' && $user['coins'] < $amount) {
            throw new Exception('Insufficient coins.');
        }

        $newBalance = $type === 'credit'
            ? $user['coins'] + $amount
            : $user['coins'] - $amount;

        $stmt = $pdo->prepare("UPDATE users SET coins=? WHERE id=?");
        $stmt->execute([$newBalance, $userId]);

        $stmt = $pdo->prepare(
            "INSERT INTO transactions
             (user_id,type,amount,description)
             VALUES (?,?,?,?)"
        );
        $stmt->execute([$userId,$type,$amount,$description]);

        $pdo->commit();
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $ex;
    }
}