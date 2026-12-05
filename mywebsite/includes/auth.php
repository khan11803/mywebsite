<?php
/**
 * includes/auth.php — Session helpers, flash messages and CSRF protection.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_name('MYWEBSITESESSID');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/** Is a user currently logged in? */
function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

/** Redirect guests to the login page. */
function require_login(): void
{
    if (!is_logged_in()) {
        set_flash('warning', 'Please log in first to view that page.');
        header("Location: login.php");
        exit;
    }
}

/** Redirect logged-in users away from login/register pages. */
function redirect_if_logged_in(): void
{
    if (is_logged_in()) {
        header("Location: dashboard.php");
        exit;
    }
}

/** Fetch the logged-in user's row from the database. */
function current_user($conn): ?array
{
    if (!is_logged_in()) {
        return null;
    }
    $stmt = mysqli_prepare($conn, "SELECT id, name, email, created_at FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $_SESSION['user_id']);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $user ?: null;
}

/** One-time alert message shown after a redirect. */
function set_flash(string $type, string $msg): void
{
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function get_flash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/** CSRF token: one per session, checked on every state-changing form. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], (string)$token);
}

/** Escape output to prevent XSS. */
function e(?string $str): string
{
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}
