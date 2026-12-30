<?php
$page_key = 'aluminium';
$canonical_path = 'aluminium-windows.php';
$breadcrumbs = [
    ['label' => 'Home', 'path' => 'index.php'],
    ['label' => 'Aluminium Doors & Windows', 'path' => ''],
];
require __DIR__ . '/includes/header.php';
$all = services_by_category('aluminium');
$windows = array_filter($all, fn($s) => ($s['type'] ?? '') === 'window');
$doors = array_filter($all, fn($s) => ($s['type'] ?? '') === 'door');
$other = array_filter($all, fn($s) => !in_array($s['type'] ?? '', ['window', 'door'], true));
?>

<section class="page-hero">
  <div class="page-hero__media">
    <img class="page-hero__img" src="<?= e(asset('assets/images/categories/aluminium-category.jpg')) ?>" alt="Premium aluminium sliding doors and windows in Ghaziabad" width="1600" height="900" fetchpriority="high">
    <div class="page-hero__overlay"></div>
  </div>
  <div class="page-hero__content">
    <?php require __DIR__ . '/includes/breadcrumbs.php'; ?>
    <p class="eyebrow">Aluminium Collection</p>
    <h1 class="page-hero__title">Aluminium Sliding Doors &amp; Windows</h1>
    <p class="page-hero__lead">Premium aluminium doors, windows, glass railing and skylights for modern homes, offices and commercial façades — slim sightlines, smooth operation and durable finishes.</p>
    <div class="page-hero__actions">
      <a href="<?= e(whatsapp_enquiry('Aluminium Sliding Doors and Windows')) ?>" class="btn btn--whatsapp" target="_blank" rel="noopener noreferrer">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Us
      </a>
      <a href="<?= e(page_url('contact.php')) ?>" class="btn btn--light">Get a Free Quote</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <h2 class="section-title">Aluminium Windows</h2>
        <p class="section-sub">Sliding, casement, tilt &amp; turn, vertical sliding, parallel and pivot aluminium windows.</p>
      </div>
    </div>
    <?php $products = $windows; require __DIR__ . '/includes/product-grid.php'; ?>
  </div>
</section>

<section class="section section--muted" id="doors">
  <div class="container">
    <div class="section-head">
      <div>
        <h2 class="section-title">Aluminium Doors</h2>
        <p class="section-sub">Sliding, lift &amp; slide, fold &amp; slide, pocket, synchronized, perfection slide and French aluminium doors.</p>
      </div>
    </div>
    <?php $products = $doors; require __DIR__ . '/includes/product-grid.php'; ?>
  </div>
</section>

<?php if ($other): ?>
<section class="section" id="railing-more">
  <div class="container">
    <div class="section-head">
      <div>
        <h2 class="section-title">Aluminium Glass Railing &amp; Skylights</h2>
        <p class="section-sub">Architectural aluminium railing, glass railing systems and skylights for modern residential and commercial spaces.</p>
      </div>
    </div>
    <?php $products = $other; require __DIR__ . '/includes/product-grid.php'; ?>
  </div>
</section>
<?php endif; ?>

<?php
require __DIR__ . '/includes/footer.php';
