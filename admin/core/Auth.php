<?php
/**
 * Session authentication for the admin panel.
 */

declare(strict_types=1);

final class Auth
{
    public static function startSession(): void
    {
        $cfg = admin_config();
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        session_name($cfg['session_name']);
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
            'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        ]);
        session_start();
    }

    public static function check(): bool
    {
        self::startSession();
        return !empty($_SESSION['admin_user_id']);
    }

    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }
        $stmt = Database::pdo()->prepare('SELECT id, username, display_name, last_login FROM users WHERE id = ?');
        $stmt->execute([(int) $_SESSION['admin_user_id']]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            flash('error', 'Please log in to continue.');
            redirect(admin_url('login.php'));
        }
    }

    public static function attempt(string $username, string $password): bool
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([trim($username)]);
        $user = $stmt->fetch();
        if (!$user || !password_verify($password, $user['password_hash'])) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['admin_user_id'] = (int) $user['id'];
        $_SESSION['admin_username'] = $user['username'];

        $now = gmdate('c');
        $upd = Database::pdo()->prepare('UPDATE users SET last_login = ? WHERE id = ?');
        $upd->execute([$now, $user['id']]);
        activity_log((int) $user['id'], 'login', 'Signed in');

        return true;
    }

    public static function logout(): void
    {
        self::startSession();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'] ?? '', (bool) $p['secure'], (bool) $p['httponly']);
        }
        session_destroy();
    }

    public static function ensureInstalled(): void
    {
        $cfg = admin_config();
        $count = (int) Database::pdo()->query('SELECT COUNT(*) FROM users')->fetchColumn();
        if ($count === 0) {
            $now = gmdate('c');
            $hash = password_hash($cfg['default_pass'], PASSWORD_DEFAULT);
            $stmt = Database::pdo()->prepare(
                'INSERT INTO users (username, password_hash, display_name, created_at, updated_at) VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([$cfg['default_user'], $hash, 'Administrator', $now, $now]);
        }

        ContentStore::seedFromConfigs();
        ContentStore::upgradePages();
    }
}
