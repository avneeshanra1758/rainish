<?php
require_once __DIR__ . '/bootstrap.php';
if (!isset($meta)) {
    $meta = get_seo($page_key ?? 'home', $service ?? null);
}
$body_class = $body_class ?? '';
?>
<!DOCTYPE html>
<html lang="en-IN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#11141c">
  <link rel="icon" type="image/png" href="<?= e(asset($SITE['favicon'])) ?>">
  <link rel="apple-touch-icon" href="<?= e(asset($SITE['favicon'])) ?>">
  <?php require __DIR__ . '/seo.php'; ?>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
  <link rel="stylesheet" href="<?= e(asset('assets/css/style.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('assets/css/premium.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('assets/css/responsive.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('assets/css/animations.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('assets/css/locations.css')) ?>">
</head>
<body class="<?= e($body_class) ?>">
  <a class="skip-link" href="#main">Skip to content</a>
  <?php require __DIR__ . '/navbar.php'; ?>
  <main id="main">
