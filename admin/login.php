<?php
require __DIR__ . '/bootstrap.php';

if (Auth::check()) {
    redirect(admin_url('index.php'));
}

$error = '';

if (is_post()) {
    csrf_verify();
    $username = post_string('username');
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Enter username and password.';
    } elseif (Auth::attempt($username, $password)) {
        flash('success', 'Welcome back.');
        redirect(admin_url('index.php'));
    } else {
        $error = 'Invalid username or password.';
        usleep(400000);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Login — RAINISH Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Outfit:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="<?= e(admin_url('assets/css/admin.css')) ?>">
</head>
<body>
  <div class="login-page">
    <section class="login-visual" aria-hidden="false">
      <div class="login-visual__inner">
        <div class="login-brand">
          <div class="login-brand__mark">R</div>
          <div class="login-brand__name">RAINISH INDIA</div>
        </div>
        <h1>Manage your entire website from one place.</h1>
        <p>Products, pages, gallery, SEO, locations and site settings — edit content with a clean admin panel built for RAINISH.</p>
      </div>
    </section>

    <section class="login-panel">
      <div class="login-card">
        <p class="login-card__eyebrow">Admin Access</p>
        <h2>Sign in</h2>
        <p class="login-card__sub">Use your admin credentials to continue.</p>

        <?php if ($error !== ''): ?>
          <div class="alert alert--error">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span><?= e($error) ?></span>
          </div>
        <?php endif; ?>

        <form class="login-form" method="post" action="" autocomplete="on">
          <?= csrf_field() ?>
          <div class="field">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required autofocus
                   value="<?= e(post_string('username')) ?>" placeholder="admin" autocomplete="username">
          </div>
          <div class="field">
            <label for="password">Password</label>
            <div class="password-wrap">
              <input type="password" id="password" name="password" required placeholder="••••••••" autocomplete="current-password">
              <button type="button" class="password-toggle" data-password-toggle aria-label="Show password">
                <i class="fa-solid fa-eye"></i>
              </button>
            </div>
          </div>
          <button type="submit" class="btn btn--primary btn--block">
            <i class="fa-solid fa-right-to-bracket"></i> Sign in
          </button>
        </form>
        <p class="login-foot">Protected area · RAINISH INDIA CMS</p>
      </div>
    </section>
  </div>
  <script src="<?= e(admin_url('assets/js/admin.js')) ?>"></script>
</body>
</html>
