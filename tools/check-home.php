<?php
$_SERVER['SCRIPT_NAME'] = '/rainish/index.php';
$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['HTTPS'] = 'off';
ob_start();
include __DIR__ . '/../index.php';
$html = ob_get_clean();
file_put_contents(__DIR__ . '/_home-check.txt',
  'len=' . strlen($html) . "\n" .
  'categories=' . (strpos($html, 'Explore Our Range') !== false ? 'yes' : 'no') . "\n" .
  'products=' . (substr_count($html, 'product-card')) . "\n" .
  'errors=' . ((stripos($html, 'Fatal') !== false || stripos($html, 'Warning:') !== false) ? 'yes' : 'no') . "\n"
);
echo "ok\n";
