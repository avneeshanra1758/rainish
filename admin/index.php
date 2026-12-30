<?php
require __DIR__ . '/bootstrap.php';
Auth::requireLogin();

$page_title = 'Dashboard';
$active_module = 'dashboard';

$services = ContentStore::get('services', []);
$gallery  = ContentStore::get('gallery', []);
$locations= ContentStore::get('locations', []);
$pages    = ContentStore::get('pages', []);
$site     = ContentStore::get('site', []);

$recent = Database::pdo()->query(
    'SELECT action, detail, created_at FROM activity_log ORDER BY id DESC LIMIT 8'
)->fetchAll();

require __DIR__ . '/includes/layout-header.php';
?>

<div class="stats">
  <div class="stat-card">
    <div class="stat-card__icon"><i class="fa-solid fa-box-open"></i></div>
    <p class="stat-card__label">Products</p>
    <p class="stat-card__value"><?= count($services) ?></p>
  </div>
  <div class="stat-card">
    <div class="stat-card__icon"><i class="fa-solid fa-images"></i></div>
    <p class="stat-card__label">Gallery items</p>
    <p class="stat-card__value"><?= count($gallery) ?></p>
  </div>
  <div class="stat-card">
    <div class="stat-card__icon"><i class="fa-solid fa-location-dot"></i></div>
    <p class="stat-card__label">Locations</p>
    <p class="stat-card__value"><?= count($locations) ?></p>
  </div>
  <div class="stat-card">
    <div class="stat-card__icon"><i class="fa-solid fa-file-lines"></i></div>
    <p class="stat-card__label">Pages</p>
    <p class="stat-card__value"><?= count($pages) ?></p>
  </div>
</div>

<div class="panel">
  <div class="panel__head">
    <h2>Quick actions</h2>
  </div>
  <div class="panel__body panel__actions">
    <a class="btn btn--primary" href="<?= e(admin_url('modules/settings/index.php?tab=phones')) ?>"><i class="fa-solid fa-phone"></i> Phone / WhatsApp</a>
    <a class="btn btn--ghost" href="<?= e(admin_url('modules/settings/index.php?tab=address')) ?>"><i class="fa-solid fa-location-dot"></i> Address</a>
    <a class="btn btn--ghost" href="<?= e(admin_url('modules/services/edit.php')) ?>"><i class="fa-solid fa-plus"></i> Add product</a>
    <a class="btn btn--ghost" href="<?= e(admin_url('modules/services/featured.php')) ?>"><i class="fa-solid fa-star"></i> Home 6 products</a>
    <a class="btn btn--ghost" href="<?= e(admin_url('modules/pages/index.php')) ?>"><i class="fa-solid fa-pen"></i> Edit pages</a>
    <a class="btn btn--ghost" href="<?= e(admin_url('modules/media/index.php')) ?>"><i class="fa-solid fa-video"></i> Hero video</a>
    <a class="btn btn--ghost" href="<?= e(admin_url('modules/guide/index.php')) ?>"><i class="fa-solid fa-circle-question"></i> How to edit</a>
  </div>
</div>

<div class="panel">
  <div class="panel__head">
    <h2>Live contact info</h2>
    <a class="btn btn--ghost btn--sm" href="<?= e(admin_url('modules/settings/index.php?tab=phones')) ?>">Edit</a>
  </div>
  <div class="panel__body form-grid">
    <div>
      <p class="field-hint" style="margin:0">Primary phone</p>
      <strong style="font-size:1.15rem"><?= e($site['phones']['primary'] ?? '—') ?></strong>
    </div>
    <div>
      <p class="field-hint" style="margin:0">Secondary phone</p>
      <strong style="font-size:1.15rem"><?= e($site['phones']['secondary'] ?? '—') ?></strong>
    </div>
    <div>
      <p class="field-hint" style="margin:0">WhatsApp</p>
      <strong style="font-size:1.15rem"><?= e($site['whatsapp']['display'] ?? ($site['whatsapp']['number'] ?? '—')) ?></strong>
    </div>
    <div>
      <p class="field-hint" style="margin:0">Email</p>
      <strong style="font-size:1.05rem"><?= e($site['email'] ?? '—') ?></strong>
    </div>
    <div class="full">
      <p class="field-hint" style="margin:0">Address</p>
      <strong><?= e($site['address']['full'] ?? '—') ?></strong>
    </div>
  </div>
</div>

<div class="panel">
  <div class="panel__head">
    <h2>Site snapshot</h2>
  </div>
  <div class="panel__body">
    <p style="margin:0 0 0.5rem"><strong><?= e($site['company_name'] ?? 'RAINISH INDIA') ?></strong></p>
    <p style="margin:0;color:var(--steel)"><?= e($site['tagline'] ?? '') ?></p>
  </div>
</div>

<div class="panel">
  <div class="panel__head">
    <h2>Recent activity</h2>
  </div>
  <div class="panel__body" style="padding:0">
    <?php if (!$recent): ?>
      <div class="empty">No activity yet.</div>
    <?php else: ?>
      <div class="table-wrap">
        <table class="data">
          <thead>
            <tr><th>Action</th><th>Detail</th><th>When (UTC)</th></tr>
          </thead>
          <tbody>
            <?php foreach ($recent as $row): ?>
              <tr>
                <td><?= e($row['action']) ?></td>
                <td><?= e($row['detail'] ?? '') ?></td>
                <td><?= e($row['created_at']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require __DIR__ . '/includes/layout-footer.php'; ?>
