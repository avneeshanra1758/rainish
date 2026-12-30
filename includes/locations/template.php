<?php
/**
 * Premium location detail template
 * Expects: $location
 */
if (empty($location) || empty($location['slug'])) {
    http_response_code(404);
    $page_key = 'locations';
    require dirname(__DIR__) . '/header.php';
    echo '<section class="section"><div class="container"><h1>Location not found</h1><p><a href="' . e(location_url()) . '">Browse all locations</a></p></div></section>';
    require dirname(__DIR__) . '/footer.php';
    exit;
}

$page_key = 'locations';
$canonical_path = 'locations/' . $location['slug'] . '/';
$meta = [
    'title' => $location['meta_title'],
    'description' => $location['meta_description'],
    'keywords' => implode(', ', array_merge(
        [$location['primary_keyword']],
        array_slice($location['secondary_keywords'], 0, 5),
        $location['lsi_keywords']
    )),
    'og_title' => $location['hero_title'],
    'og_description' => $location['meta_description'],
    'og_image' => $location['hero_image'],
    'robots' => 'index, follow',
];
$breadcrumbs = [
    ['label' => 'Home', 'path' => 'index.php'],
    ['label' => 'Locations', 'path' => 'locations/'],
    ['label' => $location['name'], 'path' => ''],
];
$body_class = 'page-location';
require dirname(__DIR__) . '/header.php';

$wa = whatsapp_link('Hello ' . $SITE['company_name'] . ', I am looking for Aluminium/uPVC Windows & Doors in ' . $location['name'] . '. Please share details.');
$relatedLocs = related_location_items($location, 6);
$relatedSvc = location_related_services($location, 5);

$pillars = [
    [
        'icon' => 'fa-solid fa-building',
        'title' => 'Aluminium Windows in ' . $location['name'],
        'text' => $location['aluminium_windows'],
        'link' => page_url('aluminium-windows.php'),
        'link_label' => 'View aluminium windows',
        'image' => 'assets/images/categories/aluminium-category.jpg',
    ],
    [
        'icon' => 'fa-solid fa-door-open',
        'title' => 'Aluminium Doors in ' . $location['name'],
        'text' => $location['aluminium_doors'],
        'link' => page_url('aluminium-windows.php') . '#doors',
        'link_label' => 'View aluminium doors',
        'image' => 'assets/images/aluminium/aluminium-sliding-door.jpg',
    ],
    [
        'icon' => 'fa-solid fa-window-restore',
        'title' => 'uPVC Windows in ' . $location['name'],
        'text' => $location['upvc_windows'],
        'link' => page_url('upvc-windows.php'),
        'link_label' => 'View uPVC windows',
        'image' => 'assets/images/categories/upvc-windows-category.jpg',
    ],
    [
        'icon' => 'fa-solid fa-border-all',
        'title' => 'uPVC Doors in ' . $location['name'],
        'text' => $location['upvc_doors'],
        'link' => page_url('upvc-doors.php'),
        'link_label' => 'View uPVC doors',
        'image' => 'assets/images/categories/upvc-doors-category.jpg',
    ],
];
?>

<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => $location['hero_title'],
    'description' => $location['meta_description'],
    'provider' => [
        '@type' => 'LocalBusiness',
        'name' => $SITE['company_name'],
        'telephone' => ['+91' . $SITE['phones']['primary'], '+91' . $SITE['phones']['secondary']],
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $SITE['address']['line1'] . ', ' . $SITE['address']['line2'],
            'addressLocality' => $SITE['address']['city'],
            'addressRegion' => $SITE['address']['state'],
            'postalCode' => $SITE['address']['pincode'],
            'addressCountry' => 'IN',
        ],
    ],
    'areaServed' => ['@type' => 'Place', 'name' => $location['schema_area']],
    'serviceType' => 'Aluminium and uPVC Windows and Doors',
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
</script>
<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(fn($f) => [
        '@type' => 'Question',
        'name' => $f['q'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
    ], $location['faq']),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
</script>

<section class="loc-hero">
  <div class="loc-hero__media">
    <img class="loc-hero__img" src="<?= e(asset($location['hero_image'])) ?>" alt="<?= e($location['primary_keyword']) ?> — RAINISH INDIA" width="1920" height="1080" fetchpriority="high">
    <div class="loc-hero__overlay"></div>
  </div>
  <div class="loc-hero__content">
    <?php require dirname(__DIR__) . '/breadcrumbs.php'; ?>
    <p class="eyebrow loc-hero__eyebrow"><?= e($location['city']) ?> · Service Area</p>
    <h1 class="loc-hero__title"><?= e($location['hero_title']) ?></h1>
    <p class="loc-hero__lead"><?= e($location['hero_description']) ?></p>
    <div class="loc-hero__actions">
      <a href="<?= e($wa) ?>" class="btn btn--whatsapp" target="_blank" rel="noopener noreferrer">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Us
      </a>
      <a href="<?= e($SITE['phone_links']['primary']) ?>" class="btn btn--light">
        <i class="fa-solid fa-phone" aria-hidden="true"></i> <?= e($SITE['phones']['primary']) ?>
      </a>
      <a href="<?= e(page_url('contact.php')) ?>" class="btn btn--outline-light">Get a Free Quote</a>
    </div>
  </div>
</section>

<section class="loc-highlights">
  <div class="container loc-highlights__grid">
    <div class="loc-highlight">
      <i class="fa-solid fa-ruler-combined" aria-hidden="true"></i>
      <div>
        <strong>Custom Measured</strong>
        <span>Fabrication to your opening sizes in <?= e($location['name']) ?></span>
      </div>
    </div>
    <div class="loc-highlight">
      <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
      <div>
        <strong>Aluminium &amp; uPVC</strong>
        <span>Windows, doors and project packages</span>
      </div>
    </div>
    <div class="loc-highlight">
      <i class="fa-solid fa-screwdriver-wrench" aria-hidden="true"></i>
      <div>
        <strong>Installed Locally</strong>
        <span>Professional fitting for homes &amp; commercial spaces</span>
      </div>
    </div>
    <div class="loc-highlight">
      <i class="fa-solid fa-comments" aria-hidden="true"></i>
      <div>
        <strong>Free Consultation</strong>
        <span>Call, WhatsApp or visit Wave City</span>
      </div>
    </div>
  </div>
</section>

<section class="section loc-intro-section">
  <div class="container loc-intro">
    <div class="loc-intro__copy" data-animate="fade-right">
      <p class="eyebrow">Local overview</p>
      <h2 class="section-title">Fenestration for <?= e($location['name']) ?></h2>
      <p class="lead"><?= e($location['intro']) ?></p>
      <div class="loc-intro__cta">
        <a href="<?= e(service_url('site-measurement')) ?>" class="btn btn--primary">Request Site Measurement</a>
        <a href="<?= e(location_url()) ?>" class="btn btn--outline">All Locations</a>
      </div>
    </div>
    <aside class="loc-side-card" data-animate="fade-left">
      <p class="loc-side-card__label">Serving</p>
      <h3><?= e($location['name']) ?></h3>
      <p><?= e($location['city']) ?>, Uttar Pradesh / NCR</p>
      <ul class="loc-side-card__list">
        <?php foreach (array_slice($location['traits'] ?? [], 0, 3) as $trait): ?>
          <li><i class="fa-solid fa-check" aria-hidden="true"></i> <?= e($trait) ?></li>
        <?php endforeach; ?>
      </ul>
      <a href="<?= e($wa) ?>" class="btn btn--whatsapp btn--block" target="_blank" rel="noopener noreferrer">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Us
      </a>
      <a href="<?= e($SITE['phone_links']['primary']) ?>" class="btn btn--outline-light btn--block">
        <i class="fa-solid fa-phone" aria-hidden="true"></i> Call <?= e($SITE['phones']['primary']) ?>
      </a>
    </aside>
  </div>
</section>

<section class="section section--muted">
  <div class="container split-layout loc-solutions">
    <div data-animate="fade-right">
      <p class="eyebrow">Local solutions</p>
      <h2 class="section-title">Window &amp; Door Solutions for <?= e($location['name']) ?></h2>
      <p><?= e($location['solutions']) ?></p>
      <div class="chip-row">
        <?php foreach ($location['applications'] as $app): ?>
          <span class="chip"><?= e($app) ?></span>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="loc-photo-stack" data-animate="fade-left">
      <div class="loc-photo-stack__main media-frame">
        <img src="<?= e(asset($location['section_image_a'])) ?>" alt="Window and door solutions for <?= e($location['name']) ?>" loading="lazy" width="900" height="700">
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow">Product range</p>
        <h2 class="section-title">Systems Available in <?= e($location['name']) ?></h2>
        <p class="section-sub">Choose aluminium or uPVC based on opening size, design intent and everyday use.</p>
      </div>
    </div>
    <div class="loc-pillar-grid">
      <?php foreach ($pillars as $p): ?>
        <article class="loc-pillar" data-animate="fade-up">
          <div class="loc-pillar__media">
            <img src="<?= e(asset($p['image'])) ?>" alt="<?= e($p['title']) ?>" loading="lazy" width="800" height="520">
          </div>
          <div class="loc-pillar__body">
            <div class="loc-pillar__icon"><i class="<?= e($p['icon']) ?>" aria-hidden="true"></i></div>
            <h3><?= e($p['title']) ?></h3>
            <p><?= e($p['text']) ?></p>
            <a class="text-link loc-pillar__link" href="<?= e($p['link']) ?>"><?= e($p['link_label']) ?> →</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section loc-custom-band">
  <div class="container loc-custom-band__inner">
    <div data-animate="fade-up">
      <p class="eyebrow">Custom &amp; installation</p>
      <h2 class="section-title">Made for Your Openings in <?= e($location['name']) ?></h2>
      <p><?= e($location['custom_content']) ?></p>
      <p><?= e($location['installation_content']) ?></p>
      <div class="loc-process">
        <div><span>01</span><strong>Consult</strong></div>
        <div><span>02</span><strong>Measure</strong></div>
        <div><span>03</span><strong>Fabricate</strong></div>
        <div><span>04</span><strong>Install</strong></div>
      </div>
      <div class="loc-intro__cta">
        <a href="<?= e(service_url('design-consultation')) ?>" class="btn btn--light">Design Consultation</a>
        <a href="<?= e(service_url('professional-installation')) ?>" class="btn btn--outline-light">Installation</a>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="loc-why" data-animate="fade-up">
      <div>
        <p class="eyebrow">Why RAINISH INDIA</p>
        <h2 class="section-title">A Clear, Local Approach</h2>
        <p><?= e($location['why_content']) ?></p>
      </div>
      <ul class="loc-why__points">
        <li><i class="fa-solid fa-check" aria-hidden="true"></i> Honest product guidance — aluminium or uPVC by opening</li>
        <li><i class="fa-solid fa-check" aria-hidden="true"></i> Site measurement before fabrication</li>
        <li><i class="fa-solid fa-check" aria-hidden="true"></i> Coordinated delivery &amp; professional installation</li>
        <li><i class="fa-solid fa-check" aria-hidden="true"></i> Based in Wave City, serving <?= e($location['name']) ?> &amp; NCR</li>
      </ul>
    </div>
  </div>
</section>

<section class="section section--muted">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow">Applications in <?= e($location['name']) ?></p>
        <h2 class="section-title">Spaces We Support Locally</h2>
      </div>
    </div>
    <div class="app-grid">
      <?php
      $appMap = [
        'Luxury Homes' => 'luxury-homes', 'Villas' => 'villas', 'Homes' => 'luxury-homes',
        'Apartments' => 'apartments', 'Offices' => 'offices', 'Commercial Buildings' => 'commercial',
        'Retail Spaces' => 'retail', 'Hotels' => 'hotels', 'Clubhouses' => 'architectural',
        'Architectural Projects' => 'architectural', 'Industrial Projects' => 'commercial',
      ];
      foreach ($location['applications'] as $appLabel):
        $file = $appMap[$appLabel] ?? 'architectural';
      ?>
        <div class="app-card">
          <img src="<?= e(asset('assets/images/applications/' . $file . '.jpg')) ?>" alt="<?= e($appLabel) ?> fenestration in <?= e($location['name']) ?>" loading="lazy" width="600" height="450">
          <span><?= e($appLabel) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--muted">
  <div class="container loc-faq-wrap">
    <div class="faq-section__grid">
      <div class="faq-section__intro" data-animate="fade-up">
        <p class="eyebrow">FAQ</p>
        <h2 class="section-title">Questions about <?= e($location['name']) ?></h2>
        <p class="lead">Clear answers on aluminium and uPVC windows &amp; doors for homes and projects in <?= e($location['name']) ?>.</p>
        <div class="faq-section__cta">
          <a href="<?= e($wa) ?>" class="btn btn--whatsapp" target="_blank" rel="noopener noreferrer">
            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Us
          </a>
          <a href="<?= e($SITE['phone_links']['primary']) ?>" class="btn btn--primary">
            <i class="fa-solid fa-phone" aria-hidden="true"></i> Call Now
          </a>
        </div>
      </div>
      <div class="faq-list loc-faq">
        <?php foreach ($location['faq'] as $i => $item): ?>
          <details class="faq-item" data-animate="fade-up" <?= $i === 0 ? 'open' : '' ?>>
            <summary>
              <span class="faq-item__num"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
              <span class="faq-item__q"><?= e($item['q']) ?></span>
              <span class="faq-item__icon" aria-hidden="true">
                <i class="fa-solid fa-plus"></i>
                <i class="fa-solid fa-minus"></i>
              </span>
            </summary>
            <div class="faq-item__body">
              <p><?= e($item['a']) ?></p>
            </div>
          </details>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php if ($relatedSvc): ?>
<section class="section section--muted">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow">Related services</p>
        <h2 class="section-title">Popular Systems for <?= e($location['name']) ?></h2>
      </div>
      <a href="<?= e(page_url('services.php')) ?>" class="btn btn--outline">All Services</a>
    </div>
    <?php $products = $relatedSvc; $card_style = 'simple'; require dirname(__DIR__) . '/product-grid.php'; ?>
  </div>
</section>
<?php endif; ?>

<?php if ($relatedLocs): ?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow">Nearby areas</p>
        <h2 class="section-title">Related Locations</h2>
      </div>
      <a href="<?= e(location_url()) ?>" class="btn btn--outline">All Locations</a>
    </div>
    <div class="location-card-grid">
      <?php foreach ($relatedLocs as $rel): ?>
        <article class="location-card location-card--rich" data-animate="fade-up">
          <p class="location-card__city"><?= e($rel['city']) ?></p>
          <h3><?= e($rel['name']) ?></h3>
          <p><?= e($rel['card_description']) ?></p>
          <a class="btn btn--outline btn--sm" href="<?= e(location_url($rel['slug'])) ?>">Explore <?= e($rel['name']) ?></a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php
require dirname(__DIR__) . '/footer.php';
