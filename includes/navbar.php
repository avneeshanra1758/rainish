<?php
/** Primary navigation */
$current = $page_key ?? '';
?>
<header class="site-header" id="siteHeader">
  <div class="container site-header__inner">
    <a class="site-logo" href="<?= e(page_url('index.php')) ?>" aria-label="<?= e($SITE['company_name']) ?> Home">
      <img src="<?= e(asset($SITE['logo'])) ?>" alt="<?= e($SITE['company_name']) ?>" width="180" height="189" class="site-logo__img">
    </a>

    <nav class="nav-desktop" aria-label="Primary">
      <ul class="nav-desktop__list">
        <?php foreach ($SITE['nav'] as $item): ?>
          <?php
            $isActive = ($current === ($item['key'] ?? '')) ||
              ($current === 'upvc-doors' && ($item['key'] ?? '') === 'upvc') ||
              ($current === 'upvc-windows' && ($item['key'] ?? '') === 'upvc');
          ?>
          <li class="nav-desktop__item <?= !empty($item['children']) ? 'has-dropdown' : '' ?> <?= $isActive ? 'is-active' : '' ?>">
            <a href="<?= e(page_url($item['url'])) ?>"><?= e($item['label']) ?></a>
            <?php if (!empty($item['children'])): ?>
              <?php
                $hasImages = false;
                foreach ($item['children'] as $childCheck) {
                  if (!empty($childCheck['image'])) { $hasImages = true; break; }
                }
              ?>
              <ul class="nav-dropdown <?= $hasImages ? 'nav-dropdown--mega' : '' ?>">
                <?php foreach ($item['children'] as $child): ?>
                  <li>
                    <a href="<?= e(page_url($child['url'])) ?>" class="<?= !empty($child['image']) ? 'nav-dropdown__link--img' : '' ?>">
                      <?php if (!empty($child['image'])): ?>
                        <img src="<?= e(asset($child['image'])) ?>" alt="" width="56" height="42" loading="lazy">
                      <?php endif; ?>
                      <span><?= e($child['label']) ?></span>
                    </a>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>

    <div class="site-header__actions">
      <a href="<?= e($SITE['phone_links']['primary']) ?>" class="header-call" aria-label="Call <?= e($SITE['phones']['primary']) ?>">
        <i class="fa-solid fa-phone" aria-hidden="true"></i>
        <span><?= e($SITE['phones']['primary']) ?></span>
      </a>
      <a href="<?= e(page_url('contact.php')) ?>" class="btn btn--accent btn--sm header-cta"><?= e($SITE['cta']['quote']) ?></a>
      <button class="nav-toggle" id="navToggle" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="mobileNav">
        <i class="fa-solid fa-bars nav-toggle__open" aria-hidden="true"></i>
        <i class="fa-solid fa-xmark nav-toggle__close" aria-hidden="true"></i>
      </button>
    </div>
  </div>
</header>

<div class="nav-mobile" id="mobileNav" hidden>
  <div class="nav-mobile__panel" role="dialog" aria-modal="true" aria-label="Mobile menu">
    <div class="nav-mobile__brand">
      <img src="<?= e(asset($SITE['logo'])) ?>" alt="" width="72" height="76" class="nav-mobile__logo">
      <div>
        <strong><?= e($SITE['company_name']) ?></strong>
        <span>Aluminium &amp; uPVC Doors &amp; Windows</span>
      </div>
      <button type="button" class="nav-mobile__close" id="navClose" aria-label="Close menu">
        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
      </button>
    </div>

    <nav class="nav-mobile__nav" aria-label="Mobile">
      <ul class="nav-mobile__list">
        <?php foreach ($SITE['nav'] as $item): ?>
          <?php $hasChildren = !empty($item['children']); ?>
          <li class="nav-mobile__item <?= $hasChildren ? 'has-children' : '' ?>">
            <a class="nav-mobile__link" href="<?= e(page_url($item['url'])) ?>">
              <span><?= e($item['label']) ?></span>
              <?php if (!$hasChildren): ?>
                <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
              <?php endif; ?>
            </a>
            <?php if ($hasChildren): ?>
              <ul class="nav-mobile__children">
                <?php foreach ($item['children'] as $child): ?>
                  <li>
                    <a href="<?= e(page_url($child['url'])) ?>" class="<?= !empty($child['image']) ? 'nav-mobile__child--img' : '' ?>">
                      <?php if (!empty($child['image'])): ?>
                        <img src="<?= e(asset($child['image'])) ?>" alt="" width="48" height="36" loading="lazy">
                      <?php endif; ?>
                      <span><?= e($child['label']) ?></span>
                    </a>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>

    <div class="nav-mobile__footer">
      <a href="<?= e($SITE['phone_links']['primary']) ?>" class="btn btn--primary btn--block">
        <i class="fa-solid fa-phone" aria-hidden="true"></i> <?= e($SITE['phones']['primary']) ?>
      </a>
      <a href="<?= e(whatsapp_link('Hello ' . $SITE['company_name'] . ', I would like a free consultation.')) ?>"
         class="btn btn--whatsapp btn--block" target="_blank" rel="noopener noreferrer">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Us
      </a>
      <a href="<?= e(page_url('contact.php')) ?>" class="btn btn--outline btn--block">Get a Free Quote</a>
      <p class="nav-mobile__address"><?= e($SITE['address']['line1']) ?>, <?= e($SITE['address']['city']) ?></p>
    </div>
  </div>
</div>
