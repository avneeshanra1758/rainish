<?php
/**
 * Locations directory — /locations/
 */
$page_key = 'locations';
$canonical_path = 'locations/';
$meta = [
    'title' => 'Areas We Serve | Aluminium & uPVC Windows Across Ghaziabad & NCR | RAINISH INDIA',
    'description' => 'Explore RAINISH INDIA window and door solutions across Ghaziabad, Noida, Greater Noida and East Delhi. Find your locality and request a consultation.',
    'keywords' => 'Aluminium Windows Ghaziabad, uPVC Windows Noida, Window Installation Delhi NCR, RAINISH INDIA locations',
    'og_title' => 'Areas We Serve | RAINISH INDIA',
    'og_description' => 'Aluminium & uPVC window and door solutions across Ghaziabad and Delhi NCR.',
    'og_image' => 'assets/images/applications/apartments.jpg',
    'robots' => 'index, follow',
];
$breadcrumbs = [
    ['label' => 'Home', 'path' => 'index.php'],
    ['label' => 'Locations', 'path' => ''],
];
require dirname(__DIR__) . '/includes/header.php';

$regions = [
    'ghaziabad' => 'Ghaziabad',
    'ghaziabad-nearby' => 'Nearby Ghaziabad',
    'noida' => 'Noida & Greater Noida',
    'delhi' => 'Delhi NCR',
];
?>

<section class="page-hero">
  <div class="page-hero__media">
    <img class="page-hero__img" src="<?= e(asset('assets/images/applications/apartments.jpg')) ?>" alt="Areas served by RAINISH INDIA across Ghaziabad and Delhi NCR" width="1600" height="900" fetchpriority="high">
    <div class="page-hero__overlay"></div>
  </div>
  <div class="page-hero__content">
    <?php require dirname(__DIR__) . '/includes/breadcrumbs.php'; ?>
    <p class="eyebrow">Service areas</p>
    <h1 class="page-hero__title">Areas We Serve</h1>
    <p class="page-hero__lead">Explore Aluminium &amp; uPVC Window and Door Solutions Across Ghaziabad and Delhi NCR</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="loc-directory-tools" data-location-directory>
      <div class="loc-search-wrap">
        <label class="sr-only" for="locSearch">Search location</label>
        <input type="search" id="locSearch" class="loc-search" placeholder="Search location (e.g. Indirapuram, Sector 62)" autocomplete="off">
      </div>
      <div class="filter-bar" role="toolbar" aria-label="Filter by region">
        <button type="button" class="filter-btn is-active" data-region="all">All</button>
        <?php foreach ($regions as $key => $label): ?>
          <button type="button" class="filter-btn" data-region="<?= e($key) ?>"><?= e($label) ?></button>
        <?php endforeach; ?>
      </div>
    </div>

    <p class="loc-count"><span id="locCount"><?= count($LOCATIONS) ?></span> locations</p>

    <div class="location-card-grid" id="locationGrid">
      <?php foreach ($LOCATIONS as $loc): ?>
        <article class="location-card"
                 data-animate="fade-up"
                 data-location-card
                 data-region="<?= e($loc['region']) ?>"
                 data-name="<?= e(strtolower($loc['name'] . ' ' . $loc['city'] . ' ' . $loc['slug'])) ?>">
          <p class="location-card__city"><?= e($loc['city']) ?></p>
          <h2 class="location-card__title"><?= e($loc['name']) ?></h2>
          <p class="location-card__kw"><?= e($loc['primary_keyword']) ?></p>
          <p><?= e($loc['card_description']) ?></p>
          <p class="location-card__services">Aluminium windows &amp; doors · uPVC windows &amp; doors · Custom fabrication</p>
          <a class="btn btn--primary btn--sm" href="<?= e(location_url($loc['slug'])) ?>">Explore <?= e($loc['name']) ?></a>
        </article>
      <?php endforeach; ?>
    </div>
    <p id="locEmpty" class="loc-empty" hidden>No locations match your search. Try another name or clear filters.</p>
  </div>
</section>

<?php
require dirname(__DIR__) . '/includes/footer.php';
?>
<script>
(function () {
  var root = document.querySelector('[data-location-directory]');
  if (!root) return;
  var search = document.getElementById('locSearch');
  var cards = Array.prototype.slice.call(document.querySelectorAll('[data-location-card]'));
  var countEl = document.getElementById('locCount');
  var emptyEl = document.getElementById('locEmpty');
  var region = 'all';

  function apply() {
    var q = (search.value || '').toLowerCase().trim();
    var visible = 0;
    cards.forEach(function (card) {
      var matchRegion = region === 'all' || card.getAttribute('data-region') === region;
      var matchQuery = !q || (card.getAttribute('data-name') || '').indexOf(q) !== -1;
      var show = matchRegion && matchQuery;
      card.classList.toggle('is-hidden', !show);
      if (show) visible++;
    });
    if (countEl) countEl.textContent = String(visible);
    if (emptyEl) emptyEl.hidden = visible > 0;
  }

  root.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-region]');
    if (!btn) return;
    root.querySelectorAll('.filter-btn').forEach(function (b) { b.classList.remove('is-active'); });
    btn.classList.add('is-active');
    region = btn.getAttribute('data-region') || 'all';
    apply();
  });
  search.addEventListener('input', apply);
})();
</script>
