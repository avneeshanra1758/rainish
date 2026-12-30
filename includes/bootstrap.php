<?php
/**
 * Bootstrap — load configs and helper functions for every page.
 */

if (!defined('RAINISH_ROOT')) {
    define('RAINISH_ROOT', dirname(__DIR__));
}

$SITE     = require RAINISH_ROOT . '/config/site.php';
$SERVICES = require RAINISH_ROOT . '/config/services.php';
$SEO      = require RAINISH_ROOT . '/config/seo.php';
$CONTACT  = require RAINISH_ROOT . '/config/contact.php';

require_once RAINISH_ROOT . '/includes/locations/helpers.php';
$LOCATIONS = require RAINISH_ROOT . '/config/locations.php';

/**
 * CMS overlay — when admin panel has saved JSON content, prefer it over PHP configs.
 * Files live in /storage/content/*.json (managed via /admin).
 */
$__cms = static function (string $key) {
    $file = RAINISH_ROOT . '/storage/content/' . $key . '.json';
    if (!is_file($file)) {
        return null;
    }
    $data = json_decode((string) file_get_contents($file), true);
    return is_array($data) ? $data : null;
};

if ($__overlay = $__cms('site')) {
    $SITE = array_replace_recursive($SITE, $__overlay);
}
if ($__overlay = $__cms('contact')) {
    $CONTACT = array_replace_recursive($CONTACT, $__overlay);
}
if ($__overlay = $__cms('seo')) {
    $SEO = array_replace_recursive($SEO, $__overlay);
}
if ($__overlay = $__cms('services')) {
    $SERVICES = $__overlay;
} else {
    /* Merge richer marketing copy onto base service data (legacy PHP enrichment) */
    $__enrich = require RAINISH_ROOT . '/config/service-enrichment.php';
    foreach ($__enrich as $__slug => $__data) {
        if (isset($SERVICES[$__slug])) {
            $SERVICES[$__slug] = array_merge($SERVICES[$__slug], $__data);
        }
    }
    unset($__enrich, $__slug, $__data);
}

/* Locations: rebuild from CMS seed when present */
if ($__overlay = $__cms('locations')) {
    $LOCATIONS = [];
    foreach ($__overlay as $__seed) {
        if (!empty($__seed['slug']) && function_exists('rainish_expand_location')) {
            $LOCATIONS[$__seed['slug']] = rainish_expand_location($__seed);
        }
    }
    unset($__seed);
}

$PAGES   = $__cms('pages') ?? [];
$GALLERY = $__cms('gallery');
$FEATURED = $__cms('featured');

unset($__cms, $__overlay);

/* Ensure every product has enough FAQ for on-page SEO + FAQ schema */
foreach ($SERVICES as $__slug => &$__svc) {
    $__name = $__svc['name'] ?? 'this product';
    $__faq = $__svc['faq'] ?? [];
    $__extra = [
        [
            'q' => "Can I get {$__name} installed in Ghaziabad?",
            'a' => "Yes. RAINISH INDIA measures, fabricates and installs {$__name} across Ghaziabad and nearby NCR areas, including Wave City and surrounding localities.",
        ],
        [
            'q' => "How do I get a quote for {$__name}?",
            'a' => "Call 8439435637 / 7011213524, WhatsApp opening photos with approximate sizes, or use the contact form. Accurate pricing follows site measurement.",
        ],
        [
            'q' => "Do you customise sizes and finishes?",
            'a' => "Yes. Each unit is fabricated to your measured opening with finish and glazing options suited to your project and Indian climate conditions.",
        ],
    ];
    $__seen = [];
    foreach ($__faq as $__item) {
        $__seen[strtolower(trim($__item['q'] ?? ''))] = true;
    }
    foreach ($__extra as $__item) {
        $__key = strtolower(trim($__item['q']));
        if (!isset($__seen[$__key])) {
            $__faq[] = $__item;
            $__seen[$__key] = true;
        }
    }
    $__svc['faq'] = array_slice($__faq, 0, 6);
    if (empty($__svc['keywords'])) {
        $__svc['keywords'] = $__name . ', ' . $__name . ' Ghaziabad, Aluminium Windows Ghaziabad, uPVC Windows Ghaziabad';
    }
}
unset($__slug, $__svc, $__name, $__faq, $__extra, $__seen, $__item, $__key);

/**
 * Web root path for this install (e.g. /rainish locally, or '' on live domain root).
 * Reliable for homepage, /services/*, and /locations/* — prevents broken CSS/JS on live.
 */
function rainish_web_root(): string
{
    static $root = null;
    if ($root !== null) {
        return $root;
    }

    global $SITE;

    // 1) Explicit base_url path wins (set in config/site.php on live if needed)
    $baseUrl = rtrim((string) ($SITE['base_url'] ?? ''), '/');
    if ($baseUrl !== '') {
        $parts = parse_url($baseUrl);
        $path = isset($parts['path']) ? str_replace('\\', '/', $parts['path']) : '';
        $root = rtrim($path, '/');
        if ($root === '/' || $root === '.') {
            $root = '';
        }
        return $root;
    }

    // 2) DOCUMENT_ROOT vs project folder (best for live domain root + XAMPP)
    $doc = rtrim(str_replace('\\', '/', (string) ($_SERVER['DOCUMENT_ROOT'] ?? '')), '/');
    $app = str_replace('\\', '/', RAINISH_ROOT);
    if ($doc !== '' && $app !== '' && stripos($app, $doc) === 0) {
        $root = substr($app, strlen($doc));
        $root = rtrim(str_replace('\\', '/', (string) $root), '/');
        if ($root === '/' || $root === '.' || $root === '\\') {
            $root = '';
        }
        return $root;
    }

    // 3) SCRIPT_NAME fallback — strip /services/ and /locations/ so assets stay at project root
    $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
    if ($script !== '' && !preg_match('#^[a-zA-Z]:/#', $script) && strpos($script, '//') !== 0) {
        if (preg_match('#^(.*?)/(?:services|locations)(?:/|$)#', $script, $m)) {
            $root = $m[1];
        } else {
            $root = str_replace('\\', '/', dirname($script));
        }
        $root = rtrim($root, '/');
        if ($root === '/' || $root === '.' || $root === '\\') {
            $root = '';
        }
        return $root;
    }

    $root = '';
    return $root;
}

/** @deprecated use rainish_web_root — kept for compatibility */
function rainish_base_prefix(): string
{
    return rainish_depth_prefix();
}

function asset(string $path): string
{
    $rel = ltrim(str_replace('\\', '/', $path), '/');
    $url = rainish_web_root() . '/' . $rel;

    // Cache-bust CSS/JS/video so new uploads show immediately
    if (preg_match('/\.(css|js|mp4|webm|mov)$/i', $rel)) {
        $file = RAINISH_ROOT . '/' . $rel;
        if (is_file($file)) {
            $url .= '?v=' . filemtime($file);
        }
    }

    return $url;
}

function page_url(string $path): string
{
    $path = ltrim($path, '/');
    return rainish_web_root() . '/' . $path;
}

function service_url(string $slug): string
{
    return rainish_web_root() . '/services/' . $slug . '.php';
}

function e(?string $str): string
{
    return htmlspecialchars((string) $str, ENT_QUOTES, 'UTF-8');
}

/** Output CMS/CKEditor HTML safely (allows common formatting tags). */
function rich(?string $html): string
{
    $html = trim((string) $html);
    if ($html === '') {
        return '';
    }
    if ($html === strip_tags($html)) {
        return nl2br(e($html));
    }
    $allowed = '<p><br><strong><b><em><i><u><a><ul><ol><li><h2><h3><h4><blockquote><table><thead><tbody><tr><th><td><span>';
    return strip_tags($html, $allowed);
}

/** Get CMS page content with optional defaults. */
function page_content(string $key, array $defaults = []): array
{
    global $PAGES;
    $data = $PAGES[$key] ?? [];
    return array_replace_recursive($defaults, is_array($data) ? $data : []);
}

function whatsapp_link(string $message = ''): string
{
    global $SITE;
    $url = (string) ($SITE['whatsapp']['url'] ?? '');
    if ($url === '') {
        $num = preg_replace('/\D+/', '', (string) ($SITE['whatsapp']['number'] ?? '')) ?? '';
        if ($num !== '' && strpos($num, '91') !== 0) {
            $num = '91' . ltrim($num, '0');
        }
        $url = $num !== '' ? 'https://wa.me/' . $num : '#';
    }
    if ($message !== '' && $url !== '#') {
        $url .= (str_contains($url, '?') ? '&' : '?') . 'text=' . rawurlencode($message);
    }
    return $url;
}

function whatsapp_enquiry(string $productName): string
{
    global $SITE;
    $msg = 'Hello ' . $SITE['company_name'] . ', I am interested in ' . $productName . '. Please share details and pricing.';
    return whatsapp_link($msg);
}

function get_service(string $slug): ?array
{
    global $SERVICES;
    return $SERVICES[$slug] ?? null;
}

function services_by_category(string $category): array
{
    global $SERVICES;
    return array_filter($SERVICES, fn($s) => ($s['category'] ?? '') === $category);
}

function get_seo(string $pageKey, ?array $service = null): array
{
    global $SEO, $SITE;
    $default = $SEO['default'];
    $company = $SITE['company_name'];

    if ($service) {
        $name = $service['name'];
        $short = rtrim($service['short'] ?? '', '.');
        $override = $SEO['services'][$service['slug'] ?? ''] ?? [];
        $keywords = $service['keywords'] ?? '';
        $autoKeywords = implode(', ', array_filter([
            $name,
            $name . ' Ghaziabad',
            $name . ' in Ghaziabad',
            'Aluminium Windows Ghaziabad',
            'uPVC Windows Ghaziabad',
            'Window Installation Ghaziabad',
            $company,
            $keywords,
        ]));
        $meta = array_merge($default, [
            'title'          => $name . ' in Ghaziabad | Custom Fit & Install | ' . $company,
            'description'    => $short . '. Get a free consultation, site measurement and professional installation from ' . $company . ' in Wave City, Ghaziabad. Call or WhatsApp for a quote.',
            'keywords'       => $autoKeywords,
            'og_title'       => $name . ' in Ghaziabad | ' . $company,
            'og_description' => $short . ' — custom fabrication and installation in Ghaziabad by ' . $company . '.',
            'og_image'       => $service['image'] ?? $default['og_image'],
            'og_image_alt'   => $name . ' in Ghaziabad — ' . $company,
        ], $override);
    } else {
        $page = $SEO['pages'][$pageKey] ?? [];
        $meta = array_merge($default, $page);
    }

    $meta['og_title'] = $meta['og_title'] ?? $meta['title'];
    $meta['og_description'] = $meta['og_description'] ?? $meta['description'];
    $meta['og_image'] = $meta['og_image'] ?? $default['og_image'];
    $meta['og_image_alt'] = $meta['og_image_alt'] ?? $meta['og_title'];
    $meta['robots'] = $meta['robots'] ?? ($default['robots'] ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1');
    return $meta;
}

function related_services(string $slug, int $limit = 3): array
{
    $current = get_service($slug);
    if (!$current) {
        return [];
    }
    $same = services_by_category($current['category']);
    unset($same[$slug]);
    return array_slice($same, 0, $limit, true);
}

/** Homepage featured products (ordered, max 6). */
function featured_home_products(int $limit = 6): array
{
    global $FEATURED, $SERVICES;
    $out = [];
    $slugs = is_array($FEATURED['home'] ?? null) ? $FEATURED['home'] : [];

    foreach ($slugs as $slug) {
        if (isset($SERVICES[$slug])) {
            $out[$slug] = $SERVICES[$slug];
        }
        if (count($out) >= $limit) {
            return $out;
        }
    }

    if ($out) {
        return $out;
    }

    /* Fallback: first aluminium products */
    foreach (services_by_category('aluminium') as $slug => $svc) {
        $out[$slug] = $svc;
        if (count($out) >= $limit) {
            break;
        }
    }
    return $out;
}

function abs_url(string $path): string
{
    global $SITE;
    $base = rtrim($SITE['base_url'] ?? '', '/');
    $path = ltrim(str_replace('\\', '/', $path), '/');
    if ($base === '') {
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || ((int) ($_SERVER['SERVER_PORT'] ?? 0) === 443);
        $scheme = $https ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $root = rainish_web_root();
        $base = $scheme . '://' . $host . $root;
    }
    return $base . '/' . $path;
}
