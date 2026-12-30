<?php
require dirname(__DIR__, 2) . '/bootstrap.php';
Auth::requireLogin();

$page_title = 'Locations';
$active_module = 'locations';
$locations = ContentStore::get('locations', []);

/* Normalize to list of assoc arrays keyed by slug for editing */
$bySlug = [];
foreach ($locations as $loc) {
    if (!empty($loc['slug'])) {
        $bySlug[$loc['slug']] = $loc;
    }
}

if (is_post()) {
    csrf_verify();
    $action = post_string('action');

    if ($action === 'delete') {
        $slug = post_string('slug');
        $locations = array_values(array_filter($locations, fn($l) => ($l['slug'] ?? '') !== $slug));
        ContentStore::put('locations', $locations);
        activity_log((int) ($_SESSION['admin_user_id'] ?? 0), 'location.delete', $slug);
        flash('success', 'Location deleted.');
        redirect(admin_url('modules/locations/index.php'));
    }
}

require dirname(__DIR__, 2) . '/includes/layout-header.php';
?>

<div class="toolbar">
  <input type="search" class="search" id="tableSearch" placeholder="Search locations…">
  <a class="btn btn--primary" href="<?= e(admin_url('modules/locations/edit.php')) ?>">
    <i class="fa-solid fa-plus"></i> Add location
  </a>
</div>

<div class="panel">
  <div class="panel__body" style="padding:0">
    <?php if (!$locations): ?>
      <div class="empty">No locations yet.</div>
    <?php else: ?>
      <div class="table-wrap">
        <table class="data" data-filterable>
          <thead>
            <tr><th>Name</th><th>City</th><th>Region</th><th>Slug</th><th></th></tr>
          </thead>
          <tbody>
            <?php foreach ($locations as $loc): ?>
              <tr>
                <td><strong><?= e($loc['name'] ?? '') ?></strong></td>
                <td><?= e($loc['city'] ?? '') ?></td>
                <td><?= e($loc['region'] ?? '') ?></td>
                <td><code><?= e($loc['slug'] ?? '') ?></code></td>
                <td style="text-align:right;white-space:nowrap">
                  <a class="btn btn--ghost btn--sm" href="<?= e(admin_url('modules/locations/edit.php?slug=' . urlencode($loc['slug'] ?? ''))) ?>">Edit</a>
                  <form method="post" style="display:inline" data-confirm="Delete this location?">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="slug" value="<?= e($loc['slug'] ?? '') ?>">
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
