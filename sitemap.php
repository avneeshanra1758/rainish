<?php
/**
 * Dynamic XML sitemap — core pages, services, locations
 */
require __DIR__ . '/includes/bootstrap.php';

header('Content-Type: application/xml; charset=utf-8');
header('X-Robots-Tag: noindex');

$lastmod = date('Y-m-d');

$entries = [
    ['path' => 'index.php', 'priority' => '1.0', 'changefreq' => 'weekly'],
    ['path' => 'aluminium-windows.php', 'priority' => '0.95', 'changefreq' => 'weekly'],
    ['path' => 'upvc-windows.php', 'priority' => '0.95', 'changefreq' => 'weekly'],
    ['path' => 'upvc-doors.php', 'priority' => '0.9', 'changefreq' => 'weekly'],
    ['path' => 'contact.php', 'priority' => '0.9', 'changefreq' => 'monthly'],
    ['path' => 'services.php', 'priority' => '0.85', 'changefreq' => 'weekly'],
    ['path' => 'about.php', 'priority' => '0.8', 'changefreq' => 'monthly'],
    ['path' => 'projects.php', 'priority' => '0.75', 'changefreq' => 'monthly'],
    ['path' => 'locations/', 'priority' => '0.85', 'changefreq' => 'weekly'],
];

foreach (array_keys($SERVICES) as $slug) {
    $entries[] = [
        'path' => 'services/' . $slug . '.php',
        'priority' => '0.8',
        'changefreq' => 'monthly',
    ];
}
foreach (array_keys($LOCATIONS) as $slug) {
    $entries[] = [
        'path' => 'locations/' . $slug . '/',
        'priority' => '0.7',
        'changefreq' => 'weekly',
    ];
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($entries as $entry) {
    $loc = htmlspecialchars(abs_url($entry['path']), ENT_XML1);
    $freq = htmlspecialchars($entry['changefreq'], ENT_XML1);
    $priority = htmlspecialchars($entry['priority'], ENT_XML1);
    echo "  <url>\n";
    echo "    <loc>{$loc}</loc>\n";
    echo "    <lastmod>{$lastmod}</lastmod>\n";
    echo "    <changefreq>{$freq}</changefreq>\n";
    echo "    <priority>{$priority}</priority>\n";
    echo "  </url>\n";
}
echo '</urlset>';
