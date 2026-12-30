<?php
require dirname(__DIR__, 2) . '/bootstrap.php';
Auth::requireLogin();

$page_title = 'Account';
$active_module = 'account';
$user = Auth::user();

if (is_post()) {
    csrf_verify();
    $action = post_string('action');

    if ($action === 'profile') {
        $name = post_string('display_name');
        $stmt = Database::pdo()->prepare('UPDATE users SET display_name = ?, updated_at = ? WHERE id = ?');
        $stmt->execute([$name, gmdate('c'), (int) $user['id']]);
        activity_log((int) $user['id'], 'account.profile', 'Updated display name');
        flash('success', 'Profile updated.');
        redirect(admin_url('modules/account/index.php'));
    }

    if ($action === 'password') {
        $current = (string) ($_POST['current_password'] ?? '');
        $new = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');

        $stmt = Database::pdo()->prepare('SELECT password_hash FROM users WHERE id = ?');
        $stmt->execute([(int) $user['id']]);
        $row = $stmt->fetch();

        if (!$row || !password_verify($current, $row['password_hash'])) {
            flash('error', 'Current password is incorrect.');
            redirect(admin_url('modules/account/index.php'));
        }
        if (strlen($new) < 8) {
            flash('error', 'New password must be at least 8 characters.');
            redirect(admin_url('modules/account/index.php'));
        }
        if ($new !== $confirm) {
            flash('error', 'New passwords do not match.');
            redirect(admin_url('modules/account/index.php'));
        }

        $hash = password_hash($new, PASSWORD_DEFAULT);
        $upd = Database::pdo()->prepare('UPDATE users SET password_hash = ?, updated_at = ? WHERE id = ?');
        $upd->execute([$hash, gmdate('c'), (int) $user['id']]);
        activity_log((int) $user['id'], 'account.password', 'Changed password');
        flash('success', 'Password changed successfully.');
        redirect(admin_url('modules/account/index.php'));
    }
}

$user = Auth::user();
require dirname(__DIR__, 2) . '/includes/layout-header.php';
?>

<div class="panel">
  <div class="panel__head"><h2>Profile</h2></div>
  <div class="panel__body">
    <form method="post" class="form-grid">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="profile">
      <div class="field"><label>Username</label><input value="<?= e($user['username'] ?? '') ?>" disabled></div>
      <div class="field"><label>Display name</label><input name="display_name" value="<?= e($user['display_name'] ?? '') ?>" required></div>
      <div class="field full">
        <button type="submit" class="btn btn--primary">Save profile</button>
      </div>
    </form>
  </div>
</div>

<div class="panel">
  <div class="panel__head"><h2>Change password</h2></div>
  <div class="panel__body">
    <form method="post" class="form-grid">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="password">
      <div class="field"><label>Current password</label><input type="password" name="current_password" required></div>
      <div class="field"><label>New password</label><input type="password" name="new_password" required minlength="8"></div>
      <div class="field"><label>Confirm new password</label><input type="password" name="confirm_password" required minlength="8"></div>
      <div class="field full">
        <button type="submit" class="btn btn--primary">Update password</button>
      </div>
    </form>
  </div>
</div>

<?php require dirname(__DIR__, 2) . '/includes/layout-footer.php'; ?>
