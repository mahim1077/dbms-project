<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function money($amount): string
{
    return '৳' . number_format((float)$amount, 0);
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function require_login(): void
{
    if (!current_user()) {
        $_SESSION['flash'] = 'Please log in first.';
        header('Location: login.php');
        exit;
    }
}

function require_admin(): void
{
    require_login();
    if (current_user()['role'] !== 'admin') {
        $_SESSION['flash'] = 'Admin access only.';
        header('Location: index.php');
        exit;
    }
}

function flash(?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'] = $message;
        return null;
    }
    $msg = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $msg;
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function csrf_check(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419);
        die('Invalid CSRF token. Go back and try again.');
    }
}

function status_badge(string $status): string
{
    $map = [
        'confirmed' => 'badge-success', 'pending' => 'badge-warning',
        'cancelled' => 'badge-error',   'completed' => 'badge-info',
        'open' => 'badge-success',      'full' => 'badge-error',
        'success' => 'badge-success',   'failed' => 'badge-error',
        'active' => 'badge-success',    'inactive' => 'badge-ghost',
        'new' => 'badge-warning',       'replied' => 'badge-info', 'closed' => 'badge-ghost',
    ];
    $class = $map[$status] ?? 'badge-ghost';
    return '<span class="badge ' . $class . '">' . e(ucfirst($status)) . '</span>';
}
