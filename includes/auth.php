<?php
declare(strict_types=1);

require_once __DIR__ . '/session.php';
require_once __DIR__ . '/helpers.php';

function is_logged_in(): bool
{
    return isset($_SESSION['user']['id'], $_SESSION['user']['name'], $_SESSION['user']['role']);
}

/** Returns the session user array, or null when no user is authenticated. */
function current_user(): ?array
{
    return is_logged_in() ? $_SESSION['user'] : null;
}

function require_login(): void
{
    if (!is_logged_in()) {
        flash('warning', 'Please log in to access that page.');
        header('Location: ' . app_url('auth/login.php'));
        exit;
    }
}

function require_role(string $role): void
{
    require_login();
    if (!hash_equals($role, (string) current_user()['role'])) {
        http_response_code(403);
        exit('403 Forbidden');
    }
}

function login_user(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => (int) $user['id'],
        'name' => (string) $user['name'],
        'role' => (string) $user['role'],
    ];
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'] ?? 'Lax',
        ]);
    }
    session_destroy();
}
