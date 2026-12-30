<?php
/**
 * Admin helpers — URLs, CSRF, flashes, redirects, escaping.
 */

declare(strict_types=1);

function admin_config(): array
{
    static $cfg;
    if ($cfg === null) {
        $cfg = require dirname(__DIR__) . '/config.php';
    }
    return $cfg;
}

function admin_root(): string
{
    return dirname(__DIR__);
}

function site_root(): string
{
    return dirname(admin_root());
}

function admin_url(string $path = ''): string
{
    $path = ltrim(str_replace('\\', '/', $path), '/');
    /* Detect web path to /admin */
    $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
    if (preg_match('#^(.*?)/admin(?:/|$)#', $script, $m)) {
        $base = $m[1] . '/admin';
    } else {
        $base = rtrim(dirname($script), '/');
        if (basename($base) !== 'admin') {
            $base .= '/admin';
        }
    }
    return $base . ($path !== '' ? '/' . $path : '/');
}

function site_url(string $path = ''): string
{
    $path = ltrim(str_replace('\\', '/', $path), '/');
    $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
    if (preg_match('#^(.*?)/admin(?:/|$)#', $script, $m)) {
        $base = $m[1];
    } else {
        $base = '';
    }
    return $base . ($path !== '' ? '/' . $path : '/');
}

function e(?string $str): string
{
    return htmlspecialchars((string) $str, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

function flash(string $type, string $message): void
{
    Auth::startSession();
    $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
}

function flashes(): array
{
    Auth::startSession();
    $items = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $items;
}

function csrf_token(): string
{
    Auth::startSession();
    $key = admin_config()['csrf_key'];
    if (empty($_SESSION[$key])) {
        $_SESSION[$key] = bin2hex(random_bytes(32));
    }
    return $_SESSION[$key];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_verify(): void
{
    Auth::startSession();
    $key = admin_config()['csrf_key'];
    $token = $_POST['_csrf'] ?? '';
    if (!is_string($token) || $token === '' || empty($_SESSION[$key]) || !hash_equals($_SESSION[$key], $token)) {
        http_response_code(403);
        exit('Invalid security token. Please go back and try again.');
    }
}

function activity_log(?int $userId, string $action, ?string $detail = null): void
{
    $stmt = Database::pdo()->prepare(
        'INSERT INTO activity_log (user_id, action, detail, created_at) VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([$userId, $action, $detail, gmdate('c')]);
}

function request_method(): string
{
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
}

function is_post(): bool
{
    return request_method() === 'POST';
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
    return trim($text, '-') ?: 'item';
}

function post_string(string $key, string $default = ''): string
{
    $v = $_POST[$key] ?? $default;
    return is_string($v) ? trim($v) : $default;
}

function post_array(string $key): array
{
    $v = $_POST[$key] ?? [];
    return is_array($v) ? $v : [];
}

/** Split textarea lines into clean array */
function lines_to_array(string $text): array
{
    $lines = preg_split('/\r\n|\r|\n/', $text) ?: [];
    $out = [];
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line !== '') {
            $out[] = $line;
        }
    }
    return $out;
}

function array_to_lines(array $items): string
{
    return implode("\n", array_map('strval', $items));
}
