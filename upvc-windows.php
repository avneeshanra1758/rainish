<?php
$page_key = 'upvc-windows';
$canonical_path = 'upvc-windows.php';
$breadcrumbs = [
    ['label' => 'Home', 'path' => 'index.php'],
    ['label' => 'uPVC Windows', 'path' => ''],
];
require __DIR__ . '/includes/header.php';
$products = services_by_category('upvc-windows');
?>

<section class="page-hero">
  <div class="page-hero__media">
    <img class="page-hero__img" src="<?= e(asset('assets/images/categories/upvc-windows-category.jpg')) ?>" alt="uPVC windows in Ghaziabad by RAINISH INDIA" width="1600" height="900" fetchpriority="high">
    <div class="page-hero__overlay"></div>
  </div>
  <div class="page-hero__content">
    <?php require __DIR__ . '/includes/breadcrumbs.php'; ?>
    <p class="eyebrow">uPVC Collection</p>
    <h1 class="page-hero__title">Premium uPVC Windows</h1>
    <p class="page-hero__lead">uPVC sliding, casement, tilt &amp; turn, vertical sliding, parallel and twin-sash windows — smooth operation, low maintenance and energy-conscious comfort for homes and apartments.</p>
    <div class="page-hero__actions">
      <a href="<?= e(whatsapp_enquiry('uPVC Windows')) ?>" class="btn btn--whatsapp" target="_blank" rel="noopener noreferrer">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Us
      </a>
      <a href="<?= e(page_url('upvc-doors.php')) ?>" class="btn btn--light">Explore uPVC Doors</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <h2 class="section-title">Our uPVC Window Range</h2>
        <p class="section-sub">Modern uPVC window series with strong sealing, custom sizes and professional installation.</p>
      </div>
    </div>
    <?php require __DIR__ . '/includes/product-grid.php'; ?>
  </div>
</section>

<?php
require __DIR__ . '/includes/footer.php';
