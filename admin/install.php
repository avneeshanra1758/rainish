<?php
/**
 * One-time installer — creates admin user + seeds CMS content from existing configs.
 * Safe to re-run: skips if already installed.
 */
require __DIR__ . '/bootstrap.php';

Auth::ensureInstalled();

$userCount = (int) Database::pdo()->query('SELECT COUNT(*) FROM users')->fetchColumn();
$files = [];
foreach (['site','services','seo','contact','locations','pages','gallery'] as $key) {
    $files[$key] = ContentStore::exists($key) ? 'yes' : 'no';
}

header('Content-Type: text/plain; charset=utf-8');
echo "RAINISH Admin Install\n";
echo "=====================\n";
echo "Users: {$userCount}\n";
echo "Default login: admin / Rainish@2026\n";
echo "(Change password in Account after first login)\n\n";
echo "Content files:\n";
foreach ($files as $k => $v) {
    echo "  - {$k}.json: {$v}\n";
}
echo "\nOpen: " . admin_url('login.php') . "\n";
