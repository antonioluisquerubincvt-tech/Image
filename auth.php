<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once __DIR__ . '/db.php';

function h($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function password_meets_policy(string $password): bool {
    return preg_match('/\A(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])[\s\S]{8,}\z/u', $password) === 1;
}
function require_login(): void {
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php?message=required');
        exit;
    }
}
function current_user_name(): string {
    return trim(($_SESSION['first_name'] ?? '') . ' ' . ($_SESSION['last_name'] ?? ''));
}
function audit(PDO $pdo, string $action, string $entity, int $recordId, string $details = ''): void {
    $stmt = $pdo->prepare('INSERT INTO audit_logs (user_id, action, entity, record_id, details) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([(int)$_SESSION['user_id'], $action, $entity, $recordId, mb_substr($details, 0, 500)]);
}
function require_post(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Method not allowed.');
    }
}
