<?php
/**
 * Reusable CTA band
 * Optional: $cta_heading, $cta_text, $cta_product (for WhatsApp message)
 */
$cta_heading = $cta_heading ?? 'Ready for Premium Aluminium or uPVC Doors & Windows?';
$cta_text = $cta_text ?? 'Enquire now for product guidance, site measurement and a tailored quotation for sliding doors, windows, glass railing or skylights.';
$cta_product = $cta_product ?? 'Aluminium Sliding Doors and Windows';
$wa = whatsapp_enquiry($cta_product);
?>
<section class="cta-band" data-animate="fade-up">
  <div class="container cta-band__inner">
    <div class="cta-band__content">
      <h2 class="cta-band__title"><?= e($cta_heading) ?></h2>
      <p class="cta-band__text"><?= e($cta_text) ?></p>
    </div>
    <div class="cta-band__actions">
      <a href="<?= e($SITE['phone_links']['primary']) ?>" class="btn btn--light">
        <i class="fa-solid fa-phone" aria-hidden="true"></i> <?= e($SITE['cta']['call']) ?>
      </a>
      <a href="<?= e($wa) ?>" class="btn btn--whatsapp" target="_blank" rel="noopener noreferrer">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> <?= e($SITE['cta']['whatsapp']) ?>
      </a>
      <a href="<?= e(page_url('contact.php')) ?>" class="btn btn--outline-light"><?= e($SITE['cta']['quote']) ?></a>
    </div>
  </div>
</section>
