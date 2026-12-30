<?php
require dirname(__DIR__, 2) . '/bootstrap.php';
Auth::requireLogin();

$page_title = 'Pages';
$active_module = 'pages';
$pages = ContentStore::get('pages', []);

$labels = [
    'home'     => 'Home page',
    'about'    => 'About page',
    'projects' => 'Gallery page text',
    'contact'  => 'Contact page text',
];

require dirname(__DIR__, 2) . '/includes/layout-header.php';
?>

<div class="panel">
  <div class="panel__head"><h2>Editable pages</h2></div>
  <div class="panel__body page-list" style="padding:0">
    <?php foreach ($labels as $key => $label): ?>
      <a href="<?= e(admin_url('modules/pages/edit.php?page=' . urlencode($key))) ?>">
        <span>
          <strong><?= e($label) ?></strong>
          <span style="display:block;color:var(--muted);font-size:0.85rem"><?= e($key) ?></span>
        </span>
        <i class="fa-solid fa-chevron-right" style="color:var(--muted)"></i>
      </a>
    <?php endforeach; ?>
  </div>
</div>

<?php require dirname(__DIR__, 2) . '/includes/layout-footer.php'; ?>
