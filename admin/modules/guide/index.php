<?php
require dirname(__DIR__, 2) . '/bootstrap.php';
Auth::requireLogin();

$page_title = 'How to Edit';
$active_module = 'guide';
$extra_css = ['guide.css'];

require dirname(__DIR__, 2) . '/includes/layout-header.php';

$categories = [
    'contact' => [
        'label' => 'Contact & Business',
        'sub'   => 'Phone, WhatsApp, address — website pe turant reflect',
        'tone'  => 'cyan',
    ],
    'content' => [
        'label' => 'Website Content',
        'sub'   => 'Products, pages, homepage showcase',
        'tone'  => 'blue',
    ],
    'media' => [
        'label' => 'Media & SEO',
        'sub'   => 'Videos, gallery images, search titles',
        'tone'  => 'purple',
    ],
    'account' => [
        'label' => 'Account',
        'sub'   => 'Login security',
        'tone'  => 'slate',
    ],
];

$guides = [
    [
        'cat' => 'contact',
        'title' => 'Phone numbers',
        'desc' => 'Header, footer aur Call buttons ka number badlein.',
        'icon' => 'fa-phone',
        'link' => admin_url('modules/settings/index.php?tab=phones'),
        'cta' => 'Change phones',
        'popular' => true,
        'steps' => [
            'Phone & Contact kholo',
            'Primary / Secondary number likho',
            'Save all contact settings',
        ],
    ],
    [
        'cat' => 'contact',
        'title' => 'WhatsApp number',
        'desc' => 'Floating button + saari WhatsApp enquiry links.',
        'icon' => 'fa-whatsapp',
        'brand' => true,
        'link' => admin_url('modules/settings/index.php?tab=phones'),
        'cta' => 'Change WhatsApp',
        'popular' => true,
        'steps' => [
            'Phone & WhatsApp tab',
            'Naya 10-digit number dalein',
            'Save — Test WhatsApp link se check karo',
        ],
    ],
    [
        'cat' => 'contact',
        'title' => 'Office address',
        'desc' => 'Showroom / office location aur Google Map.',
        'icon' => 'fa-location-dot',
        'link' => admin_url('modules/settings/index.php?tab=address'),
        'cta' => 'Edit address',
        'steps' => [
            'Address / Location tab',
            'Lines, city, pincode update',
            'Save (maps auto ban sakte hain)',
        ],
    ],
    [
        'cat' => 'content',
        'title' => 'Homepage 6 products',
        'desc' => 'Home pe kaunse 6 products dikhen — order bhi yahin.',
        'icon' => 'fa-star',
        'link' => admin_url('modules/services/featured.php'),
        'cta' => 'Pick products',
        'popular' => true,
        'steps' => [
            'Home Products module',
            '6 slots me products choose',
            'Save homepage products',
        ],
    ],
    [
        'cat' => 'content',
        'title' => 'Add / edit products',
        'desc' => 'Naya product, image, description, FAQ.',
        'icon' => 'fa-box-open',
        'link' => admin_url('modules/services/index.php'),
        'cta' => 'Manage products',
        'steps' => [
            'Products → Add / Edit',
            'Name (slug auto), image upload',
            'CKEditor se description → Save',
        ],
    ],
    [
        'cat' => 'content',
        'title' => 'Home & About text',
        'desc' => 'Hero text, intro, why-us, CTA sections.',
        'icon' => 'fa-file-lines',
        'link' => admin_url('modules/pages/index.php'),
        'cta' => 'Edit pages',
        'steps' => [
            'Pages → Home ya About',
            'Tabs me section edit',
            'Save page',
        ],
    ],
    [
        'cat' => 'media',
        'title' => 'Hero video',
        'desc' => 'Homepage background video change / upload.',
        'icon' => 'fa-video',
        'link' => admin_url('modules/media/index.php'),
        'cta' => 'Upload video',
        'popular' => true,
        'steps' => [
            'Images & Videos',
            'Video upload + Set as homepage hero',
            'Website refresh (Ctrl+F5)',
        ],
    ],
    [
        'cat' => 'media',
        'title' => 'Gallery',
        'desc' => 'Project / product gallery photos.',
        'icon' => 'fa-images',
        'link' => admin_url('modules/gallery/index.php'),
        'cta' => 'Open gallery',
        'steps' => [
            'Gallery module',
            'Image upload + title',
            'Save gallery',
        ],
    ],
    [
        'cat' => 'media',
        'title' => 'SEO titles',
        'desc' => 'Google title, description, keywords.',
        'icon' => 'fa-magnifying-glass',
        'link' => admin_url('modules/seo/index.php'),
        'cta' => 'Edit SEO',
        'steps' => [
            'SEO module kholo',
            'Page title / description edit',
            'Save SEO',
        ],
    ],
    [
        'cat' => 'account',
        'title' => 'Admin password',
        'desc' => 'Login password secure rakhein.',
        'icon' => 'fa-user-shield',
        'link' => admin_url('modules/account/index.php'),
        'cta' => 'Change password',
        'steps' => [
            'Account module',
            'Current + new password',
            'Update password',
        ],
    ],
];

$popular = array_values(array_filter($guides, fn($g) => !empty($g['popular'])));
?>

<div class="guide-page">
<section class="guide-hero">
  <div class="guide-hero__mesh" aria-hidden="true"></div>
  <div class="guide-hero__inner">
    <p class="guide-hero__eyebrow"><i class="fa-solid fa-book-open" aria-hidden="true"></i> RAINISH Admin Guide</p>
    <h2 class="guide-hero__title">Website edit karna ab simple hai</h2>
    <p class="guide-hero__sub">Phone, WhatsApp, products, video, pages — sab yahan se. Code files touch karne ki zarurat nahi.</p>
    <div class="guide-hero__search">
      <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
      <input type="search" id="guideSearch" placeholder="Search — phone, whatsapp, video, product…" autocomplete="off">
    </div>
    <div class="guide-hero__chips">
      <button type="button" class="guide-chip is-active" data-guide-filter="all">All</button>
      <?php foreach ($categories as $key => $cat): ?>
        <button type="button" class="guide-chip" data-guide-filter="<?= e($key) ?>"><?= e($cat['label']) ?></button>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="guide-popular" data-guide-section="popular">
  <div class="guide-section-head">
    <div>
      <p class="guide-kicker">Most used</p>
      <h3>Pehle yeh check karo</h3>
    </div>
  </div>
  <div class="guide-popular__grid">
    <?php foreach ($popular as $g): ?>
      <a class="guide-featured" href="<?= e($g['link']) ?>" data-guide-card data-cat="<?= e($g['cat']) ?>" data-search="<?= e(strtolower($g['title'] . ' ' . $g['desc'])) ?>">
        <span class="guide-featured__icon">
          <i class="<?= !empty($g['brand']) ? 'fa-brands' : 'fa-solid' ?> <?= e($g['icon']) ?>"></i>
        </span>
        <span class="guide-featured__body">
          <strong><?= e($g['title']) ?></strong>
          <small><?= e($g['desc']) ?></small>
        </span>
        <i class="fa-solid fa-arrow-right guide-featured__arrow" aria-hidden="true"></i>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<?php foreach ($categories as $catKey => $cat):
  $items = array_values(array_filter($guides, fn($g) => $g['cat'] === $catKey));
  if (!$items) continue;
?>
<section class="guide-block" data-guide-section="<?= e($catKey) ?>">
  <div class="guide-section-head">
    <div>
      <p class="guide-kicker guide-kicker--<?= e($cat['tone']) ?>"><?= e($cat['label']) ?></p>
      <h3><?= e($cat['sub']) ?></h3>
    </div>
  </div>
  <div class="guide-grid">
    <?php foreach ($items as $i => $g): ?>
      <article class="guide-card guide-card--<?= e($cat['tone']) ?>" data-guide-card data-cat="<?= e($g['cat']) ?>" data-search="<?= e(strtolower($g['title'] . ' ' . $g['desc'] . ' ' . implode(' ', $g['steps']))) ?>">
        <header class="guide-card__head">
          <div class="guide-card__icon">
            <i class="<?= !empty($g['brand']) ? 'fa-brands' : 'fa-solid' ?> <?= e($g['icon']) ?>"></i>
          </div>
          <div>
            <h3><?= e($g['title']) ?></h3>
            <p><?= e($g['desc']) ?></p>
          </div>
        </header>
        <ol class="guide-steps">
          <?php foreach ($g['steps'] as $n => $step): ?>
            <li>
              <span class="guide-steps__num"><?= $n + 1 ?></span>
              <span><?= e($step) ?></span>
            </li>
          <?php endforeach; ?>
        </ol>
        <a class="guide-card__cta" href="<?= e($g['link']) ?>">
          <?= e($g['cta']) ?>
          <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
        </a>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<?php endforeach; ?>

<p class="guide-empty" id="guideEmpty" hidden>Koi guide match nahi hua — dusra keyword try karo.</p>
</div>

<script>
(function () {
  const search = document.getElementById('guideSearch');
  const chips = document.querySelectorAll('[data-guide-filter]');
  const cards = document.querySelectorAll('[data-guide-card]');
  const sections = document.querySelectorAll('[data-guide-section]');
  const empty = document.getElementById('guideEmpty');
  let filter = 'all';

  function apply() {
    const q = (search?.value || '').toLowerCase().trim();
    let visible = 0;
    cards.forEach((card) => {
      const cat = card.getAttribute('data-cat') || '';
      const hay = card.getAttribute('data-search') || '';
      const catOk = filter === 'all' || cat === filter;
      const qOk = !q || hay.includes(q);
      const show = catOk && qOk;
      card.hidden = !show;
      if (show) visible++;
    });
    sections.forEach((sec) => {
      const any = sec.querySelectorAll('[data-guide-card]:not([hidden])').length > 0;
      sec.hidden = !any;
    });
    if (empty) empty.hidden = visible > 0;
  }

  chips.forEach((chip) => {
    chip.addEventListener('click', () => {
      filter = chip.getAttribute('data-guide-filter') || 'all';
      chips.forEach((c) => c.classList.toggle('is-active', c === chip));
      apply();
    });
  });
  search?.addEventListener('input', apply);
})();
</script>

<?php require dirname(__DIR__, 2) . '/includes/layout-footer.php'; ?>
