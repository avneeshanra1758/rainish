<?php
/**
 * SEO head tags + JSON-LD (on-page + technical)
 * Expects: $page_key, optional $service, optional $breadcrumbs, optional $canonical_path
 */
if (!isset($meta)) {
    $meta = get_seo($page_key ?? 'home', $service ?? null);
}
$canonical = $canonical ?? abs_url(ltrim(str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? 'index.php'), '/'));
if (!empty($canonical_path)) {
    $canonical = abs_url($canonical_path);
}

$og_image = abs_url(ltrim($meta['og_image'], '/'));
$og_image_alt = $meta['og_image_alt'] ?? ($meta['og_title'] ?? $meta['title']);
$siteName = $SITE['company_name'];
$homeUrl = abs_url('index.php');
$logoUrl = abs_url(ltrim($SITE['logo'], '/'));
$geo = $SITE['geo'] ?? [];
$sameAs = array_values(array_filter($SITE['social'] ?? [], fn($u) => is_string($u) && $u !== '' && $u !== '#'));

$robots = $meta['robots'] ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
?>
<title><?= e($meta['title']) ?></title>
<meta name="description" content="<?= e($meta['description']) ?>">
<meta name="keywords" content="<?= e($meta['keywords']) ?>">
<meta name="robots" content="<?= e($robots) ?>">
<meta name="googlebot" content="<?= e($robots) ?>">
<meta name="author" content="<?= e($siteName) ?>">
<meta name="publisher" content="<?= e($siteName) ?>">
<meta name="geo.region" content="IN-UP">
<meta name="geo.placename" content="Ghaziabad">
<?php if (!empty($geo['latitude']) && !empty($geo['longitude'])): ?>
<meta name="geo.position" content="<?= e($geo['latitude'] . ';' . $geo['longitude']) ?>">
<meta name="ICBM" content="<?= e($geo['latitude'] . ', ' . $geo['longitude']) ?>">
<?php endif; ?>
<link rel="canonical" href="<?= e($canonical) ?>">
<link rel="alternate" hreflang="en-IN" href="<?= e($canonical) ?>">
<link rel="alternate" hreflang="x-default" href="<?= e($canonical) ?>">

<meta property="og:type" content="<?= e(!empty($service) ? 'product' : 'website') ?>">
<meta property="og:site_name" content="<?= e($siteName) ?>">
<meta property="og:title" content="<?= e($meta['og_title']) ?>">
<meta property="og:description" content="<?= e($meta['og_description']) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e($og_image) ?>">
<meta property="og:image:alt" content="<?= e($og_image_alt) ?>">
<meta property="og:locale" content="en_IN">
<meta property="og:locale:alternate" content="hi_IN">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($meta['og_title']) ?>">
<meta name="twitter:description" content="<?= e($meta['og_description']) ?>">
<meta name="twitter:image" content="<?= e($og_image) ?>">
<meta name="twitter:image:alt" content="<?= e($og_image_alt) ?>">

<?php
/* Organization + LocalBusiness */
$businessSchema = [
    '@context' => 'https://schema.org',
    '@type' => ['HomeAndConstructionBusiness', 'LocalBusiness'],
    '@id' => $homeUrl . '#business',
    'name' => $siteName,
    'alternateName' => [
        'Aluminium Windows and Doors in Ghaziabad',
        'Aluminium Windows Ghaziabad',
        'uPVC Windows Ghaziabad',
    ],
    'description' => 'RAINISH INDIA supplies and installs premium aluminium and uPVC windows and doors in Ghaziabad and Delhi NCR — custom fabrication, site measurement and professional installation.',
    'url' => $homeUrl,
    'telephone' => ['+91' . $SITE['phones']['primary'], '+91' . $SITE['phones']['secondary']],
    'email' => $SITE['email'],
    'image' => [$logoUrl, $og_image],
    'logo' => $logoUrl,
    'priceRange' => '₹₹',
    'currenciesAccepted' => 'INR',
    'paymentAccepted' => 'Cash, UPI, Bank Transfer',
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => $SITE['address']['line1'] . ', ' . $SITE['address']['line2'],
        'addressLocality' => 'Ghaziabad',
        'addressRegion' => 'Uttar Pradesh',
        'postalCode' => $SITE['address']['pincode'],
        'addressCountry' => 'IN',
    ],
    'hasMap' => $SITE['address']['maps_link'] ?? '',
    'openingHoursSpecification' => [
        [
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
            'opens' => '10:00',
            'closes' => '19:00',
        ],
    ],
    'areaServed' => [
        ['@type' => 'City', 'name' => 'Ghaziabad'],
        ['@type' => 'City', 'name' => 'Noida'],
        ['@type' => 'AdministrativeArea', 'name' => 'Delhi NCR'],
    ],
    'knowsAbout' => [
        'Aluminium Windows and Doors in Ghaziabad',
        'Aluminium Sliding Windows',
        'Aluminium Casement Windows',
        'Aluminium Sliding Doors',
        'uPVC Windows Ghaziabad',
        'uPVC Doors Ghaziabad',
        'Custom Window Fabrication',
        'Window Installation Ghaziabad',
    ],
    'contactPoint' => [
        [
            '@type' => 'ContactPoint',
            'telephone' => '+91' . $SITE['phones']['primary'],
            'contactType' => 'sales',
            'areaServed' => 'IN',
            'availableLanguage' => ['English', 'Hindi'],
        ],
        [
            '@type' => 'ContactPoint',
            'telephone' => '+91' . $SITE['phones']['primary'],
            'contactType' => 'customer support',
            'contactOption' => 'TollFree',
            'areaServed' => 'IN',
            'availableLanguage' => ['English', 'Hindi'],
        ],
    ],
];
if (!empty($geo['latitude']) && !empty($geo['longitude'])) {
    $businessSchema['geo'] = [
        '@type' => 'GeoCoordinates',
        'latitude' => (float) $geo['latitude'],
        'longitude' => (float) $geo['longitude'],
    ];
}
if ($sameAs) {
    $businessSchema['sameAs'] = $sameAs;
}
?>
<script type="application/ld+json">
<?= json_encode($businessSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
</script>

<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'WebSite',
    '@id' => $homeUrl . '#website',
    'name' => $siteName,
    'url' => $homeUrl,
    'description' => 'Premium aluminium and uPVC windows and doors in Ghaziabad by RAINISH INDIA.',
    'publisher' => ['@id' => $homeUrl . '#business'],
    'inLanguage' => 'en-IN',
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
</script>

<?php if (!empty($breadcrumbs)): ?>
<?php
$crumbItems = [];
foreach ($breadcrumbs as $i => $crumb) {
    $item = [
        '@type' => 'ListItem',
        'position' => $i + 1,
        'name' => $crumb['label'],
    ];
    $path = $crumb['path'] ?? '';
    if ($path !== '') {
        $item['item'] = abs_url($path);
    } else {
        $item['item'] = $canonical;
    }
    $crumbItems[] = $item;
}
?>
<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => $crumbItems,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
</script>
<?php endif; ?>

<?php if (!empty($service)): ?>
<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    '@id' => $canonical . '#service',
    'name' => $service['name'] . ' in Ghaziabad',
    'alternateName' => $service['name'],
    'description' => $service['long'] ?? $service['short'],
    'url' => $canonical,
    'image' => abs_url(ltrim($service['image'], '/')),
    'serviceType' => $service['type'] ?? 'Window and Door',
    'provider' => ['@id' => $homeUrl . '#business'],
    'areaServed' => [
        ['@type' => 'City', 'name' => 'Ghaziabad'],
        ['@type' => 'AdministrativeArea', 'name' => 'Delhi NCR'],
    ],
    'offers' => [
        '@type' => 'Offer',
        'availability' => 'https://schema.org/InStock',
        'priceCurrency' => 'INR',
        'url' => $canonical,
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
</script>
<?php if (!empty($service['faq'])): ?>
<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(static function ($item) {
        return [
            '@type' => 'Question',
            'name' => $item['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $item['a'],
            ],
        ];
    }, $service['faq']),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
</script>
<?php endif; ?>
<?php endif; ?>

<?php if (($page_key ?? '') === 'contact'): ?>
<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'ContactPage',
    'name' => 'Contact RAINISH INDIA — Wave City, Ghaziabad',
    'url' => $canonical,
    'description' => $meta['description'],
    'mainEntity' => ['@id' => $homeUrl . '#business'],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
</script>
<?php endif; ?>

<?php if (($page_key ?? '') === 'about'): ?>
<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'AboutPage',
    'name' => 'About RAINISH INDIA',
    'url' => $canonical,
    'description' => $meta['description'],
    'mainEntity' => ['@id' => $homeUrl . '#business'],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
</script>
<?php endif; ?>
