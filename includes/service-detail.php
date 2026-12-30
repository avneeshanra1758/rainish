<?php
/**
 * Shared service / product detail template.
 * Each services/*.php sets $service_slug then requires this file.
 */
require_once __DIR__ . '/bootstrap.php';

$service = get_service($service_slug ?? '');
if (!$service) {
    http_response_code(404);
    $page_key = 'home';
    require __DIR__ . '/header.php';
    echo '<section class="section"><div class="container"><h1>Page not found</h1><p><a href="' . e(page_url('index.php')) . '">Return home</a></p></div></section>';
    require __DIR__ . '/footer.php';
    exit;
}

$page_key = $service['category'];
$canonical_path = 'services/' . $service['slug'] . '.php';
$breadcrumbs = [
    ['label' => 'Home', 'path' => 'index.php'],
];
if ($service['category'] === 'aluminium') {
    $breadcrumbs[] = ['label' => 'Aluminium', 'path' => 'aluminium-windows.php'];
    $parentLabel = 'Aluminium Windows & Doors';
    $parentUrl = 'aluminium-windows.php';
} elseif ($service['category'] === 'upvc-windows') {
    $breadcrumbs[] = ['label' => 'uPVC Windows', 'path' => 'upvc-windows.php'];
    $parentLabel = 'uPVC Windows';
    $parentUrl = 'upvc-windows.php';
} elseif ($service['category'] === 'upvc-doors') {
    $breadcrumbs[] = ['label' => 'uPVC Doors', 'path' => 'upvc-doors.php'];
    $parentLabel = 'uPVC Doors';
    $parentUrl = 'upvc-doors.php';
} else {
    $breadcrumbs[] = ['label' => 'Services', 'path' => 'services.php'];
    $page_key = 'services';
    $parentLabel = 'All Services';
    $parentUrl = 'services.php';
}
$breadcrumbs[] = ['label' => $service['name'], 'path' => ''];

$body_class = 'page-service';
require __DIR__ . '/header.php';

$related = related_services($service['slug'], 3);
$wa = whatsapp_enquiry($service['name']);
$categoryLabel = ucwords(str_replace('-', ' ', $service['category']));
?>

<section class="svc-hero">
  <div class="svc-hero__media">
    <img src="<?= e(asset($service['image'])) ?>" alt="<?= e($service['name']) ?> in Ghaziabad — RAINISH INDIA" class="svc-hero__img" width="1600" height="900" fetchpriority="high">
    <div class="svc-hero__overlay"></div>
  </div>
  <div class="svc-hero__content">
    <?php require __DIR__ . '/breadcrumbs.php'; ?>
    <p class="eyebrow svc-hero__eyebrow"><?= e($categoryLabel) ?></p>
    <h1 class="svc-hero__title"><?= e($service['name']) ?> in Ghaziabad</h1>
    <p class="svc-hero__lead"><?= e($service['short']) ?></p>
    <div class="svc-hero__actions">
      <a href="<?= e($wa) ?>" class="btn btn--whatsapp" target="_blank" rel="noopener noreferrer">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Us
      </a>
      <a href="<?= e($SITE['phone_links']['primary']) ?>" class="btn btn--light">
        <i class="fa-solid fa-phone" aria-hidden="true"></i> <?= e($SITE['phones']['primary']) ?>
      </a>
      <a href="<?= e(page_url('contact.php')) ?>" class="btn btn--outline-light">Get a Quote</a>
    </div>
  </div>
</section>

<section class="svc-highlights">
  <div class="container svc-highlights__grid">
    <div class="svc-highlight">
      <i class="fa-solid fa-ruler-combined" aria-hidden="true"></i>
      <div>
        <strong>Custom Measured</strong>
        <span>Fabricated to your exact opening size</span>
      </div>
    </div>
    <div class="svc-highlight">
      <i class="<?= e($service['icon']) ?>" aria-hidden="true"></i>
      <div>
        <strong><?= e($categoryLabel) ?></strong>
        <span>Premium system for Indian homes &amp; projects</span>
      </div>
    </div>
    <div class="svc-highlight">
      <i class="fa-solid fa-screwdriver-wrench" aria-hidden="true"></i>
      <div>
        <strong>Professional Install</strong>
        <span>Alignment, sealing and finish-focused fitting</span>
      </div>
    </div>
    <div class="svc-highlight">
      <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
      <div>
        <strong>Ghaziabad &amp; NCR</strong>
        <span>Based in Wave City, Sadikpur</span>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="svc-layout">
      <div class="svc-intro" data-animate="fade-up">
        <div class="svc-intro__copy">
          <p class="eyebrow">Overview</p>
          <h2 class="section-title">About <?= e($service['name']) ?></h2>
          <div class="lead rich-content"><?= rich($service['long'] ?? '') ?></div>
          <p>At RAINISH INDIA in Wave City, Ghaziabad, we help you confirm the right configuration, measure accurately, fabricate to size and install with care — for homes, villas, apartments and commercial spaces across NCR.</p>
        </div>
        <div class="svc-intro__media">
          <img src="<?= e(asset($service['image'])) ?>" alt="<?= e($service['name']) ?> detail" loading="lazy" width="900" height="700">
        </div>
      </div>

      <aside class="svc-aside">
        <div class="svc-card">
          <p class="svc-card__label">Enquire now</p>
          <h3>Planning <?= e($service['name']) ?>?</h3>
          <p>Share opening photos or site details for faster guidance and a practical next step.</p>
          <ul class="svc-card__points">
            <li><i class="fa-solid fa-check" aria-hidden="true"></i> Free product consultation</li>
            <li><i class="fa-solid fa-check" aria-hidden="true"></i> Site measurement support</li>
            <li><i class="fa-solid fa-check" aria-hidden="true"></i> Custom fabrication &amp; install</li>
          </ul>
          <a href="<?= e($wa) ?>" class="btn btn--whatsapp btn--block" target="_blank" rel="noopener noreferrer">
            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Us
          </a>
          <a href="<?= e($SITE['phone_links']['primary']) ?>" class="btn btn--light btn--block">
            <i class="fa-solid fa-phone" aria-hidden="true"></i> <?= e($SITE['phones']['primary']) ?>
          </a>
          <a href="<?= e($SITE['phone_links']['secondary']) ?>" class="btn btn--outline-light btn--block">
            <i class="fa-solid fa-phone" aria-hidden="true"></i> <?= e($SITE['phones']['secondary']) ?>
          </a>
          <a href="<?= e(page_url('contact.php')) ?>" class="svc-card__link">Or send an enquiry form →</a>
          <a href="<?= e(page_url($parentUrl)) ?>" class="svc-card__link">Browse <?= e($parentLabel) ?> →</a>
        </div>
      </aside>
    </div>

    <div class="svc-full">
      <?php if (!empty($service['features'])): ?>
      <div class="svc-block" data-animate="fade-up">
        <p class="eyebrow">Key Features</p>
        <h2 class="section-title">What Makes This System Work</h2>
        <ul class="svc-features">
          <?php foreach ($service['features'] as $f): ?>
            <li>
              <span class="svc-features__icon"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
              <span><?= e($f) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>

      <?php if (!empty($service['benefits'])): ?>
      <div class="svc-block" data-animate="fade-up">
        <p class="eyebrow">Benefits</p>
        <h2 class="section-title">Everyday Advantages</h2>
        <div class="svc-benefits">
          <?php foreach ($service['benefits'] as $b): ?>
            <article class="svc-benefit">
              <i class="<?= e($service['icon']) ?>" aria-hidden="true"></i>
              <h3><?= e($b) ?></h3>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

      <?php if (!empty($service['applications'])): ?>
      <div class="svc-block" data-animate="fade-up">
        <p class="eyebrow">Applications</p>
        <h2 class="section-title">Where It Fits Best</h2>
        <div class="svc-apps">
          <?php foreach ($service['applications'] as $app): ?>
            <span class="svc-app"><?= e($app) ?></span>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

      <div class="svc-why" data-animate="fade-up">
        <div>
          <p class="eyebrow">Why RAINISH INDIA</p>
          <h2 class="section-title">A Clear Local Approach</h2>
          <p>Choosing <?= e($service['name']) ?> is about matching the opening to how you live or work. We keep communication practical — what is recommended, why it suits your space, and how measurement, fabrication and installation will proceed.</p>
        </div>
        <ul class="svc-why__list">
          <li><i class="fa-solid fa-check" aria-hidden="true"></i> Honest product guidance without unrealistic claims</li>
          <li><i class="fa-solid fa-check" aria-hidden="true"></i> Made-to-measure fabrication for real site openings</li>
          <li><i class="fa-solid fa-check" aria-hidden="true"></i> WhatsApp and phone support for quick enquiries</li>
          <li><i class="fa-solid fa-check" aria-hidden="true"></i> Installation focus on alignment, sealing and finish</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<?php if (!empty($service['faq'])): ?>
<section class="section section--muted">
  <div class="container svc-faq">
    <div class="faq-section__grid">
      <div class="faq-section__intro" data-animate="fade-up">
        <p class="eyebrow">FAQ</p>
        <h2 class="section-title">Questions about <?= e($service['name']) ?></h2>
        <p class="lead">Practical answers before you choose, measure or install <?= e($service['name']) ?> in Ghaziabad.</p>
        <div class="faq-section__cta">
          <a href="<?= e($wa) ?>" class="btn btn--whatsapp" target="_blank" rel="noopener noreferrer">
            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Us
          </a>
          <a href="<?= e($SITE['phone_links']['primary']) ?>" class="btn btn--primary">
            <i class="fa-solid fa-phone" aria-hidden="true"></i> Call Now
          </a>
        </div>
      </div>
      <div class="faq-list">
        <?php foreach ($service['faq'] as $i => $item): ?>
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
<?php endif; ?>

<?php if ($related): ?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow">Explore more</p>
        <h2 class="section-title">Related Products</h2>
      </div>
      <a href="<?= e(page_url($parentUrl)) ?>" class="btn btn--outline">View All</a>
    </div>
    <div class="product-grid">
      <?php foreach ($related as $rel): ?>
        <article class="product-card" data-animate="fade-up">
          <a href="<?= e(service_url($rel['slug'])) ?>" class="product-card__media">
            <img src="<?= e(asset($rel['image'])) ?>" alt="<?= e($rel['name']) ?>" loading="lazy" width="800" height="600">
          </a>
          <div class="product-card__body">
            <h3><a href="<?= e(service_url($rel['slug'])) ?>"><?= e($rel['name']) ?></a></h3>
            <p><?= e($rel['short']) ?></p>
            <div class="product-card__actions">
              <a href="<?= e(service_url($rel['slug'])) ?>" class="text-link">Learn More</a>
              <a href="<?= e(whatsapp_enquiry($rel['name'])) ?>" class="btn btn--whatsapp btn--sm" target="_blank" rel="noopener noreferrer">
                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Us
              </a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php
require __DIR__ . '/footer.php';
