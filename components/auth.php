<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function is_logged_in(): bool
{
    return isset($_SESSION['user_id'], $_SESSION['role']);
}

function redirect(string $path): never
{
    header("Location: {$path}");
    exit;
}

function require_login(): void
{
    if (!is_logged_in()) {
        redirect('login.php');
    }
}

function require_admin(): void
{
    require_login();
    if (($_SESSION['role'] ?? '') !== 'admin') {
        redirect('profile.php');
    }
}

function redirect_by_role(): never
{
    if (($_SESSION['role'] ?? '') === 'admin') {
        redirect('admin_users.php');
    }

    redirect('profile.php');
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function refresh_session_name(string $firstname, string $lastname): void
{
    if (is_logged_in()) {
        $_SESSION['firstname'] = $firstname;
        $_SESSION['lastname'] = $lastname;
    }
}

