<?php
$page_key = 'contact';
$canonical_path = 'contact.php';
$body_class = 'page-contact';
$breadcrumbs = [
    ['label' => 'Home', 'path' => 'index.php'],
    ['label' => 'Contact', 'path' => ''],
];
require __DIR__ . '/includes/header.php';

$waMsg = 'Hello ' . $SITE['company_name'] . ', I would like to enquire about Aluminium Sliding Doors and Windows.';
$waUrl = whatsapp_link($waMsg);
?>

<section class="contact-hero">
  <div class="contact-hero__media">
    <img class="contact-hero__img" src="<?= e(asset('assets/images/about/about-hero.jpg')) ?>" alt="Contact RAINISH INDIA in Wave City Ghaziabad" width="1600" height="900" fetchpriority="high">
    <div class="contact-hero__overlay"></div>
  </div>
  <div class="contact-hero__content">
    <?php require __DIR__ . '/includes/breadcrumbs.php'; ?>
    <p class="eyebrow contact-hero__eyebrow">Contact</p>
    <h1 class="contact-hero__title">Enquire About Aluminium &amp; uPVC Doors &amp; Windows</h1>
    <p class="contact-hero__lead">Get a free quote for aluminium sliding doors &amp; windows, glass railing, skylights and premium uPVC systems. Visit us at Sadikpur, Wave City, Ghaziabad or WhatsApp us today.</p>
    <div class="contact-hero__actions">
      <a href="<?= e($waUrl) ?>" class="btn btn--whatsapp" target="_blank" rel="noopener noreferrer">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Us
      </a>
      <a href="<?= e($SITE['phone_links']['primary']) ?>" class="btn btn--light">
        <i class="fa-solid fa-phone" aria-hidden="true"></i> <?= e($SITE['phones']['primary']) ?>
      </a>
      <a href="<?= e($SITE['address']['maps_link']) ?>" class="btn btn--outline-light" target="_blank" rel="noopener noreferrer">
        <i class="fa-solid fa-location-dot" aria-hidden="true"></i> Open in Maps
      </a>
    </div>
  </div>
</section>

<section class="contact-methods">
  <div class="container contact-methods__grid">
    <a class="contact-method" href="<?= e($SITE['phone_links']['primary']) ?>" data-animate="fade-up">
      <span class="contact-method__icon"><i class="fa-solid fa-phone" aria-hidden="true"></i></span>
      <span class="contact-method__label">Call Us</span>
      <strong><?= e($SITE['phones']['primary']) ?></strong>
      <span class="contact-method__meta"><?= e($SITE['phones']['secondary']) ?></span>
    </a>
    <a class="contact-method contact-method--wa" href="<?= e($waUrl) ?>" target="_blank" rel="noopener noreferrer" data-animate="fade-up">
      <span class="contact-method__icon"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></span>
      <span class="contact-method__label">WhatsApp</span>
      <strong><?= e($SITE['whatsapp']['display']) ?></strong>
      <span class="contact-method__meta">Share opening photos for faster guidance</span>
    </a>
    <a class="contact-method" href="mailto:<?= e($SITE['email']) ?>" data-animate="fade-up">
      <span class="contact-method__icon"><i class="fa-solid fa-envelope" aria-hidden="true"></i></span>
      <span class="contact-method__label">Email</span>
      <strong><?= e($SITE['email']) ?></strong>
      <span class="contact-method__meta">For drawings and project briefs</span>
    </a>
    <a class="contact-method" href="<?= e($SITE['address']['maps_link']) ?>" target="_blank" rel="noopener noreferrer" data-animate="fade-up">
      <span class="contact-method__icon"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
      <span class="contact-method__label">Visit Us</span>
      <strong>Sadikpur, Wave City</strong>
      <span class="contact-method__meta">Near SKA DIVINE, Ghaziabad</span>
    </a>
  </div>
</section>

<section class="section">
  <div class="container contact-layout">
    <aside class="contact-side" data-animate="fade-up">
      <p class="eyebrow">Showroom &amp; Office</p>
      <h2 class="section-title"><?= e($SITE['company_name']) ?></h2>
      <p class="contact-side__lead">Based in Wave City for site measurement, custom fabrication and professional installation across Ghaziabad and NCR.</p>

      <div class="contact-info">
        <div class="contact-info__item">
          <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
          <div>
            <strong>Address</strong>
            <address>
              <?= e($SITE['address']['line1']) ?><br>
              <?= e($SITE['address']['line2']) ?><br>
              <?= e($SITE['address']['city']) ?>, <?= e($SITE['address']['state']) ?> - <?= e($SITE['address']['pincode']) ?>
            </address>
          </div>
        </div>
        <div class="contact-info__item">
          <i class="fa-solid fa-phone" aria-hidden="true"></i>
          <div>
            <strong>Phone</strong>
            <p>
              <a href="<?= e($SITE['phone_links']['primary']) ?>"><?= e($SITE['phones']['primary']) ?></a><br>
              <a href="<?= e($SITE['phone_links']['secondary']) ?>"><?= e($SITE['phones']['secondary']) ?></a>
            </p>
          </div>
        </div>
        <div class="contact-info__item">
          <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
          <div>
            <strong>WhatsApp</strong>
            <p><a href="<?= e($waUrl) ?>" target="_blank" rel="noopener noreferrer"><?= e($SITE['whatsapp']['display']) ?></a></p>
          </div>
        </div>
        <div class="contact-info__item">
          <i class="fa-solid fa-envelope" aria-hidden="true"></i>
          <div>
            <strong>Email</strong>
            <p><a href="mailto:<?= e($SITE['email']) ?>"><?= e($SITE['email']) ?></a></p>
          </div>
        </div>
        <div class="contact-info__item">
          <i class="fa-solid fa-clock" aria-hidden="true"></i>
          <div>
            <strong>Business Hours</strong>
            <p>
              <?= e($SITE['business_hours']['weekdays']) ?><br>
              <?= e($SITE['business_hours']['sunday']) ?>
            </p>
          </div>
        </div>
      </div>

      <div class="contact-side__cta">
        <a href="<?= e($waUrl) ?>" class="btn btn--whatsapp btn--block" target="_blank" rel="noopener noreferrer">
          <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Us
        </a>
        <a href="<?= e($SITE['phone_links']['primary']) ?>" class="btn btn--primary btn--block">
          <i class="fa-solid fa-phone" aria-hidden="true"></i> Call <?= e($SITE['phones']['primary']) ?>
        </a>
      </div>
    </aside>

    <div class="contact-form-panel" data-animate="fade-up">
      <p class="eyebrow">Enquiry</p>
      <h2 class="section-title"><?= e($CONTACT['form']['heading']) ?></h2>
      <p class="contact-form-panel__lead"><?= e($CONTACT['form']['subheading']) ?></p>

      <form id="contactForm" class="contact-form" data-mailto="<?= e($CONTACT['form']['mailto']) ?>" novalidate>
        <div class="form-grid">
          <div class="form-group">
            <label for="name"><?= e($CONTACT['form']['fields']['name']) ?> *</label>
            <input type="text" id="name" name="name" required autocomplete="name" placeholder="Your full name">
          </div>
          <div class="form-group">
            <label for="phone"><?= e($CONTACT['form']['fields']['phone']) ?> *</label>
            <input type="tel" id="phone" name="phone" required autocomplete="tel" placeholder="10-digit mobile number">
          </div>
          <div class="form-group">
            <label for="email"><?= e($CONTACT['form']['fields']['email']) ?></label>
            <input type="email" id="email" name="email" autocomplete="email" placeholder="you@example.com">
          </div>
          <div class="form-group">
            <label for="city"><?= e($CONTACT['form']['fields']['city']) ?></label>
            <input type="text" id="city" name="city" autocomplete="address-level2" placeholder="Ghaziabad, Noida…">
          </div>
          <div class="form-group form-group--full">
            <label for="interest"><?= e($CONTACT['form']['fields']['interest']) ?></label>
            <select id="interest" name="interest">
              <?php foreach ($CONTACT['form']['interests'] as $opt): ?>
                <option value="<?= e($opt) ?>"><?= e($opt) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group form-group--full">
            <label for="message"><?= e($CONTACT['form']['fields']['message']) ?> *</label>
            <textarea id="message" name="message" rows="5" required placeholder="Share opening sizes, product interest or site details…"></textarea>
          </div>
        </div>
        <div class="contact-form__footer">
          <button type="submit" class="btn btn--primary"><?= e($CONTACT['form']['submit']) ?></button>
          <a href="<?= e($waUrl) ?>" class="btn btn--whatsapp" target="_blank" rel="noopener noreferrer">
            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Prefer WhatsApp?
          </a>
        </div>
        <p class="form-note"><?= e($CONTACT['form']['note']) ?></p>
      </form>
    </div>
  </div>
</section>

<section class="section section--muted">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow">Next steps</p>
        <h2 class="section-title">What Happens After You Reach Out</h2>
      </div>
    </div>
    <div class="contact-steps">
      <article class="contact-step" data-animate="fade-up">
        <span class="contact-step__num">01</span>
        <h3>Share Requirements</h3>
        <p>Call, WhatsApp or submit the form with product interest and approximate openings.</p>
      </article>
      <article class="contact-step" data-animate="fade-up">
        <span class="contact-step__num">02</span>
        <h3>Site Measurement</h3>
        <p>We confirm the right system and measure accurately before fabrication begins.</p>
      </article>
      <article class="contact-step" data-animate="fade-up">
        <span class="contact-step__num">03</span>
        <h3>Fabricate &amp; Install</h3>
        <p>Custom aluminium or uPVC units are fabricated to size and installed with care.</p>
      </article>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="contact-map-head">
      <div>
        <p class="eyebrow">Location</p>
        <h2 class="section-title"><?= e($CONTACT['map_title']) ?></h2>
        <p class="contact-map-head__lead">Plot No. 160, Sadikpur, Near SKA DIVINE, Wave City — easy to reach for consultations and project discussions.</p>
      </div>
      <a href="<?= e($SITE['address']['maps_link']) ?>" class="btn btn--outline" target="_blank" rel="noopener noreferrer">
        <i class="fa-solid fa-diamond-turn-right" aria-hidden="true"></i> Get Directions
      </a>
    </div>
    <div class="contact-map">
      <iframe
        title="RAINISH INDIA location map"
        src="<?= e($SITE['address']['maps_embed']) ?>"
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
        allowfullscreen></iframe>
    </div>
  </div>
</section>

<?php
require __DIR__ . '/includes/footer.php';
