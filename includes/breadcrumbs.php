<?php
/** Breadcrumb navigation — parent provides layout width */
if (empty($breadcrumbs)) {
    return;
}
?>
<nav class="breadcrumbs" aria-label="Breadcrumb">
  <ol class="breadcrumbs__list">
    <?php foreach ($breadcrumbs as $i => $crumb): ?>
      <li class="breadcrumbs__item">
        <?php if (!empty($crumb['path']) && $i < count($breadcrumbs) - 1): ?>
          <a href="<?= e(page_url($crumb['path'])) ?>"><?= e($crumb['label']) ?></a>
        <?php else: ?>
          <span aria-current="page"><?= e($crumb['label']) ?></span>
        <?php endif; ?>
        <?php if ($i < count($breadcrumbs) - 1): ?><span class="breadcrumbs__sep" aria-hidden="true">/</span><?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ol>
</nav>
