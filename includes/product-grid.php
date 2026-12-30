<?php
/**
 * Product grid
 * Expects: $products
 * Optional: $card_style = 'simple' | 'detailed'  (default: simple)
 */
if (empty($products)) {
    return;
}
$card_style = $card_style ?? 'simple';
$isDetailed = ($card_style === 'detailed');
?>
<div class="product-grid <?= $isDetailed ? 'product-grid--detailed' : '' ?>">
  <?php foreach ($products as $item): ?>
    <article class="product-card <?= $isDetailed ? 'product-card--detailed' : '' ?>" data-animate="fade-up">
      <a href="<?= e(service_url($item['slug'])) ?>" class="product-card__media">
        <img src="<?= e(asset($item['image'])) ?>" alt="<?= e($item['name']) ?> — RAINISH INDIA" loading="lazy" width="800" height="600">
      </a>
      <div class="product-card__body">
        <?php if ($isDetailed): ?>
          <p class="product-card__cat"><?= e(ucwords(str_replace('-', ' ', $item['category'] ?? ''))) ?></p>
        <?php endif; ?>
        <h3><a href="<?= e(service_url($item['slug'])) ?>"><?= e($item['name']) ?></a></h3>
        <p class="<?= $isDetailed ? 'product-card__desc' : '' ?>"><?= e($item['short']) ?></p>

        <?php if ($isDetailed && !empty($item['features'])): ?>
          <ul class="product-card__features">
            <?php foreach (array_slice($item['features'], 0, 3) as $feat): ?>
              <li><i class="fa-solid fa-check" aria-hidden="true"></i> <?= e($feat) ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <?php if ($isDetailed && !empty($item['applications'])): ?>
          <div class="product-card__apps">
            <?php foreach (array_slice($item['applications'], 0, 3) as $app): ?>
              <span class="chip chip--sm"><?= e($app) ?></span>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <div class="product-card__actions">
          <?php if ($isDetailed): ?>
            <a class="btn btn--primary btn--sm" href="<?= e(service_url($item['slug'])) ?>">View Details</a>
            <a class="btn btn--whatsapp btn--sm" href="<?= e(whatsapp_enquiry($item['name'])) ?>" target="_blank" rel="noopener noreferrer">
              <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Us
            </a>
          <?php else: ?>
            <a class="text-link" href="<?= e(service_url($item['slug'])) ?>">Learn More</a>
            <a class="btn btn--whatsapp btn--sm" href="<?= e(whatsapp_enquiry($item['name'])) ?>" target="_blank" rel="noopener noreferrer">
              <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Us
            </a>
          <?php endif; ?>
        </div>
      </div>
    </article>
  <?php endforeach; ?>
</div>
<?php
unset($card_style, $isDetailed);
?>
