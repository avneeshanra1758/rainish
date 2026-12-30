<?php
// tools/smoke-test.php
$root = dirname(__DIR__);
$pages = [
    'index.php', 'about.php', 'services.php', 'aluminium-windows.php',
    'upvc-windows.php', 'upvc-doors.php', 'projects.php', 'contact.php',
    'services/aluminium-casement-windows.php',
    'services/upvc-sliding-doors.php',
    'services/custom-fabrication.php',
];

foreach ($pages as $p) {
    $_SERVER['SCRIPT_NAME'] = '/rainish/' . $p;
    $_SERVER['HTTP_HOST'] = 'localhost';
    $_SERVER['HTTPS'] = 'off';
    ob_start();
    try {
        include $root . '/' . $p;
        $html = ob_get_clean();
        $ok = strpos($html, '<title>') !== false && strlen($html) > 500;
        $wa = strpos($html, 'wa.me/918439435637') !== false ? 'yes' : 'no';
        echo ($ok ? 'OK' : 'WARN') . " {$p} bytes=" . strlen($html) . " wa={$wa}\n";
    } catch (Throwable $e) {
        ob_end_clean();
        echo "ERR {$p} " . $e->getMessage() . "\n";
    }
}
