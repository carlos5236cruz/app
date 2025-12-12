<?php
session_start([
    'cookie_secure' => true,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
]);
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/csrf.php';

function require_login(): void {
    if (!isset($_SESSION['user'])) {
        header('Location: /index.php');
        exit;
    }
}

function require_role(string $role): void {
    require_login();
    if (($_SESSION['user']['role'] ?? '') !== $role) {
        http_response_code(403);
        echo 'Acesso negado';
        exit;
    }
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function record_login_attempt(PDO $pdo, string $email, bool $success): void
{
    $stmt = $pdo->prepare('INSERT INTO login_attempts (email, success, created_at) VALUES (:email, :success, NOW())');
    try {
        $stmt->execute([':email' => $email, ':success' => $success ? 1 : 0]);
    } catch (Exception $e) {
        // quietly ignore in case table not present yet
    }
}

function is_locked_out(PDO $pdo, string $email): bool
{
    $stmt = $pdo->prepare('SELECT COUNT(*) as attempts FROM login_attempts WHERE email = :email AND success = 0 AND created_at > (NOW() - INTERVAL 15 MINUTE)');
    $stmt->execute([':email' => $email]);
    $attempts = (int)$stmt->fetchColumn();
    return $attempts >= 5;
}
?>
