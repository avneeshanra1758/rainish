<?php
$page_key = 'services';
$body_class = 'page-services';
$canonical_path = 'services.php';
$breadcrumbs = [
    ['label' => 'Home', 'path' => 'index.php'],
    ['label' => 'Products', 'path' => ''],
];
require __DIR__ . '/includes/header.php';

$aluminium = services_by_category('aluminium');
$upvcWindows = services_by_category('upvc-windows');
$upvcDoors = services_by_category('upvc-doors');
$proServices = services_by_category('services');
$total = count($aluminium) + count($upvcWindows) + count($upvcDoors) + count($proServices);
?>

<section class="page-hero page-hero--services">
  <div class="page-hero__media">
    <img class="page-hero__img" src="<?= e(asset('assets/images/about/custom-fabrication.jpg')) ?>" alt="RAINISH INDIA complete windows doors and services" width="1600" height="900" fetchpriority="high">
    <div class="page-hero__overlay"></div>
  </div>
  <div class="page-hero__content">
    <?php require __DIR__ . '/includes/breadcrumbs.php'; ?>
    <p class="eyebrow">Complete Range · <?= $total ?> Offerings</p>
    <h1 class="page-hero__title">Aluminium &amp; uPVC Products</h1>
    <p class="page-hero__lead">Aluminium sliding doors &amp; windows first — plus glass railing, skylights, premium uPVC systems and professional installation support.</p>
    <div class="page-hero__actions">
      <a href="#aluminium" class="btn btn--accent">Browse Catalogue</a>
      <a href="<?= e(whatsapp_enquiry('aluminium and uPVC windows and doors')) ?>" class="btn btn--whatsapp" target="_blank" rel="noopener noreferrer">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Us
      </a>
    </div>
  </div>
</section>

<nav class="services-jump" aria-label="Service categories">
  <div class="container services-jump__inner">
    <a href="#aluminium">Aluminium <span><?= count($aluminium) ?></span></a>
    <a href="#upvc-windows">uPVC Windows <span><?= count($upvcWindows) ?></span></a>
    <a href="#upvc-doors">uPVC Doors <span><?= count($upvcDoors) ?></span></a>
    <a href="#professional">Services <span><?= count($proServices) ?></span></a>
    <a href="#areas">Areas</a>
  </div>
</nav>

<section class="section services-section" id="aluminium">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow">Aluminium · <?= count($aluminium) ?></p>
        <h2 class="section-title">Aluminium Doors, Windows, Railing &amp; Skylights</h2>
        <p class="section-sub">Sliding aluminium doors &amp; windows lead the range — followed by casements, lift &amp; slide, fold &amp; slide, French doors, glass railing and skylights.</p>
      </div>
    </div>
    <?php $products = $aluminium; $card_style = 'detailed'; require __DIR__ . '/includes/product-grid.php'; ?>
  </div>
</section>

<section class="section section--muted services-section" id="upvc-windows">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow">uPVC Windows · <?= count($upvcWindows) ?></p>
        <h2 class="section-title">uPVC Windows</h2>
        <p class="section-sub">Comfort-focused windows with reliable sealing for apartments, homes and everyday Indian living.</p>
      </div>
    </div>
    <?php $products = $upvcWindows; $card_style = 'detailed'; require __DIR__ . '/includes/product-grid.php'; ?>
  </div>
</section>

<section class="section services-section" id="upvc-doors">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow">uPVC Doors · <?= count($upvcDoors) ?></p>
        <h2 class="section-title">uPVC Doors</h2>
        <p class="section-sub">Balcony, patio and living-space doors — sliding, French, fold &amp; slide, lift &amp; slide and low-threshold options.</p>
      </div>
    </div>
    <?php $products = $upvcDoors; $card_style = 'detailed'; require __DIR__ . '/includes/product-grid.php'; ?>
  </div>
</section>

<section class="section section--muted services-section" id="professional">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow">Professional Services · <?= count($proServices) ?></p>
        <h2 class="section-title">From Design to Installation</h2>
        <p class="section-sub">Consultation, measurement, custom fabrication and professional installation for aluminium and uPVC doors &amp; windows.</p>
      </div>
    </div>
    <?php $products = $proServices; $card_style = 'detailed'; require __DIR__ . '/includes/product-grid.php'; ?>
  </div>
</section>

<section class="section services-section" id="areas">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow">Local SEO</p>
        <h2 class="section-title">Areas We Serve</h2>
        <p class="section-sub">Browse aluminium and uPVC solutions by locality across Ghaziabad, Noida and Delhi NCR.</p>
      </div>
      <a href="<?= e(location_url()) ?>" class="btn btn--primary">View All Locations</a>
    </div>
    <div class="location-card-grid">
      <?php foreach (array_slice($LOCATIONS, 0, 6, true) as $loc): ?>
        <article class="location-card" data-animate="fade-up">
          <p class="location-card__city"><?= e($loc['city']) ?></p>
          <h3><?= e($loc['name']) ?></h3>
          <p><?= e($loc['card_description']) ?></p>
          <a class="btn btn--outline btn--sm" href="<?= e(location_url($loc['slug'])) ?>">Explore <?= e($loc['name']) ?></a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--muted">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow">Process</p>
        <h2 class="section-title">How We Work</h2>
      </div>
    </div>
    <div class="process-list">
      <?php
      $steps = [
        ['01', 'Consultation', 'Discuss openings, design preference, performance needs and timeline with our team.'],
        ['02', 'Site Measurement', 'Accurate survey of openings and site conditions before fabrication begins.'],
        ['03', 'Product Selection', 'Finalise aluminium or uPVC systems, finishes, glazing and hardware.'],
        ['04', 'Precision Fabrication', 'Made-to-measure fabrication with attention to fit, finish and assembly quality.'],
        ['05', 'Delivery & Installation', 'Coordinated delivery and careful installation for reliable long-term performance.'],
      ];
      foreach ($steps as $s): ?>
        <article class="process-item">
          <div class="process-num"><?= e($s[0]) ?></div>
          <h3><?= e($s[1]) ?></h3>
          <p><?= e($s[2]) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php
require __DIR__ . '/includes/footer.php';
