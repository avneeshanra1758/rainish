<?php
/** Premium site footer + scripts */
$footerRegions = [
    'ghaziabad' => 'Ghaziabad',
    'ghaziabad-nearby' => 'Nearby Ghaziabad',
    'noida' => 'Noida & Greater Noida',
    'delhi' => 'Delhi NCR',
];
$footerLocations = $LOCATIONS ?? [];
?>
  </main>

  <footer class="site-footer">
    <div class="footer-cta">
      <div class="container footer-cta__inner">
        <div>
          <p class="footer-cta__eyebrow">RAINISH INDIA</p>
          <h2 class="footer-cta__title">Planning aluminium or uPVC doors &amp; windows?</h2>
          <p class="footer-cta__text">Enquire about aluminium sliding doors &amp; windows, glass railing, skylights and premium uPVC systems across Ghaziabad &amp; NCR.</p>
        </div>
        <div class="footer-cta__actions">
          <a href="<?= e($SITE['phone_links']['primary']) ?>" class="btn btn--light">
            <i class="fa-solid fa-phone" aria-hidden="true"></i> <?= e($SITE['phones']['primary']) ?>
          </a>
          <a href="<?= e(whatsapp_link('Hello ' . $SITE['company_name'] . ', I would like to enquire about aluminium and uPVC windows and doors.')) ?>"
             class="btn btn--whatsapp" target="_blank" rel="noopener noreferrer">
            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Us
          </a>
          <a href="<?= e(page_url('contact.php')) ?>" class="btn btn--outline-light">Get a Quote</a>
        </div>
      </div>
    </div>

    <div class="container site-footer__main">
      <div class="site-footer__grid">
        <div class="site-footer__brand">
          <a href="<?= e(page_url('index.php')) ?>" class="site-logo site-logo--footer">
            <img src="<?= e(asset($SITE['logo_light'])) ?>" alt="<?= e($SITE['company_name']) ?>" width="200" height="210">
          </a>
          <p><?= e($SITE['short_desc']) ?></p>
          <div class="footer-contact-mini">
            <a href="<?= e($SITE['address']['maps_link']) ?>" target="_blank" rel="noopener noreferrer">
              <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
              <span><?= e($SITE['address']['line1']) ?>, <?= e($SITE['address']['line2']) ?>, <?= e($SITE['address']['city']) ?></span>
            </a>
            <a href="<?= e($SITE['phone_links']['primary']) ?>">
              <i class="fa-solid fa-phone" aria-hidden="true"></i>
              <span><?= e($SITE['phones']['primary']) ?></span>
            </a>
            <a href="<?= e($SITE['phone_links']['secondary']) ?>">
              <i class="fa-solid fa-phone" aria-hidden="true"></i>
              <span><?= e($SITE['phones']['secondary']) ?></span>
            </a>
            <a href="<?= e(whatsapp_link('Hello ' . $SITE['company_name'] . ', I would like to enquire about aluminium and uPVC windows and doors.')) ?>" target="_blank" rel="noopener noreferrer">
              <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
              <span>WhatsApp <?= e($SITE['whatsapp']['display']) ?></span>
            </a>
            <a href="mailto:<?= e($SITE['email']) ?>">
              <i class="fa-solid fa-envelope" aria-hidden="true"></i>
              <span><?= e($SITE['email']) ?></span>
            </a>
          </div>
        </div>

        <div class="site-footer__col">
          <h3>Quick Links</h3>
          <ul>
            <li><a href="<?= e(page_url('index.php')) ?>">Home</a></li>
            <li><a href="<?= e(page_url('about.php')) ?>">About</a></li>
            <li><a href="<?= e(page_url('services.php')) ?>">Products</a></li>
            <li><a href="<?= e(location_url()) ?>">Locations</a></li>
            <li><a href="<?= e(page_url('projects.php')) ?>">Gallery</a></li>
            <li><a href="<?= e(page_url('contact.php')) ?>">Contact</a></li>
          </ul>
        </div>

        <div class="site-footer__col">
          <h3>Products</h3>
          <ul>
            <li><a href="<?= e(page_url('aluminium-windows.php')) ?>">Aluminium Sliding Doors &amp; Windows</a></li>
            <li><a href="<?= e(service_url('aluminium-glass-railing')) ?>">Aluminium Glass Railing</a></li>
            <li><a href="<?= e(service_url('skylights')) ?>">Skylights</a></li>
            <li><a href="<?= e(page_url('upvc-windows.php')) ?>">uPVC Windows Series</a></li>
            <li><a href="<?= e(page_url('upvc-doors.php')) ?>">uPVC Doors</a></li>
            <li><a href="<?= e(page_url('contact.php')) ?>">Get a Free Quote</a></li>
          </ul>
        </div>

        <div class="site-footer__col site-footer__hours">
          <h3>Visit / Hours</h3>
          <p><?= e($SITE['business_hours']['weekdays']) ?></p>
          <p><?= e($SITE['business_hours']['sunday']) ?></p>
          <a href="<?= e(location_url()) ?>" class="footer-locations-link">
            Browse all <?= count($footerLocations) ?> service areas
            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
          </a>
        </div>
      </div>

      <?php if ($footerLocations): ?>
      <div class="footer-locations">
        <div class="footer-locations__head">
          <div>
            <h3>Areas We Serve</h3>
            <p>Aluminium &amp; uPVC doors and windows across Ghaziabad, Noida, Greater Noida and East Delhi.</p>
          </div>
          <a href="<?= e(location_url()) ?>" class="btn btn--outline-light btn--sm">View Location Directory</a>
        </div>

        <div class="footer-locations__regions">
          <?php foreach ($footerRegions as $regionKey => $regionLabel):
            $regionLocs = array_filter($footerLocations, fn($l) => ($l['region'] ?? '') === $regionKey);
            if (!$regionLocs) continue;
          ?>
            <div class="footer-region">
              <h4><?= e($regionLabel) ?> <span>(<?= count($regionLocs) ?>)</span></h4>
              <div class="footer-loc-cloud">
                <?php foreach ($regionLocs as $loc): ?>
                  <a href="<?= e(location_url($loc['slug'])) ?>" title="<?= e($loc['primary_keyword']) ?>">
                    <?= e($loc['name']) ?>
                  </a>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>
    </div>

    <div class="site-footer__bottom">
      <div class="container site-footer__bottom-inner">
        <p>&copy; <?= date('Y') ?> <?= e($SITE['company_name']) ?>. All rights reserved.</p>
        <p class="site-footer__tag">Premium Aluminium &amp; uPVC Doors &amp; Windows — Wave City, Ghaziabad</p>
      </div>
    </div>
  </footer>

  <?php require __DIR__ . '/whatsapp.php'; ?>

  <div class="mobile-cta-bar" aria-label="Quick actions">
    <a href="<?= e($SITE['phone_links']['primary']) ?>"><i class="fa-solid fa-phone" aria-hidden="true"></i> Call</a>
    <a href="<?= e(whatsapp_link('Hello ' . $SITE['company_name'] . ', I would like a free consultation.')) ?>" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp</a>
    <a href="<?= e(page_url('contact.php')) ?>"><i class="fa-solid fa-file-lines" aria-hidden="true"></i> Quote</a>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script src="<?= e(asset('assets/js/main.js')) ?>"></script>
  <script src="<?= e(asset('assets/js/slider.js')) ?>"></script>
  <script src="<?= e(asset('assets/js/animations.js')) ?>"></script>
</body>
</html>
