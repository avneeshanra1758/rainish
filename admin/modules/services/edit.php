<?php
require dirname(__DIR__, 2) . '/bootstrap.php';
Auth::requireLogin();

$services = ContentStore::get('services', []);
$slug = isset($_GET['slug']) ? preg_replace('/[^a-z0-9-]/', '', strtolower((string) $_GET['slug'])) : '';
$isEdit = $slug !== '' && isset($services[$slug]);
$svc = $isEdit ? $services[$slug] : [
    'name' => '', 'slug' => '', 'category' => 'aluminium', 'type' => 'window',
    'short' => '', 'long' => '', 'image' => '', 'icon' => 'fa-solid fa-window-maximize',
    'keywords' => '', 'cta' => '', 'features' => [], 'benefits' => [], 'applications' => [], 'faq' => [],
];

$page_title = $isEdit ? 'Edit Product' : 'Add Product';
$active_module = 'services';

if (is_post()) {
    csrf_verify();

    $name = post_string('name');
    $newSlug = slugify(post_string('slug') !== '' ? post_string('slug') : $name);
    $oldSlug = post_string('old_slug');

    if ($name === '' || $newSlug === '') {
        flash('error', 'Name and slug are required.');
        redirect(admin_url('modules/services/edit.php' . ($oldSlug ? '?slug=' . urlencode($oldSlug) : '')));
    }

    /* Image upload */
    $image = post_string('image');
    try {
        if (!empty($_FILES['image_file']['name'])) {
            $uploaded = Uploader::handle($_FILES['image_file'], 'services');
            if ($uploaded) {
                $image = $uploaded;
            }
        }
    } catch (Throwable $ex) {
        flash('error', $ex->getMessage());
        redirect(admin_url('modules/services/edit.php' . ($oldSlug ? '?slug=' . urlencode($oldSlug) : '')));
    }

    $faqQ = post_array('faq_q');
    $faqA = post_array('faq_a');
    $faq = [];
    foreach ($faqQ as $i => $q) {
        $q = trim((string) $q);
        $a = trim((string) ($faqA[$i] ?? ''));
        if ($q !== '' && $a !== '') {
            $faq[] = ['q' => $q, 'a' => $a];
        }
    }

    $item = [
        'name'         => $name,
        'slug'         => $newSlug,
        'category'     => post_string('category', 'aluminium'),
        'type'         => post_string('type', 'window'),
        'short'        => post_string('short'),
        'long'         => (string) ($_POST['long'] ?? ''),
        'image'        => $image,
        'icon'         => post_string('icon', 'fa-solid fa-window-maximize'),
        'keywords'     => post_string('keywords'),
        'cta'          => post_string('cta'),
        'features'     => lines_to_array(post_string('features')),
        'benefits'     => lines_to_array(post_string('benefits')),
        'applications' => lines_to_array(post_string('applications')),
        'faq'          => $faq,
    ];

    /* Preserve extra enrichment fields if editing */
    if ($isEdit && $oldSlug !== '' && isset($services[$oldSlug])) {
        foreach (['sections', 'highlights', 'process', 'specs'] as $extraKey) {
            if (isset($services[$oldSlug][$extraKey]) && !isset($item[$extraKey])) {
                $item[$extraKey] = $services[$oldSlug][$extraKey];
            }
        }
    }

    if ($oldSlug !== '' && $oldSlug !== $newSlug && isset($services[$oldSlug])) {
        unset($services[$oldSlug]);
        ServiceStub::remove($oldSlug);
    }

    $services[$newSlug] = $item;
    ContentStore::put('services', $services);
    ServiceStub::ensure($newSlug);
    activity_log((int) ($_SESSION['admin_user_id'] ?? 0), $isEdit ? 'service.update' : 'service.create', $newSlug);
    flash('success', $isEdit ? 'Product updated.' : 'Product created.');
    redirect(admin_url('modules/services/edit.php?slug=' . urlencode($newSlug)));
}

$faqRows = $svc['faq'] ?? [];
if (!$faqRows) {
    $faqRows = [['q' => '', 'a' => '']];
}

require dirname(__DIR__, 2) . '/includes/layout-header.php';
?>

<form method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <input type="hidden" name="old_slug" value="<?= e($isEdit ? $slug : '') ?>">

  <div class="panel">
    <div class="panel__head">
      <h2>Basic info</h2>
      <?php if ($isEdit): ?>
        <a class="btn btn--ghost btn--sm" href="<?= e(site_url('services/' . $slug . '.php')) ?>" target="_blank">View page</a>
      <?php endif; ?>
    </div>
    <div class="panel__body form-grid">
      <div class="field"><label>Name</label><input name="name" id="svcName" value="<?= e($svc['name'] ?? '') ?>" required data-auto-slug="#svcSlug" data-auto-cta="#svcCta" data-auto-keywords="#svcKeywords"></div>
      <div class="field">
        <label>Slug <span class="field-hint" style="display:inline">(auto from name)</span></label>
        <input name="slug" id="svcSlug" value="<?= e($svc['slug'] ?? $slug) ?>" placeholder="aluminium-sliding-doors" <?= $isEdit ? 'data-slug-locked="1"' : '' ?>>
        <p class="field-hint">URL: /services/your-slug.php — edit manually to lock</p>
      </div>
      <div class="field">
        <label>Category</label>
        <select name="category">
          <?php foreach (['aluminium','upvc-windows','upvc-doors','service','railing','skylights'] as $cat): ?>
            <option value="<?= e($cat) ?>" <?= ($svc['category'] ?? '') === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label>Type</label>
        <select name="type">
          <?php foreach (['window','door','railing','skylight','service','solution'] as $type): ?>
            <option value="<?= e($type) ?>" <?= ($svc['type'] ?? '') === $type ? 'selected' : '' ?>><?= e($type) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field"><label>Icon (Font Awesome class)</label><input name="icon" value="<?= e($svc['icon'] ?? '') ?>"></div>
      <div class="field"><label>CTA button text</label><input name="cta" id="svcCta" value="<?= e($svc['cta'] ?? '') ?>"></div>
      <div class="field full"><label>Short description</label><textarea name="short" rows="3"><?= e($svc['short'] ?? '') ?></textarea></div>
      <div class="field full field--ckeditor">
        <label>Long description (CKEditor)</label>
        <textarea name="long" data-ckeditor><?= e($svc['long'] ?? '') ?></textarea>
      </div>
      <div class="field full"><label>SEO keywords</label><input name="keywords" id="svcKeywords" value="<?= e($svc['keywords'] ?? '') ?>"></div>
    </div>
  </div>

  <div class="panel">
    <div class="panel__head"><h2>Product image</h2></div>
    <div class="panel__body">
      <?php admin_upload_field([
          'name' => 'image',
          'file_name' => 'image_file',
          'label' => 'Upload image',
          'value' => $svc['image'] ?? '',
          'kind' => 'image',
      ]); ?>
    </div>
  </div>

  <div class="panel">
    <div class="panel__head"><h2>Features, benefits & applications</h2></div>
    <div class="panel__body form-grid">
      <div class="field">
        <label>Features (one per line)</label>
        <textarea name="features" rows="6"><?= e(array_to_lines($svc['features'] ?? [])) ?></textarea>
      </div>
      <div class="field">
        <label>Benefits (one per line)</label>
        <textarea name="benefits" rows="6"><?= e(array_to_lines($svc['benefits'] ?? [])) ?></textarea>
      </div>
      <div class="field full">
        <label>Applications (one per line)</label>
        <textarea name="applications" rows="4"><?= e(array_to_lines($svc['applications'] ?? [])) ?></textarea>
      </div>
    </div>
  </div>

  <div class="panel">
    <div class="panel__head">
      <h2>FAQ</h2>
      <button type="button" class="btn btn--ghost btn--sm" data-repeater-add="#faqRepeater"><i class="fa-solid fa-plus"></i> Add FAQ</button>
    </div>
    <div class="panel__body" id="faqRepeater">
      <div class="repeater-row" data-repeater-template style="display:none">
        <div class="field"><label>Question</label><input name="faq_q[]" value=""></div>
        <div class="field"><label>Answer</label><textarea name="faq_a[]" rows="2"></textarea></div>
        <button type="button" class="btn btn--ghost btn--sm" data-repeater-remove style="margin-top:1.6rem"><i class="fa-solid fa-trash"></i></button>
      </div>
      <?php foreach ($faqRows as $row): ?>
        <div class="repeater-row">
          <div class="field"><label>Question</label><input name="faq_q[]" value="<?= e($row['q'] ?? '') ?>"></div>
          <div class="field"><label>Answer</label><textarea name="faq_a[]" rows="2"><?= e($row['a'] ?? '') ?></textarea></div>
          <button type="button" class="btn btn--ghost btn--sm" data-repeater-remove style="margin-top:1.6rem"><i class="fa-solid fa-trash"></i></button>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="form-actions">
    <button type="submit" class="btn btn--primary"><i class="fa-solid fa-floppy-disk"></i> Save product</button>
    <a class="btn btn--ghost" href="<?= e(admin_url('modules/services/index.php')) ?>">Back to list</a>
  </div>
</form>

<?php require dirname(__DIR__, 2) . '/includes/layout-footer.php'; ?>
