<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/user_store.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
    ]);
}

user_store_init();

/**
 * @return array{id: int, email: string, display_name: string}|null
 */
function auth_user(): ?array
{
    if (empty($_SESSION['user_id']) || !is_numeric($_SESSION['user_id'])) {
        return null;
    }

    return [
        'id' => (int) $_SESSION['user_id'],
        'email' => (string) ($_SESSION['user_email'] ?? ''),
        'display_name' => (string) ($_SESSION['user_display_name'] ?? ''),
    ];
}

function auth_login_user(int $id, string $email, string $displayName): void
{
    $_SESSION['user_id'] = $id;
    $_SESSION['user_email'] = $email;
    $_SESSION['user_display_name'] = $displayName;
}

function auth_logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'] ?? '', $p['secure'] ?? false, $p['httponly'] ?? true);
    }
    session_destroy();
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_verify(?string $token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * @return array{ok: true, id: int}|array{ok: false, error: string}
 */
function auth_register(string $email, string $password, string $passwordConfirm, string $displayName): array
{
    $email = trim($email);
    $displayName = trim($displayName);

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['ok' => false, 'error' => 'Please enter a valid email address.'];
    }

    if (strlen($password) < 8) {
        return ['ok' => false, 'error' => 'Password must be at least 8 characters.'];
    }

    if (!hash_equals($password, $passwordConfirm)) {
        return ['ok' => false, 'error' => 'Passwords do not match.'];
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    if ($hash === false) {
        return ['ok' => false, 'error' => 'Could not secure your password. Please try again.'];
    }

    $name = $displayName === '' ? null : $displayName;
    $result = user_store_register($email, $hash, $name);
    if ($result['ok'] === false) {
        return ['ok' => false, 'error' => $result['error']];
    }

    return ['ok' => true, 'id' => $result['id']];
}

/**
 * @return array{ok: true, user: array{id: int, email: string, display_name: string}}|array{ok: false, error: string}
 */
function auth_attempt_login(string $email, string $password): array
{
    $email = trim($email);
    if ($email === '' || $password === '') {
        return ['ok' => false, 'error' => 'Enter your email and password.'];
    }

    $row = user_store_find_by_email($email);
    if ($row === null || !password_verify($password, $row['password_hash'])) {
        return ['ok' => false, 'error' => 'Invalid email or password.'];
    }

    $name = $row['display_name'] !== null && $row['display_name'] !== ''
        ? $row['display_name']
        : $row['email'];

    return [
        'ok' => true,
        'user' => [
            'id' => $row['id'],
            'email' => $row['email'],
            'display_name' => $name,
        ],
    ];
}
