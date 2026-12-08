<?php
declare(strict_types=1);

/**
 * ITCS333 Project starter — m1_auth handler (module under construction).
 * Implement the endpoints in contracts/ for your module.
 * The routing context is in $GLOBALS['__route'] ('area', 'rest', 'uri').
 * Use db() from src/db.php and the helpers in src/http.php.
 */

$rest   = $GLOBALS['__route']['rest'] ?? '';
$method = http_method();

const M1_USERNAME_MAX = 50; // matches users.username VARCHAR(50) in schema.sql

// Prepared statement → safe from SQL injection.
function m1_find_by_username(PDO $pdo, string $username): ?array
{
    $stmt = $pdo->prepare('SELECT id, username, password_hash, is_admin FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function m1_find_by_id(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT id, username, is_admin FROM users WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

// Never return password_hash.
function m1_public(array $u): array
{
    return [
        'id'       => (int) $u['id'],
        'username' => (string) $u['username'],
        'is_admin' => (int) $u['is_admin'],
    ];
}

function m1_register(): void
{
    $body     = json_body();
    $username = trim((string) ($body['username'] ?? ''));
    $password = (string) ($body['password'] ?? '');
    $isAdmin  = !empty($body['is_admin']) ? 1 : 0;

    $fields = [];
    if ($username === '') {
        $fields['username'] = 'required';
    } elseif (mb_strlen($username) > M1_USERNAME_MAX) {
        $fields['username'] = 'too_long';
    }
    if ($password === '') {
        $fields['password'] = 'required';
    }
    if ($fields) {
        send_error(422, 'VALIDATION', ['fields' => $fields]);
    }

    $pdo = db();

    if (m1_find_by_username($pdo, $username) !== null) {
        send_error(409, 'USERNAME_TAKEN');
    }

    try {
        $id = db_insert_and_get_id($pdo, 'users', [
            'username'      => $username,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'is_admin'      => $isAdmin,
        ]);
    } catch (PDOException $e) {
        // UNIQUE constraint caught a simultaneous duplicate.
        send_error(409, 'USERNAME_TAKEN');
    }

    send_json(201, ['id' => $id, 'username' => $username, 'is_admin' => $isAdmin]);
}

function m1_login(): void
{
    $body     = json_body();
    $username = trim((string) ($body['username'] ?? ''));
    $password = (string) ($body['password'] ?? '');

    $user = $username === '' ? null : m1_find_by_username(db(), $username);

    // Same error for unknown user and wrong password (hides which usernames exist).
    if ($user === null || !password_verify($password, $user['password_hash'])) {
        send_error(401, 'INVALID_CREDENTIALS');
    }

    // New session id on login prevents session-fixation attacks.
    session_regenerate_id(true);
    $_SESSION['user_id']  = (int) $user['id'];
    $_SESSION['username'] = (string) $user['username'];

    send_json(200, m1_public($user) + ['token' => session_id()]);
}

function m1_logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
    send_json(200, ['ok' => true]);
}

function m1_me(): void
{
    if (empty($_SESSION['user_id'])) {
        send_error(401, 'AUTH_REQUIRED');
    }
    $user = m1_find_by_id(db(), (int) $_SESSION['user_id']);
    if ($user === null) {
        $_SESSION = [];
        send_error(401, 'AUTH_REQUIRED');
    }
    send_json(200, m1_public($user));
}

// Check the path first, then the method: known path + wrong method → 405.
switch (rtrim($rest, '/')) {
    case '/register':
        if ($method === 'POST') m1_register();
        break;
    case '/login':
        if ($method === 'POST') m1_login();
        break;
    case '/logout':
        if ($method === 'POST') m1_logout();
        break;
    case '/me':
        if ($method === 'GET') m1_me();
        break;
    default:
        send_error(404, 'NOT_FOUND');
}
send_error(405, 'METHOD_NOT_ALLOWED');
