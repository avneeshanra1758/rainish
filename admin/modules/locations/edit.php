<?php
require dirname(__DIR__, 2) . '/bootstrap.php';
Auth::requireLogin();

$locations = ContentStore::get('locations', []);
$slug = isset($_GET['slug']) ? preg_replace('/[^a-z0-9-]/', '', strtolower((string) $_GET['slug'])) : '';
$index = null;
$loc = [
    'name' => '', 'slug' => '', 'city' => 'Ghaziabad', 'region' => 'ghaziabad',
    'type' => 'mixed', 'focus' => 'mixed', 'traits' => [], 'apps' => [],
    'related_locations' => [], 'card' => '', 'hero_image' => '',
];

foreach ($locations as $i => $row) {
    if (($row['slug'] ?? '') === $slug) {
        $index = $i;
        $loc = array_merge($loc, $row);
        break;
    }
}

$isEdit = $index !== null;
$page_title = $isEdit ? 'Edit Location' : 'Add Location';
$active_module = 'locations';

if (is_post()) {
    csrf_verify();
    $name = post_string('name');
    $newSlug = slugify(post_string('slug') !== '' ? post_string('slug') : $name);
    $oldSlug = post_string('old_slug');

    $item = [
        'name' => $name,
        'slug' => $newSlug,
        'city' => post_string('city', 'Ghaziabad'),
        'region' => post_string('region', 'ghaziabad'),
        'type' => post_string('type', 'mixed'),
        'focus' => post_string('focus', 'mixed'),
        'traits' => lines_to_array(post_string('traits')),
        'apps' => lines_to_array(post_string('apps')),
        'related_locations' => lines_to_array(post_string('related_locations')),
        'card' => post_string('card'),
        'hero_image' => post_string('hero_image'),
    ];

    try {
        if (!empty($_FILES['hero_image_file']['name'])) {
            $up = Uploader::handle($_FILES['hero_image_file'], 'locations', 'image');
            if ($up) {
                $item['hero_image'] = $up;
            }
        }
    } catch (Throwable $ex) {
        flash('error', $ex->getMessage());
        redirect(admin_url('modules/locations/edit.php' . ($oldSlug ? '?slug=' . urlencode($oldSlug) : '')));
    }

    if ($name === '' || $newSlug === '') {
        flash('error', 'Name and slug are required.');
        redirect(admin_url('modules/locations/edit.php' . ($oldSlug ? '?slug=' . urlencode($oldSlug) : '')));
    }

    if ($isEdit) {
        /* replace by old slug */
        foreach ($locations as $i => $row) {
            if (($row['slug'] ?? '') === $oldSlug) {
                $locations[$i] = $item;
                break;
            }
        }
    } else {
        $locations[] = $item;
    }

    ContentStore::put('locations', array_values($locations));
    activity_log((int) ($_SESSION['admin_user_id'] ?? 0), $isEdit ? 'location.update' : 'location.create', $newSlug);
    flash('success', $isEdit ? 'Location updated.' : 'Location created.');
    redirect(admin_url('modules/locations/edit.php?slug=' . urlencode($newSlug)));
}

require dirname(__DIR__, 2) . '/includes/layout-header.php';
?>

<form method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <input type="hidden" name="old_slug" value="<?= e($isEdit ? $slug : '') ?>">

  <div class="panel">
    <div class="panel__head"><h2>Location details</h2></div>
    <div class="panel__body form-grid">
      <div class="field"><label>Name</label><input name="name" id="locName" value="<?= e($loc['name']) ?>" required data-auto-slug="#locSlug"></div>
      <div class="field"><label>Slug <span class="field-hint" style="display:inline">(auto)</span></label><input name="slug" id="locSlug" value="<?= e($loc['slug']) ?>" placeholder="wave-city" <?= $isEdit ? 'data-slug-locked="1"' : '' ?>></div>
      <div class="field"><label>City</label><input name="city" value="<?= e($loc['city']) ?>"></div>
      <div class="field"><label>Region</label><input name="region" value="<?= e($loc['region']) ?>"></div>
      <div class="field"><label>Type</label><input name="type" value="<?= e($loc['type']) ?>" placeholder="villa / apartment / mixed"></div>
      <div class="field"><label>Focus</label><input name="focus" value="<?= e($loc['focus']) ?>" placeholder="aluminium-windows / upvc-windows / mixed"></div>
      <div class="field full"><label>Card summary</label><textarea name="card" rows="2"><?= e($loc['card']) ?></textarea></div>
      <div class="field full">
        <label>Hero image (optional)</label>
        <?php admin_upload_field([
            'name' => 'hero_image',
            'file_name' => 'hero_image_file',
            'label' => 'Upload location image',
            'value' => $loc['hero_image'] ?? '',
            'kind' => 'image',
        ]); ?>
      </div>
      <div class="field">
        <label>Traits (one per line)</label>
        <textarea name="traits" rows="5"><?= e(array_to_lines($loc['traits'] ?? [])) ?></textarea>
      </div>
      <div class="field">
        <label>Applications (one per line)</label>
        <textarea name="apps" rows="5"><?= e(array_to_lines($loc['apps'] ?? [])) ?></textarea>
      </div>
      <div class="field full">
        <label>Related location slugs (one per line)</label>
        <textarea name="related_locations" rows="4"><?= e(array_to_lines($loc['related_locations'] ?? [])) ?></textarea>
      </div>
    </div>
  </div>

  <div class="form-actions">
    <button type="submit" class="btn btn--primary"><i class="fa-solid fa-floppy-disk"></i> Save location</button>
    <a class="btn btn--ghost" href="<?= e(admin_url('modules/locations/index.php')) ?>">Back</a>
  </div>
</form>

<?php require dirname(__DIR__, 2) . '/includes/layout-footer.php'; ?>
