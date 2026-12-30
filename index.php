<?php
$page_key = 'home';
$canonical_path = 'index.php';
$body_class = 'page-home';
require __DIR__ . '/includes/header.php';

$featuredHome = featured_home_products(6);
$upvcWindows = array_slice(services_by_category('upvc-windows'), 0, 3, true);
$upvcDoors   = array_slice(services_by_category('upvc-doors'), 0, 3, true);
$featuredUpvc = $upvcWindows + $upvcDoors;

$home = page_content('home');
$waMsg = $home['hero_wa_message'] ?? ('Hello ' . $SITE['company_name'] . ', I need Aluminium Sliding Doors and Windows in Ghaziabad.');
$waHome = whatsapp_link($waMsg);

$heroVideo = trim((string) ($home['hero_video'] ?? 'assets/videos/hero.mp4'));
$heroPoster = trim((string) ($home['hero_poster'] ?? ($home['hero_fallback_image'] ?? 'assets/images/hero/hero-main.jpg')));
$heroFallback = trim((string) ($home['hero_fallback_image'] ?? $heroPoster));
if ($heroVideo === '') {
    $heroVideo = 'assets/videos/hero.mp4';
}
$heroVideoAbs = RAINISH_ROOT . '/' . ltrim(str_replace('\\', '/', $heroVideo), '/');
$heroHasVideo = is_file($heroVideoAbs);
$heroExt = strtolower(pathinfo($heroVideo, PATHINFO_EXTENSION));
$heroMime = match ($heroExt) {
    'webm' => 'video/webm',
    'ogg', 'ogv' => 'video/ogg',
    'mov' => 'video/quicktime',
    default => 'video/mp4',
};
?>

<section class="hero home-hero<?= $heroHasVideo ? ' has-video' : '' ?>">
  <div class="hero__media">
    <?php if ($heroHasVideo): ?>
    <video
      class="hero__video"
      autoplay
      muted
      loop
      playsinline
      preload="auto"
      poster="<?= e(asset($heroPoster)) ?>"
      aria-hidden="true"
    >
      <source src="<?= e(asset($heroVideo)) ?>" type="<?= e($heroMime) ?>">
    </video>
    <?php endif; ?>
    <img
      class="hero__img hero__img--fallback"
      src="<?= e(asset($heroFallback)) ?>"
      alt="Premium aluminium sliding doors and windows in Ghaziabad by RAINISH INDIA"
      width="1920"
      height="1080"
      fetchpriority="high"
    >
    <div class="hero__overlay"></div>
    <div class="home-hero__glow" aria-hidden="true"></div>
  </div>
  <div class="hero__content home-hero__content">
    <p class="home-hero__brand"><?= e($SITE['company_name']) ?></p>
    <h1 class="hero__title"><?= rich($home['hero_title'] ?? '') ?></h1>
    <p class="hero__sub"><?= e(strip_tags($home['hero_sub'] ?? '')) ?></p>
    <div class="hero__actions">
      <a href="<?= e(page_url('contact.php')) ?>" class="btn btn--light"><?= e($home['hero_btn_primary'] ?? 'Get a Free Quote') ?></a>
      <a href="<?= e($waHome) ?>" class="btn btn--whatsapp" target="_blank" rel="noopener noreferrer">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> <?= e($home['hero_btn_whatsapp'] ?? 'WhatsApp Us') ?>
      </a>
      <a href="#products" class="btn btn--outline-light"><?= e($home['hero_btn_explore'] ?? 'Explore Products') ?></a>
    </div>
    <ul class="home-hero__pills">
      <?php foreach (($home['hero_pills'] ?? []) as $pill): ?>
        <li><?= e($pill) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="home-trust">
  <div class="container home-trust__grid">
    <?php foreach (($home['trust_items'] ?? []) as $item): ?>
      <div class="home-trust__item">
        <i class="<?= e($item['icon'] ?? 'fa-solid fa-check') ?>" aria-hidden="true"></i>
        <div>
          <strong><?= e($item['title'] ?? '') ?></strong>
          <span><?= e($item['text'] ?? '') ?></span>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="section home-intro">
  <div class="container home-intro__grid">
    <div class="home-intro__copy" data-animate="fade-up">
      <p class="eyebrow"><?= e($home['intro_eyebrow'] ?? '') ?></p>
      <h2 class="section-title"><?= e($home['intro_title'] ?? '') ?></h2>
      <p class="lead"><?= e($home['intro_lead'] ?? '') ?></p>
      <p><?= e($home['intro_body'] ?? '') ?></p>
      <div class="home-intro__points">
        <?php foreach (($home['intro_points'] ?? []) as $point): ?>
          <span><i class="fa-solid fa-check" aria-hidden="true"></i> <?= e($point) ?></span>
        <?php endforeach; ?>
      </div>
      <div class="home-intro__actions">
        <a href="<?= e(page_url('about.php')) ?>" class="btn btn--primary"><?= e($home['intro_btn_primary'] ?? 'About Us') ?></a>
        <a href="<?= e(page_url('aluminium-windows.php')) ?>" class="btn btn--outline"><?= e($home['intro_btn_secondary'] ?? 'View Aluminium') ?></a>
      </div>
    </div>
    <div class="home-intro__media" data-animate="fade-up">
      <img src="<?= e(asset($home['intro_image'] ?? 'assets/images/about/about-workspace.jpg')) ?>" alt="Premium aluminium doors and windows craftsmanship at RAINISH INDIA" width="900" height="1125" loading="lazy">
      <div class="home-intro__badge">
        <strong><?= e($home['intro_badge_title'] ?? 'Precision Fit') ?></strong>
        <span><?= e($home['intro_badge_text'] ?? '') ?></span>
      </div>
    </div>
  </div>
</section>

<section class="section section--muted" id="products">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow"><?= e($home['products_eyebrow'] ?? 'Product Range') ?></p>
        <h2 class="section-title"><?= e($home['products_title'] ?? '') ?></h2>
        <p class="section-sub"><?= e($home['products_sub'] ?? '') ?></p>
      </div>
      <a href="<?= e(page_url('services.php')) ?>" class="btn btn--outline">All Products</a>
    </div>
    <div class="home-cats">
      <a href="<?= e(page_url('aluminium-windows.php')) ?>" class="home-cat home-cat--wide" data-animate="fade-up">
        <img src="<?= e(asset('assets/images/categories/aluminium-category.jpg')) ?>" alt="Aluminium sliding doors and windows" loading="lazy" width="1200" height="800">
        <div class="home-cat__body">
          <p class="home-cat__label">Aluminium</p>
          <h3>Sliding Doors &amp; Windows</h3>
          <p>Casement, lift &amp; slide, fold &amp; slide, glass railing, skylights and more.</p>
          <span class="home-cat__cta">Explore collection <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
        </div>
      </a>
      <a href="<?= e(page_url('upvc-windows.php')) ?>" class="home-cat" data-animate="fade-up">
        <img src="<?= e(asset('assets/images/categories/upvc-windows-category.jpg')) ?>" alt="uPVC sliding and casement windows" loading="lazy" width="800" height="1000">
        <div class="home-cat__body">
          <p class="home-cat__label">uPVC</p>
          <h3>Windows</h3>
          <span class="home-cat__cta">Explore <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
        </div>
      </a>
      <a href="<?= e(page_url('upvc-doors.php')) ?>" class="home-cat" data-animate="fade-up">
        <img src="<?= e(asset('assets/images/categories/upvc-doors-category.jpg')) ?>" alt="uPVC sliding and patio doors" loading="lazy" width="800" height="1000">
        <div class="home-cat__body">
          <p class="home-cat__label">uPVC</p>
          <h3>Doors</h3>
          <span class="home-cat__cta">Explore <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
        </div>
      </a>
      <a href="<?= e(service_url('aluminium-glass-railing')) ?>" class="home-cat home-cat--accent" data-animate="fade-up">
        <div class="home-cat__body">
          <p class="home-cat__label">Architectural</p>
          <h3>Glass Railing &amp; Skylights</h3>
          <p>Modern balcony finishes and daylight from above.</p>
          <span class="home-cat__cta">Explore <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
        </div>
      </a>
    </div>
  </div>
</section>

<section class="section" id="aluminium">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow"><?= e($home['aluminium_eyebrow'] ?? 'Featured Aluminium') ?></p>
        <h2 class="section-title"><?= e($home['aluminium_title'] ?? '') ?></h2>
        <p class="section-sub"><?= e($home['aluminium_sub'] ?? '') ?></p>
      </div>
      <a href="<?= e(page_url('aluminium-windows.php')) ?>" class="btn btn--outline">View All Aluminium</a>
    </div>
    <?php $products = $featuredHome; $card_style = 'simple'; require __DIR__ . '/includes/product-grid.php'; ?>
  </div>
</section>

<section class="section section--muted" id="upvc">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow"><?= e($home['upvc_eyebrow'] ?? 'uPVC Collection') ?></p>
        <h2 class="section-title"><?= e($home['upvc_title'] ?? '') ?></h2>
        <p class="section-sub"><?= e($home['upvc_sub'] ?? '') ?></p>
      </div>
      <div class="home-head-actions">
        <a href="<?= e(page_url('upvc-windows.php')) ?>" class="btn btn--outline btn--sm">uPVC Windows</a>
        <a href="<?= e(page_url('upvc-doors.php')) ?>" class="btn btn--outline btn--sm">uPVC Doors</a>
      </div>
    </div>
    <?php $products = $featuredUpvc; $card_style = 'simple'; require __DIR__ . '/includes/product-grid.php'; ?>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow"><?= e($home['why_eyebrow'] ?? 'Why Choose Us') ?></p>
        <h2 class="section-title"><?= e($home['why_title'] ?? '') ?></h2>
      </div>
    </div>
    <div class="home-why">
      <?php foreach (($home['why_items'] ?? []) as $w): ?>
        <article class="home-why__item" data-animate="fade-up">
          <div class="home-why__icon"><i class="<?= e($w['icon'] ?? 'fa-solid fa-check') ?>" aria-hidden="true"></i></div>
          <h3><?= e($w['title'] ?? '') ?></h3>
          <p><?= e($w['text'] ?? '') ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--muted">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow"><?= e($home['apps_eyebrow'] ?? 'Applications') ?></p>
        <h2 class="section-title"><?= e($home['apps_title'] ?? '') ?></h2>
        <p class="section-sub"><?= e($home['apps_sub'] ?? '') ?></p>
      </div>
    </div>
    <div class="home-apps">
      <?php foreach (($home['apps_items'] ?? []) as $a): ?>
        <div class="home-app" data-animate="fade-up">
          <img src="<?= e(asset($a['image'] ?? '')) ?>" alt="<?= e($a['label'] ?? '') ?> — aluminium and uPVC doors and windows" loading="lazy" width="600" height="450">
          <span><?= e($a['label'] ?? '') ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow"><?= e($home['process_eyebrow'] ?? 'Our Process') ?></p>
        <h2 class="section-title"><?= e($home['process_title'] ?? '') ?></h2>
      </div>
    </div>
    <div class="home-process">
      <?php foreach (($home['process_steps'] ?? []) as $s): ?>
        <article class="home-process__step" data-animate="fade-up">
          <span class="home-process__num"><?= e($s['num'] ?? '') ?></span>
          <h3><?= e($s['title'] ?? '') ?></h3>
          <p><?= e($s['text'] ?? '') ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--muted">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow"><?= e($home['gallery_eyebrow'] ?? 'Gallery') ?></p>
        <h2 class="section-title"><?= e($home['gallery_title'] ?? '') ?></h2>
      </div>
      <a href="<?= e(page_url('projects.php')) ?>" class="btn btn--outline">View Gallery</a>
    </div>
    <div class="home-projects">
      <?php
      $preview = array_slice(is_array($GALLERY) ? $GALLERY : [], 0, 4);
      if (!$preview) {
          $preview = [
              ['img' => 'project-sliding-doors-01.jpg', 'title' => 'Aluminium Sliding Doors', 'label' => 'Aluminium'],
              ['img' => 'project-fold-slide-01.jpg', 'title' => 'Aluminium Fold & Slide', 'label' => 'Aluminium'],
              ['img' => 'project-glass-railing-01.jpg', 'title' => 'Aluminium Glass Railing', 'label' => 'Railing'],
              ['img' => 'project-skylights-01.jpg', 'title' => 'Architectural Skylights', 'label' => 'Skylights'],
          ];
      }
      foreach ($preview as $p):
          $img = (string) ($p['img'] ?? '');
          $src = str_contains($img, '/') ? asset($img) : asset('assets/images/projects/' . $img);
      ?>
        <article class="home-project" data-lightbox="<?= e($src) ?>" data-animate="fade-up">
          <img src="<?= e($src) ?>" alt="<?= e($p['title'] ?? '') ?>" loading="lazy" width="800" height="600">
          <div class="home-project__meta">
            <h3><?= e($p['title'] ?? '') ?></h3>
            <span><?= e($p['label'] ?? '') ?></span>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="home-cta">
  <div class="container home-cta__inner">
    <div>
      <p class="eyebrow home-cta__eyebrow"><?= e($home['cta_eyebrow'] ?? '') ?></p>
      <h2 class="section-title"><?= e($home['cta_title'] ?? '') ?></h2>
      <p><?= e($home['cta_text'] ?? '') ?></p>
    </div>
    <div class="home-cta__actions">
      <a href="<?= e($waHome) ?>" class="btn btn--whatsapp btn--lg" target="_blank" rel="noopener noreferrer">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Us
      </a>
      <a href="<?= e(page_url('contact.php')) ?>" class="btn btn--light btn--lg">Enquire Now</a>
      <a href="<?= e($SITE['phone_links']['primary']) ?>" class="btn btn--outline-light btn--lg">
        <i class="fa-solid fa-phone" aria-hidden="true"></i> <?= e($SITE['phones']['primary']) ?>
      </a>
    </div>
  </div>
</section>

<div id="lightbox" class="lightbox" hidden>
  <button type="button" class="lightbox__close" id="lightboxClose" aria-label="Close">&times;</button>
  <img id="lightboxImg" src="" alt="">
</div>

<?php
require __DIR__ . '/includes/footer.php';
