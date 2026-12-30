<?php
$page_key = 'upvc-doors';
$canonical_path = 'upvc-doors.php';
$breadcrumbs = [
    ['label' => 'Home', 'path' => 'index.php'],
    ['label' => 'uPVC Doors', 'path' => ''],
];
require __DIR__ . '/includes/header.php';
$products = services_by_category('upvc-doors');
?>

<section class="page-hero">
  <div class="page-hero__media">
    <img class="page-hero__img" src="<?= e(asset('assets/images/categories/upvc-doors-category.jpg')) ?>" alt="uPVC doors in Ghaziabad by RAINISH INDIA" width="1600" height="900" fetchpriority="high">
    <div class="page-hero__overlay"></div>
  </div>
  <div class="page-hero__content">
    <?php require __DIR__ . '/includes/breadcrumbs.php'; ?>
    <p class="eyebrow">uPVC Collection</p>
    <h1 class="page-hero__title">Premium uPVC Doors</h1>
    <p class="page-hero__lead">uPVC sliding, French, fold &amp; slide, lift &amp; slide, patio and low-threshold doors for balconies, terraces and modern living spaces.</p>
    <div class="page-hero__actions">
      <a href="<?= e(whatsapp_enquiry('uPVC Doors')) ?>" class="btn btn--whatsapp" target="_blank" rel="noopener noreferrer">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Us
      </a>
      <a href="<?= e($SITE['phone_links']['primary']) ?>" class="btn btn--light">Talk to Our Expert</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <h2 class="section-title">Our uPVC Door Range</h2>
        <p class="section-sub">Practical access solutions with insulating frames and configurations for Indian homes and commercial interiors.</p>
      </div>
    </div>
    <?php require __DIR__ . '/includes/product-grid.php'; ?>
  </div>
</section>

<?php
require __DIR__ . '/includes/footer.php';
