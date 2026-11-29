<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function user(): ?array {
    return $_SESSION['user'] ?? null;
}
function require_login(): void {
    if (!user()) {
        header('Location: login.php');
        exit;
    }
}
function require_admin(): void {
    require_login();
    if ((user()['role'] ?? '') !== 'administrateur') {
        http_response_code(403);
        exit("Accès réservé à l'administrateur.");
    }
}
function flash(string $message, string $type = 'success'): void {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}
function redirect(string $url): never {
    header("Location: $url");
    exit;
}
