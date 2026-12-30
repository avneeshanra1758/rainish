<?php
/**
 * Single location page router: /locations/{slug}/
 */
require_once dirname(__DIR__) . '/includes/bootstrap.php';

$slug = preg_replace('/[^a-z0-9\-]/', '', strtolower($_GET['slug'] ?? ''));
$location = $slug !== '' ? get_location($slug) : null;

if (!$location) {
    http_response_code(404);
    $page_key = 'locations';
    $meta = get_seo('locations');
    require dirname(__DIR__) . '/includes/header.php';
    echo '<section class="section"><div class="container"><h1>Location not found</h1><p><a class="btn btn--primary" href="' . e(location_url()) . '">View all locations</a></p></div></section>';
    require dirname(__DIR__) . '/includes/footer.php';
    exit;
}

require dirname(__DIR__) . '/includes/locations/template.php';
