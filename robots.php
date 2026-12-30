<?php
/**
 * Dynamic robots.txt — sitemap URL always matches current host / base_url
 */
require __DIR__ . '/includes/bootstrap.php';

header('Content-Type: text/plain; charset=utf-8');

$sitemap = abs_url('sitemap.php');
$host = $_SERVER['HTTP_HOST'] ?? '';
$isLocal = (bool) preg_match('/^(localhost|127\.0\.0\.1)(:\d+)?$/i', $host);

echo "User-agent: *\n";
if ($isLocal && empty($SITE['base_url'])) {
    // Localhost pe index allow (testing); live pe base_url set karein
    echo "Allow: /\n";
} else {
    echo "Allow: /\n";
}
echo "\n";
echo "Allow: /assets/\n";
echo "Allow: /services/\n";
echo "Allow: /locations/\n";
echo "\n";
echo "Disallow: /config/\n";
echo "Disallow: /includes/\n";
echo "Disallow: /tools/\n";
echo "Disallow: /.cursor/\n";
echo "Disallow: /agent-transcripts/\n";
echo "\n";
echo "Sitemap: {$sitemap}\n";
echo "Sitemap: " . abs_url('sitemap.xml') . "\n";
