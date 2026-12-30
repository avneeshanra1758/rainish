<?php
$page_key = 'projects';
$canonical_path = 'projects.php';
$breadcrumbs = [
    ['label' => 'Home', 'path' => 'index.php'],
    ['label' => 'Gallery', 'path' => ''],
];
require __DIR__ . '/includes/header.php';

$projectsPage = page_content('projects', [
    'hero_eyebrow' => 'Gallery',
    'hero_title'   => 'Aluminium Doors, Windows, Glass Railing & Skylights',
    'hero_lead'    => 'Product-focused inspiration for modern homes, apartments, offices and commercial buildings.',
]);

$gallery = $GALLERY;
if (!is_array($gallery) || !$gallery) {
    $gallery = [
        ['img' => 'project-sliding-doors-01.jpg', 'title' => 'Aluminium Sliding Doors', 'cat' => 'aluminium', 'label' => 'Aluminium'],
        ['img' => 'project-lift-slide-01.jpg', 'title' => 'Aluminium Lift & Slide Doors', 'cat' => 'aluminium', 'label' => 'Aluminium'],
        ['img' => 'project-fold-slide-01.jpg', 'title' => 'Aluminium Fold & Slide Doors', 'cat' => 'aluminium', 'label' => 'Aluminium'],
        ['img' => 'project-villa-01.jpg', 'title' => 'Aluminium Windows — Villa', 'cat' => 'residential', 'label' => 'Residential'],
        ['img' => 'project-upvc-windows-01.jpg', 'title' => 'uPVC Sliding Windows', 'cat' => 'upvc', 'label' => 'uPVC'],
        ['img' => 'project-apartment-01.jpg', 'title' => 'Modern Apartment Windows', 'cat' => 'residential', 'label' => 'Residential'],
        ['img' => 'project-glass-railing-01.jpg', 'title' => 'Aluminium Glass Railing', 'cat' => 'railing', 'label' => 'Glass Railing'],
        ['img' => 'project-skylights-01.jpg', 'title' => 'Architectural Skylights', 'cat' => 'skylights', 'label' => 'Skylights'],
        ['img' => 'project-commercial-01.jpg', 'title' => 'Commercial Building Glazing', 'cat' => 'commercial', 'label' => 'Commercial'],
        ['img' => 'project-office-01.jpg', 'title' => 'Office Aluminium Openings', 'cat' => 'commercial', 'label' => 'Commercial'],
        ['img' => 'project-hotel-01.jpg', 'title' => 'Hospitality Glass Openings', 'cat' => 'commercial', 'label' => 'Commercial'],
        ['img' => 'project-architectural-01.jpg', 'title' => 'Modern Architectural Project', 'cat' => 'aluminium', 'label' => 'Aluminium'],
    ];
}

$gallerySrc = static function (string $img): string {
    if (str_contains($img, '/')) {
        return asset($img);
    }
    return asset('assets/images/projects/' . $img);
};
?>

<section class="page-hero">
  <div class="page-hero__media">
    <img class="page-hero__img" src="<?= e(asset('assets/images/projects/project-sliding-doors-01.jpg')) ?>" alt="RAINISH INDIA gallery — aluminium sliding doors and windows" width="1600" height="900" fetchpriority="high">
    <div class="page-hero__overlay"></div>
  </div>
  <div class="page-hero__content">
    <?php require __DIR__ . '/includes/breadcrumbs.php'; ?>
    <p class="eyebrow"><?= e($projectsPage['hero_eyebrow']) ?></p>
    <h1 class="page-hero__title"><?= e($projectsPage['hero_title']) ?></h1>
    <p class="page-hero__lead"><?= e($projectsPage['hero_lead']) ?></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="filter-bar" data-project-filters role="toolbar" aria-label="Filter gallery">
      <button type="button" class="filter-btn is-active" data-filter="all">All</button>
      <button type="button" class="filter-btn" data-filter="aluminium">Aluminium</button>
      <button type="button" class="filter-btn" data-filter="upvc">uPVC</button>
      <button type="button" class="filter-btn" data-filter="railing">Glass Railing</button>
      <button type="button" class="filter-btn" data-filter="skylights">Skylights</button>
      <button type="button" class="filter-btn" data-filter="residential">Residential</button>
      <button type="button" class="filter-btn" data-filter="commercial">Commercial</button>
    </div>

    <div class="project-grid">
      <?php foreach ($gallery as $item):
        $src = $gallerySrc((string) ($item['img'] ?? ''));
      ?>
        <article class="project-card" data-project-card data-category="<?= e($item['cat'] ?? '') ?>" data-lightbox="<?= e($src) ?>">
          <img src="<?= e($src) ?>" alt="<?= e($item['title'] ?? '') ?>" loading="lazy" width="800" height="600">
          <div class="project-card__meta">
            <h3><?= e($item['title'] ?? '') ?></h3>
            <span><?= e($item['label'] ?? '') ?></span>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<div id="lightbox" class="lightbox" hidden>
  <button type="button" class="lightbox__close" id="lightboxClose" aria-label="Close">&times;</button>
  <img id="lightboxImg" src="" alt="">
</div>

<?php
require __DIR__ . '/includes/footer.php';
