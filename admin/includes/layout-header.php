<?php
/** @var string $page_title */
/** @var string $active_module */
$user = Auth::user();
$modules = admin_config()['modules'];
$active_module = $active_module ?? 'dashboard';
$page_title = $page_title ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title><?= e($page_title) ?> — RAINISH Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Outfit:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <?php
    $adminCss = ADMIN_ROOT . '/assets/css/admin.css';
    $adminCssVer = is_file($adminCss) ? filemtime($adminCss) : time();
  ?>
  <link rel="stylesheet" href="<?= e(admin_url('assets/css/admin.css')) ?>?v=<?= (int) $adminCssVer ?>">
  <?php if (!empty($extra_css) && is_array($extra_css)): ?>
    <?php foreach ($extra_css as $cssFile):
      $cssPath = ADMIN_ROOT . '/assets/css/' . basename((string) $cssFile);
      $ver = is_file($cssPath) ? filemtime($cssPath) : time();
    ?>
      <link rel="stylesheet" href="<?= e(admin_url('assets/css/' . basename((string) $cssFile))) ?>?v=<?= (int) $ver ?>">
    <?php endforeach; ?>
  <?php endif; ?>
</head>
<body>
<div class="overlay" id="sidebarOverlay"></div>
<div class="admin-shell">
  <aside class="sidebar" id="sidebar">
    <div class="sidebar__brand">
      <div class="sidebar__mark">R</div>
      <div>
        <div class="sidebar__title">RAINISH</div>
        <div class="sidebar__sub">Admin Panel</div>
      </div>
    </div>
    <nav class="nav-list" aria-label="Admin">
      <?php foreach ($modules as $key => $mod): ?>
        <a class="nav-link <?= $active_module === $key ? 'is-active' : '' ?>" href="<?= e(admin_url($mod['path'])) ?>">
          <i class="fa-solid <?= e($mod['icon']) ?>" aria-hidden="true"></i>
          <span><?= e($mod['label']) ?></span>
        </a>
      <?php endforeach; ?>
    </nav>
    <div class="sidebar__foot">
      <div class="sidebar__user"><?= e($user['display_name'] ?? 'Admin') ?> · @<?= e($user['username'] ?? '') ?></div>
      <a class="nav-link" href="<?= e(site_url('index.php')) ?>" target="_blank" rel="noopener">
        <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
        <span>View Website</span>
      </a>
      <a class="nav-link" href="<?= e(admin_url('logout.php')) ?>">
        <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
        <span>Logout</span>
      </a>
    </div>
  </aside>

  <div class="admin-main">
    <header class="topbar">
      <div style="display:flex;align-items:center;gap:0.75rem">
        <button type="button" class="menu-toggle" id="menuToggle" aria-label="Open menu">
          <i class="fa-solid fa-bars"></i>
        </button>
        <h1 class="topbar__title"><?= e($page_title) ?></h1>
      </div>
      <div class="topbar__actions">
        <a class="btn btn--ghost btn--sm" href="<?= e(site_url('index.php')) ?>" target="_blank" rel="noopener">
          <i class="fa-solid fa-globe"></i> Site
        </a>
      </div>
    </header>
    <main class="content">
      <?php foreach (flashes() as $f): ?>
        <div class="alert alert--<?= e($f['type'] === 'error' ? 'error' : ($f['type'] === 'success' ? 'success' : 'info')) ?>">
          <i class="fa-solid <?= $f['type'] === 'error' ? 'fa-circle-exclamation' : 'fa-circle-check' ?>"></i>
          <span><?= e($f['message']) ?></span>
        </div>
      <?php endforeach; ?>
