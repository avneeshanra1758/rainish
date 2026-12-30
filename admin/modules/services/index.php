<?php
require dirname(__DIR__, 2) . '/bootstrap.php';
Auth::requireLogin();

$page_title = 'Products & Services';
$active_module = 'services';
$services = ContentStore::get('services', []);

if (is_post() && post_string('action') === 'delete') {
    csrf_verify();
    $slug = post_string('slug');
    if (isset($services[$slug])) {
        unset($services[$slug]);
        ContentStore::put('services', $services);
        ServiceStub::remove($slug);
        activity_log((int) ($_SESSION['admin_user_id'] ?? 0), 'service.delete', $slug);
        flash('success', 'Product deleted.');
    }
    redirect(admin_url('modules/services/index.php'));
}

require dirname(__DIR__, 2) . '/includes/layout-header.php';
?>

<div class="toolbar">
  <input type="search" class="search" id="tableSearch" placeholder="Search products…">
  <a class="btn btn--ghost" href="<?= e(admin_url('modules/services/featured.php')) ?>">
    <i class="fa-solid fa-star"></i> Homepage 6 products
  </a>
  <a class="btn btn--primary" href="<?= e(admin_url('modules/services/edit.php')) ?>">
    <i class="fa-solid fa-plus"></i> Add product
  </a>
</div>

<div class="panel">
  <div class="panel__body" style="padding:0">
    <?php if (!$services): ?>
      <div class="empty">No products yet. <a href="<?= e(admin_url('modules/services/edit.php')) ?>">Add the first one</a>.</div>
    <?php else: ?>
      <div class="table-wrap">
        <table class="data" data-filterable>
          <thead>
            <tr>
              <th>Image</th>
              <th>Name</th>
              <th>Category</th>
              <th>Slug</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($services as $slug => $svc): ?>
              <tr>
                <td>
                  <?php if (!empty($svc['image'])): ?>
                    <img class="thumb" src="<?= e(site_url($svc['image'])) ?>" alt="">
                  <?php endif; ?>
                </td>
                <td><strong><?= e($svc['name'] ?? $slug) ?></strong></td>
                <td><span class="badge badge--<?= e($svc['category'] ?? '') ?>"><?= e($svc['category'] ?? '—') ?></span></td>
                <td><code><?= e($slug) ?></code></td>
                <td style="white-space:nowrap;text-align:right">
                  <a class="btn btn--ghost btn--sm" href="<?= e(admin_url('modules/services/edit.php?slug=' . urlencode($slug))) ?>">Edit</a>
                  <form method="post" style="display:inline" data-confirm="Delete this product permanently?">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="slug" value="<?= e($slug) ?>">
                    <button type="submit" class="btn btn--danger btn--sm">Delete</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require dirname(__DIR__, 2) . '/includes/layout-footer.php'; ?>
