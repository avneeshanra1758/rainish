<?php
$page_key = 'about';
$canonical_path = 'about.php';
$breadcrumbs = [
    ['label' => 'Home', 'path' => 'index.php'],
    ['label' => 'About', 'path' => ''],
];
require __DIR__ . '/includes/header.php';

$about = page_content('about', [
    'hero_eyebrow'  => 'About Us',
    'hero_title'    => 'Premium Aluminium & uPVC Doors and Windows',
    'hero_lead'     => 'RAINISH INDIA provides aluminium sliding doors & windows, aluminium glass railing, architectural skylights and modern uPVC systems for residential and commercial spaces.',
    'section_title' => 'Aluminium-Focused Architectural Products',
    'section_lead'  => 'Based in Wave City, Ghaziabad, we help homeowners, architects, interior designers and builders specify premium aluminium and uPVC doors and windows that suit modern Indian architecture.',
    'section_body'  => '<p>Our product range centres on aluminium sliding doors and windows, lift &amp; slide and fold &amp; slide systems, aluminium glass railing, skylights and a complete uPVC window and door collection — with custom sizes, quality materials and professional installation.</p><p>We keep recommendations practical. Each opening is reviewed for use, design intent and everyday operation so aluminium or uPVC is chosen for the right reason — durability, smooth performance, natural light and a modern architectural finish.</p>',
    'values' => [
        ['title' => 'Premium Aluminium Solutions', 'text' => 'Sliding doors & windows, casements, lift & slide, fold & slide, French doors and more.'],
        ['title' => 'Aluminium Glass Railing', 'text' => 'Clean architectural finishes for balconies, staircases and terraces.'],
        ['title' => 'Architectural Skylights', 'text' => 'Daylight solutions for residential and commercial interiors.'],
        ['title' => 'Modern uPVC Systems', 'text' => 'Sliding, casement, tilt & turn windows and a full door range for everyday comfort.'],
        ['title' => 'Customised Designs', 'text' => 'Made-to-measure sizes, finishes and configurations for real openings.'],
        ['title' => 'Professional Installation', 'text' => 'Careful fitting with attention to alignment, sealing and smooth operation.'],
    ],
    'closing_title' => 'Clear Consultation & Enquiry',
    'closing_body'  => '<p>Whether you need aluminium sliding doors for a villa terrace, uPVC windows for an apartment, glass railing for a balcony or skylights for a bright interior, we keep communication clear: what is recommended, why it suits the opening, and how measurement, fabrication and installation will proceed.</p><p>Visit us at Plot No. 160, Sadikpur, Near SKA DIVINE, Wave City, Ghaziabad — or call and WhatsApp to begin a consultation.</p>',
]);
?>

<section class="page-hero">
  <div class="page-hero__media">
    <img class="page-hero__img" src="<?= e(asset($about['hero_image'] ?? 'assets/images/about/about-hero.jpg')) ?>" alt="RAINISH INDIA — premium aluminium and uPVC doors and windows" width="1600" height="900" fetchpriority="high">
    <div class="page-hero__overlay"></div>
  </div>
  <div class="page-hero__content">
    <?php require __DIR__ . '/includes/breadcrumbs.php'; ?>
    <p class="eyebrow"><?= e($about['hero_eyebrow']) ?></p>
    <h1 class="page-hero__title"><?= e($about['hero_title']) ?></h1>
    <p class="page-hero__lead"><?= e($about['hero_lead']) ?></p>
  </div>
</section>

<section class="section">
  <div class="container intro-grid">
    <div data-animate="fade-up">
      <p class="eyebrow"><?= e($SITE['company_name']) ?></p>
      <h2 class="section-title"><?= e($about['section_title']) ?></h2>
      <p class="lead"><?= e($about['section_lead']) ?></p>
      <div class="rich-content"><?= rich($about['section_body']) ?></div>
    </div>
    <div class="media-frame reveal-img">
      <img src="<?= e(asset($about['section_image'] ?? 'assets/images/about/about-workspace.jpg')) ?>" alt="Aluminium doors and windows detailing at RAINISH INDIA" loading="lazy" width="900" height="1125">
    </div>
  </div>
</section>

<section class="section section--muted">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow"><?= e($about['values_eyebrow'] ?? 'What We Offer') ?></p>
        <h2 class="section-title"><?= e($about['values_title'] ?? 'From Enquiry to Installation') ?></h2>
      </div>
    </div>
    <div class="values-grid">
      <?php foreach (($about['values'] ?? []) as $v): ?>
        <article class="value-card" data-animate="fade-up">
          <h3><?= e($v['title'] ?? '') ?></h3>
          <p><?= e($v['text'] ?? '') ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container narrow" data-animate="fade-up">
    <h2 class="section-title"><?= e($about['closing_title']) ?></h2>
    <div class="rich-content"><?= rich($about['closing_body']) ?></div>
    <div class="hero__actions" style="margin-top:1.5rem">
      <a href="<?= e(page_url('contact.php')) ?>" class="btn btn--primary">Enquire Now</a>
      <a href="<?= e(whatsapp_enquiry('Aluminium Sliding Doors and Windows')) ?>" class="btn btn--whatsapp" target="_blank" rel="noopener noreferrer">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Us
      </a>
    </div>
  </div>
</section>

<?php
require __DIR__ . '/includes/footer.php';
