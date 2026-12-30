<?php
require dirname(__DIR__, 2) . '/bootstrap.php';
Auth::requireLogin();

$page_title = 'SEO';
$active_module = 'seo';
$seo = ContentStore::get('seo', []);

if (is_post()) {
    csrf_verify();

    $seo['default'] = [
        'title'       => post_string('default_title'),
        'description' => post_string('default_description'),
        'keywords'    => post_string('default_keywords'),
        'og_image'    => post_string('default_og_image'),
        'robots'      => post_string('default_robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1'),
    ];

    $keys = post_array('page_key');
    $titles = post_array('page_title');
    $descs = post_array('page_description');
    $keywords = post_array('page_keywords');
    $ogs = post_array('page_og_image');

    $pages = $seo['pages'] ?? [];
    foreach ($keys as $i => $pk) {
        $pk = trim((string) $pk);
        if ($pk === '') {
            continue;
        }
        $pages[$pk] = array_merge($pages[$pk] ?? [], [
            'title'       => trim((string) ($titles[$i] ?? '')),
            'description' => trim((string) ($descs[$i] ?? '')),
            'keywords'    => trim((string) ($keywords[$i] ?? '')),
            'og_image'    => trim((string) ($ogs[$i] ?? '')),
        ]);
    }
    $seo['pages'] = $pages;
    if (!isset($seo['services'])) {
        $seo['services'] = [];
    }

    ContentStore::put('seo', $seo);
    activity_log((int) ($_SESSION['admin_user_id'] ?? 0), 'seo.update', 'Updated SEO meta');
    flash('success', 'SEO settings saved.');
    redirect(admin_url('modules/seo/index.php'));
}

$pages = $seo['pages'] ?? [];
$default = $seo['default'] ?? [];

require dirname(__DIR__, 2) . '/includes/layout-header.php';
?>

<form method="post">
  <?= csrf_field() ?>

  <div class="panel">
    <div class="panel__head"><h2>Default meta</h2></div>
    <div class="panel__body form-grid">
      <div class="field full"><label>Default title</label><input name="default_title" value="<?= e($default['title'] ?? '') ?>"></div>
      <div class="field full"><label>Default description</label><textarea name="default_description" rows="3"><?= e($default['description'] ?? '') ?></textarea></div>
      <div class="field full"><label>Default keywords</label><input name="default_keywords" value="<?= e($default['keywords'] ?? '') ?>"></div>
      <div class="field"><label>Default OG image</label><input name="default_og_image" value="<?= e($default['og_image'] ?? '') ?>"></div>
      <div class="field"><label>Robots</label><input name="default_robots" value="<?= e($default['robots'] ?? '') ?>"></div>
    </div>
  </div>

  <div class="panel">
    <div class="panel__head"><h2>Page SEO</h2></div>
    <div class="panel__body" style="padding:0">
      <div class="table-wrap">
        <table class="data">
          <thead>
            <tr><th>Page key</th><th>Title</th><th>Description</th><th>Keywords</th><th>OG image</th></tr>
          </thead>
          <tbody>
            <?php foreach ($pages as $pk => $meta): ?>
              <tr>
                <td>
                  <input type="hidden" name="page_key[]" value="<?= e($pk) ?>">
                  <strong><?= e($pk) ?></strong>
                </td>
                <td><textarea name="page_title[]" rows="2" style="width:220px;border:1px solid var(--line);border-radius:8px;padding:0.4rem"><?= e($meta['title'] ?? '') ?></textarea></td>
                <td><textarea name="page_description[]" rows="3" style="width:280px;border:1px solid var(--line);border-radius:8px;padding:0.4rem"><?= e($meta['description'] ?? '') ?></textarea></td>
                <td><textarea name="page_keywords[]" rows="2" style="width:200px;border:1px solid var(--line);border-radius:8px;padding:0.4rem"><?= e($meta['keywords'] ?? '') ?></textarea></td>
                <td><input name="page_og_image[]" value="<?= e($meta['og_image'] ?? '') ?>" style="width:160px;border:1px solid var(--line);border-radius:8px;padding:0.4rem"></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="form-actions">
    <button type="submit" class="btn btn--primary"><i class="fa-solid fa-floppy-disk"></i> Save SEO</button>
  </div>
</form>

<?php require dirname(__DIR__, 2) . '/includes/layout-footer.php'; ?>
