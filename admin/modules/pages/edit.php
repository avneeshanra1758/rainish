<?php
require dirname(__DIR__, 2) . '/bootstrap.php';
Auth::requireLogin();

ContentStore::upgradePages();
$pages = ContentStore::get('pages', []);
$allDefaults = ContentStore::pageDefaults();

$key = preg_replace('/[^a-z0-9_-]/', '', strtolower((string) ($_GET['page'] ?? '')));
if ($key === '' || !isset($allDefaults[$key]) && !isset($pages[$key])) {
    flash('error', 'Page not found.');
    redirect(admin_url('modules/pages/index.php'));
}
if (!isset($pages[$key])) {
    $pages[$key] = $allDefaults[$key];
}

$data = array_replace_recursive($allDefaults[$key] ?? [], $pages[$key]);
$page_title = 'Edit: ' . ucfirst($key);
$active_module = 'pages';

if (is_post()) {
    csrf_verify();
    $updated = $data;

    $scalarKeys = [
        'hero_video', 'hero_poster', 'hero_fallback_image', 'hero_title', 'hero_sub',
        'hero_btn_primary', 'hero_btn_whatsapp', 'hero_btn_explore', 'hero_wa_message',
        'intro_eyebrow', 'intro_title', 'intro_lead', 'intro_body', 'intro_image',
        'intro_badge_title', 'intro_badge_text', 'intro_btn_primary', 'intro_btn_secondary',
        'products_eyebrow', 'products_title', 'products_sub',
        'aluminium_eyebrow', 'aluminium_title', 'aluminium_sub',
        'upvc_eyebrow', 'upvc_title', 'upvc_sub',
        'why_eyebrow', 'why_title',
        'apps_eyebrow', 'apps_title', 'apps_sub',
        'process_eyebrow', 'process_title',
        'gallery_eyebrow', 'gallery_title',
        'cta_eyebrow', 'cta_title', 'cta_text',
        'hero_eyebrow', 'hero_lead', 'hero_image',
        'section_title', 'section_lead', 'section_body', 'section_image',
        'values_eyebrow', 'values_title', 'closing_title', 'closing_body',
    ];
    foreach ($scalarKeys as $field) {
        if (isset($_POST[$field]) && is_string($_POST[$field])) {
            $updated[$field] = trim($_POST[$field]);
        }
    }

    if (isset($_POST['hero_pills'])) {
        $updated['hero_pills'] = lines_to_array((string) $_POST['hero_pills']);
    }
    if (isset($_POST['intro_points'])) {
        $updated['intro_points'] = lines_to_array((string) $_POST['intro_points']);
    }

    /* Trust items */
    if ($key === 'home') {
        $ti = post_array('trust_icon');
        $tt = post_array('trust_title');
        $tx = post_array('trust_text');
        $trust = [];
        foreach ($tt as $i => $title) {
            $title = trim((string) $title);
            if ($title === '') continue;
            $trust[] = [
                'icon' => trim((string) ($ti[$i] ?? 'fa-solid fa-check')),
                'title' => $title,
                'text' => trim((string) ($tx[$i] ?? '')),
            ];
        }
        $updated['trust_items'] = $trust;

        $wi = post_array('why_icon');
        $wt = post_array('why_item_title');
        $wx = post_array('why_text');
        $why = [];
        foreach ($wt as $i => $title) {
            $title = trim((string) $title);
            if ($title === '') continue;
            $why[] = [
                'icon' => trim((string) ($wi[$i] ?? 'fa-solid fa-check')),
                'title' => $title,
                'text' => trim((string) ($wx[$i] ?? '')),
            ];
        }
        $updated['why_items'] = $why;

        $ai = post_array('app_image');
        $al = post_array('app_label');
        $apps = [];
        foreach ($al as $i => $label) {
            $label = trim((string) $label);
            if ($label === '') continue;
            $apps[] = [
                'image' => trim((string) ($ai[$i] ?? '')),
                'label' => $label,
            ];
        }
        $updated['apps_items'] = $apps;

        $pn = post_array('process_num');
        $pt = post_array('process_step_title');
        $px = post_array('process_text');
        $steps = [];
        foreach ($pt as $i => $title) {
            $title = trim((string) $title);
            if ($title === '') continue;
            $steps[] = [
                'num' => trim((string) ($pn[$i] ?? '')),
                'title' => $title,
                'text' => trim((string) ($px[$i] ?? '')),
            ];
        }
        $updated['process_steps'] = $steps;
    }

    if ($key === 'about') {
        $vt = post_array('value_title');
        $vx = post_array('value_text');
        $vals = [];
        foreach ($vt as $i => $t) {
            $t = trim((string) $t);
            if ($t === '') continue;
            $vals[] = ['title' => $t, 'text' => trim((string) ($vx[$i] ?? ''))];
        }
        $updated['values'] = $vals;
    }

    try {
        if (!empty($_FILES['hero_video_file']['name'])) {
            $up = Uploader::handle($_FILES['hero_video_file'], 'videos', 'video');
            if ($up) $updated['hero_video'] = $up;
        }
        if (!empty($_FILES['hero_poster_file']['name'])) {
            $up = Uploader::handle($_FILES['hero_poster_file'], 'pages', 'image');
            if ($up) {
                $updated['hero_poster'] = $up;
                $updated['hero_fallback_image'] = $up;
            }
        }
        /* Keep fallback in sync with poster when only path changes */
        if (!empty($updated['hero_poster'])) {
            $updated['hero_fallback_image'] = $updated['hero_poster'];
        }
        if (!empty($_FILES['intro_image_file']['name'])) {
            $up = Uploader::handle($_FILES['intro_image_file'], 'pages', 'image');
            if ($up) $updated['intro_image'] = $up;
        }
        if (!empty($_FILES['hero_image_file']['name'])) {
            $up = Uploader::handle($_FILES['hero_image_file'], 'pages', 'image');
            if ($up) $updated['hero_image'] = $up;
        }
        if (!empty($_FILES['section_image_file']['name'])) {
            $up = Uploader::handle($_FILES['section_image_file'], 'pages', 'image');
            if ($up) $updated['section_image'] = $up;
        }
    } catch (Throwable $ex) {
        flash('error', $ex->getMessage());
        redirect(admin_url('modules/pages/edit.php?page=' . urlencode($key)));
    }

    $pages[$key] = $updated;
    ContentStore::put('pages', $pages);
    activity_log((int) ($_SESSION['admin_user_id'] ?? 0), 'pages.update', $key);
    flash('success', 'Page content saved.');
    redirect(admin_url('modules/pages/edit.php?page=' . urlencode($key)));
}

require dirname(__DIR__, 2) . '/includes/layout-header.php';

$d = $data;
?>

<form method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>

<?php if ($key === 'home'): ?>
<div data-tabs>
  <div class="tabs-bar">
    <button type="button" class="tab-btn is-active" data-tab="hero">Hero + Video</button>
    <button type="button" class="tab-btn" data-tab="trust">Trust bar</button>
    <button type="button" class="tab-btn" data-tab="intro">Intro</button>
    <button type="button" class="tab-btn" data-tab="products">Products</button>
    <button type="button" class="tab-btn" data-tab="why">Why us</button>
    <button type="button" class="tab-btn" data-tab="apps">Applications</button>
    <button type="button" class="tab-btn" data-tab="process">Process</button>
    <button type="button" class="tab-btn" data-tab="cta">CTA</button>
  </div>

  <div class="tab-panel is-active" data-tab-panel="hero">
    <div class="panel">
      <div class="panel__head"><h2>Hero section</h2></div>
      <div class="panel__body form-grid">
        <div class="field full">
          <label>Hero title (use &lt;br&gt; for line break)</label>
          <textarea name="hero_title" rows="2"><?= e($d['hero_title'] ?? '') ?></textarea>
        </div>
        <div class="field full">
          <label>Hero subtitle</label>
          <textarea name="hero_sub" rows="3"><?= e($d['hero_sub'] ?? '') ?></textarea>
        </div>
        <div class="field full">
          <label>Hero pills (one per line)</label>
          <textarea name="hero_pills" rows="3"><?= e(array_to_lines($d['hero_pills'] ?? [])) ?></textarea>
        </div>
        <div class="field"><label>Primary button</label><input name="hero_btn_primary" value="<?= e($d['hero_btn_primary'] ?? '') ?>"></div>
        <div class="field"><label>WhatsApp button</label><input name="hero_btn_whatsapp" value="<?= e($d['hero_btn_whatsapp'] ?? '') ?>"></div>
        <div class="field"><label>Explore button</label><input name="hero_btn_explore" value="<?= e($d['hero_btn_explore'] ?? '') ?>"></div>
        <div class="field full"><label>WhatsApp prefill message</label><input name="hero_wa_message" value="<?= e($d['hero_wa_message'] ?? '') ?>"></div>

        <div class="field full">
          <label>Hero video</label>
          <p class="field-hint" style="margin-top:0">Yahan se video upload karke <strong>Save page</strong> dabao — warna Images &amp; Videos me upload karke <strong>Set as homepage hero</strong> use karo.</p>
          <?php admin_upload_field([
              'name' => 'hero_video',
              'file_name' => 'hero_video_file',
              'label' => 'Upload hero video',
              'value' => $d['hero_video'] ?? '',
              'kind' => 'video',
          ]); ?>
        </div>
        <div class="field full">
          <label>Hero poster / fallback image</label>
          <?php admin_upload_field([
              'name' => 'hero_poster',
              'file_name' => 'hero_poster_file',
              'label' => 'Upload poster image',
              'value' => $d['hero_poster'] ?? ($d['hero_fallback_image'] ?? ''),
              'kind' => 'image',
          ]); ?>
          <input type="hidden" name="hero_fallback_image" value="<?= e($d['hero_fallback_image'] ?? $d['hero_poster'] ?? '') ?>">
        </div>
      </div>
    </div>
  </div>

  <div class="tab-panel" data-tab-panel="trust">
    <div class="panel">
      <div class="panel__head">
        <h2>Trust bar items</h2>
        <button type="button" class="btn btn--ghost btn--sm" data-repeater-add="#trustRepeater"><i class="fa-solid fa-plus"></i> Add</button>
      </div>
      <div class="panel__body" id="trustRepeater">
        <div class="repeater-row repeater-row--3" data-repeater-template style="display:none">
          <div class="field"><label>Icon</label><input name="trust_icon[]" value="fa-solid fa-check"></div>
          <div class="field"><label>Title</label><input name="trust_title[]" value=""></div>
          <div class="field"><label>Text</label><input name="trust_text[]" value=""></div>
          <button type="button" class="btn btn--ghost btn--sm" data-repeater-remove><i class="fa-solid fa-trash"></i></button>
        </div>
        <?php foreach (($d['trust_items'] ?? []) as $item): ?>
          <div class="repeater-row repeater-row--3">
            <div class="field"><label>Icon</label><input name="trust_icon[]" value="<?= e($item['icon'] ?? '') ?>"></div>
            <div class="field"><label>Title</label><input name="trust_title[]" value="<?= e($item['title'] ?? '') ?>"></div>
            <div class="field"><label>Text</label><input name="trust_text[]" value="<?= e($item['text'] ?? '') ?>"></div>
            <button type="button" class="btn btn--ghost btn--sm" data-repeater-remove><i class="fa-solid fa-trash"></i></button>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div class="tab-panel" data-tab-panel="intro">
    <div class="panel">
      <div class="panel__head"><h2>Intro / About block</h2></div>
      <div class="panel__body form-grid">
        <div class="field"><label>Eyebrow</label><input name="intro_eyebrow" value="<?= e($d['intro_eyebrow'] ?? '') ?>"></div>
        <div class="field"><label>Title</label><input name="intro_title" value="<?= e($d['intro_title'] ?? '') ?>"></div>
        <div class="field full"><label>Lead</label><textarea name="intro_lead" rows="3"><?= e($d['intro_lead'] ?? '') ?></textarea></div>
        <div class="field full"><label>Body</label><textarea name="intro_body" rows="4"><?= e($d['intro_body'] ?? '') ?></textarea></div>
        <div class="field full"><label>Bullet points (one per line)</label><textarea name="intro_points" rows="3"><?= e(array_to_lines($d['intro_points'] ?? [])) ?></textarea></div>
        <div class="field"><label>Primary button</label><input name="intro_btn_primary" value="<?= e($d['intro_btn_primary'] ?? '') ?>"></div>
        <div class="field"><label>Secondary button</label><input name="intro_btn_secondary" value="<?= e($d['intro_btn_secondary'] ?? '') ?>"></div>
        <div class="field"><label>Badge title</label><input name="intro_badge_title" value="<?= e($d['intro_badge_title'] ?? '') ?>"></div>
        <div class="field"><label>Badge text</label><input name="intro_badge_text" value="<?= e($d['intro_badge_text'] ?? '') ?>"></div>
        <div class="field full">
          <label>Intro image</label>
          <?php admin_upload_field([
              'name' => 'intro_image',
              'file_name' => 'intro_image_file',
              'label' => 'Upload image',
              'value' => $d['intro_image'] ?? '',
              'kind' => 'image',
          ]); ?>
        </div>
      </div>
    </div>
  </div>

  <div class="tab-panel" data-tab-panel="products">
    <div class="panel">
      <div class="panel__head"><h2>Product sections</h2></div>
      <div class="panel__body form-grid">
        <div class="field"><label>Products eyebrow</label><input name="products_eyebrow" value="<?= e($d['products_eyebrow'] ?? '') ?>"></div>
        <div class="field"><label>Products title</label><input name="products_title" value="<?= e($d['products_title'] ?? '') ?>"></div>
        <div class="field full"><label>Products subtitle</label><textarea name="products_sub" rows="2"><?= e($d['products_sub'] ?? '') ?></textarea></div>
        <div class="field"><label>Aluminium eyebrow</label><input name="aluminium_eyebrow" value="<?= e($d['aluminium_eyebrow'] ?? '') ?>"></div>
        <div class="field"><label>Aluminium title</label><input name="aluminium_title" value="<?= e($d['aluminium_title'] ?? '') ?>"></div>
        <div class="field full"><label>Aluminium subtitle</label><textarea name="aluminium_sub" rows="2"><?= e($d['aluminium_sub'] ?? '') ?></textarea></div>
        <div class="field"><label>uPVC eyebrow</label><input name="upvc_eyebrow" value="<?= e($d['upvc_eyebrow'] ?? '') ?>"></div>
        <div class="field"><label>uPVC title</label><input name="upvc_title" value="<?= e($d['upvc_title'] ?? '') ?>"></div>
        <div class="field full"><label>uPVC subtitle</label><textarea name="upvc_sub" rows="2"><?= e($d['upvc_sub'] ?? '') ?></textarea></div>
        <div class="field"><label>Gallery eyebrow</label><input name="gallery_eyebrow" value="<?= e($d['gallery_eyebrow'] ?? '') ?>"></div>
        <div class="field"><label>Gallery title</label><input name="gallery_title" value="<?= e($d['gallery_title'] ?? '') ?>"></div>
      </div>
    </div>
  </div>

  <div class="tab-panel" data-tab-panel="why">
    <div class="panel">
      <div class="panel__head">
        <h2>Why choose us</h2>
        <button type="button" class="btn btn--ghost btn--sm" data-repeater-add="#whyRepeater"><i class="fa-solid fa-plus"></i> Add</button>
      </div>
      <div class="panel__body form-grid" style="margin-bottom:1rem">
        <div class="field"><label>Eyebrow</label><input name="why_eyebrow" value="<?= e($d['why_eyebrow'] ?? '') ?>"></div>
        <div class="field"><label>Title</label><input name="why_title" value="<?= e($d['why_title'] ?? '') ?>"></div>
      </div>
      <div class="panel__body" id="whyRepeater" style="padding-top:0">
        <div class="repeater-row repeater-row--3" data-repeater-template style="display:none">
          <div class="field"><label>Icon</label><input name="why_icon[]" value="fa-solid fa-check"></div>
          <div class="field"><label>Title</label><input name="why_item_title[]" value=""></div>
          <div class="field"><label>Text</label><input name="why_text[]" value=""></div>
          <button type="button" class="btn btn--ghost btn--sm" data-repeater-remove><i class="fa-solid fa-trash"></i></button>
        </div>
        <?php foreach (($d['why_items'] ?? []) as $item): ?>
          <div class="repeater-row repeater-row--3">
            <div class="field"><label>Icon</label><input name="why_icon[]" value="<?= e($item['icon'] ?? '') ?>"></div>
            <div class="field"><label>Title</label><input name="why_item_title[]" value="<?= e($item['title'] ?? '') ?>"></div>
            <div class="field"><label>Text</label><input name="why_text[]" value="<?= e($item['text'] ?? '') ?>"></div>
            <button type="button" class="btn btn--ghost btn--sm" data-repeater-remove><i class="fa-solid fa-trash"></i></button>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div class="tab-panel" data-tab-panel="apps">
    <div class="panel">
      <div class="panel__head">
        <h2>Applications</h2>
        <button type="button" class="btn btn--ghost btn--sm" data-repeater-add="#appsRepeater"><i class="fa-solid fa-plus"></i> Add</button>
      </div>
      <div class="panel__body form-grid" style="margin-bottom:1rem">
        <div class="field"><label>Eyebrow</label><input name="apps_eyebrow" value="<?= e($d['apps_eyebrow'] ?? '') ?>"></div>
        <div class="field"><label>Title</label><input name="apps_title" value="<?= e($d['apps_title'] ?? '') ?>"></div>
        <div class="field full"><label>Subtitle</label><textarea name="apps_sub" rows="2"><?= e($d['apps_sub'] ?? '') ?></textarea></div>
      </div>
      <div class="panel__body" id="appsRepeater" style="padding-top:0">
        <div class="repeater-row" data-repeater-template style="display:none">
          <div class="field"><label>Image path</label><input name="app_image[]" value=""></div>
          <div class="field"><label>Label</label><input name="app_label[]" value=""></div>
          <button type="button" class="btn btn--ghost btn--sm" data-repeater-remove style="margin-top:1.6rem"><i class="fa-solid fa-trash"></i></button>
        </div>
        <?php foreach (($d['apps_items'] ?? []) as $item): ?>
          <div class="repeater-row">
            <div class="field"><label>Image path</label><input name="app_image[]" value="<?= e($item['image'] ?? '') ?>"></div>
            <div class="field"><label>Label</label><input name="app_label[]" value="<?= e($item['label'] ?? '') ?>"></div>
            <button type="button" class="btn btn--ghost btn--sm" data-repeater-remove style="margin-top:1.6rem"><i class="fa-solid fa-trash"></i></button>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div class="tab-panel" data-tab-panel="process">
    <div class="panel">
      <div class="panel__head">
        <h2>Process steps</h2>
        <button type="button" class="btn btn--ghost btn--sm" data-repeater-add="#processRepeater"><i class="fa-solid fa-plus"></i> Add</button>
      </div>
      <div class="panel__body form-grid" style="margin-bottom:1rem">
        <div class="field"><label>Eyebrow</label><input name="process_eyebrow" value="<?= e($d['process_eyebrow'] ?? '') ?>"></div>
        <div class="field"><label>Title</label><input name="process_title" value="<?= e($d['process_title'] ?? '') ?>"></div>
      </div>
      <div class="panel__body" id="processRepeater" style="padding-top:0">
        <div class="repeater-row repeater-row--3" data-repeater-template style="display:none">
          <div class="field"><label>Number</label><input name="process_num[]" value=""></div>
          <div class="field"><label>Title</label><input name="process_step_title[]" value=""></div>
          <div class="field"><label>Text</label><input name="process_text[]" value=""></div>
          <button type="button" class="btn btn--ghost btn--sm" data-repeater-remove><i class="fa-solid fa-trash"></i></button>
        </div>
        <?php foreach (($d['process_steps'] ?? []) as $item): ?>
          <div class="repeater-row repeater-row--3">
            <div class="field"><label>Number</label><input name="process_num[]" value="<?= e($item['num'] ?? '') ?>"></div>
            <div class="field"><label>Title</label><input name="process_step_title[]" value="<?= e($item['title'] ?? '') ?>"></div>
            <div class="field"><label>Text</label><input name="process_text[]" value="<?= e($item['text'] ?? '') ?>"></div>
            <button type="button" class="btn btn--ghost btn--sm" data-repeater-remove><i class="fa-solid fa-trash"></i></button>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div class="tab-panel" data-tab-panel="cta">
    <div class="panel">
      <div class="panel__head"><h2>Bottom CTA</h2></div>
      <div class="panel__body form-grid">
        <div class="field"><label>Eyebrow</label><input name="cta_eyebrow" value="<?= e($d['cta_eyebrow'] ?? '') ?>"></div>
        <div class="field"><label>Title</label><input name="cta_title" value="<?= e($d['cta_title'] ?? '') ?>"></div>
        <div class="field full"><label>Text</label><textarea name="cta_text" rows="3"><?= e($d['cta_text'] ?? '') ?></textarea></div>
      </div>
    </div>
  </div>
</div>

<?php elseif ($key === 'about'): ?>
  <div class="panel">
    <div class="panel__head"><h2>About hero</h2></div>
    <div class="panel__body form-grid">
      <div class="field"><label>Eyebrow</label><input name="hero_eyebrow" value="<?= e($d['hero_eyebrow'] ?? '') ?>"></div>
      <div class="field"><label>Title</label><input name="hero_title" value="<?= e($d['hero_title'] ?? '') ?>"></div>
      <div class="field full"><label>Lead</label><textarea name="hero_lead" rows="3"><?= e($d['hero_lead'] ?? '') ?></textarea></div>
      <div class="field full">
        <label>Hero image</label>
        <?php admin_upload_field([
            'name' => 'hero_image',
            'file_name' => 'hero_image_file',
            'label' => 'Upload hero image',
            'value' => $d['hero_image'] ?? '',
            'kind' => 'image',
        ]); ?>
      </div>
    </div>
  </div>
  <div class="panel">
    <div class="panel__head"><h2>Main section</h2></div>
    <div class="panel__body form-grid">
      <div class="field full"><label>Title</label><input name="section_title" value="<?= e($d['section_title'] ?? '') ?>"></div>
      <div class="field full"><label>Lead</label><textarea name="section_lead" rows="3"><?= e($d['section_lead'] ?? '') ?></textarea></div>
      <div class="field full field--ckeditor"><label>Body (CKEditor)</label><textarea name="section_body" data-ckeditor rows="8"><?= e($d['section_body'] ?? '') ?></textarea></div>
      <div class="field full">
        <label>Side image</label>
        <?php admin_upload_field([
            'name' => 'section_image',
            'file_name' => 'section_image_file',
            'label' => 'Upload side image',
            'value' => $d['section_image'] ?? '',
            'kind' => 'image',
        ]); ?>
      </div>
    </div>
  </div>
  <div class="panel">
    <div class="panel__head">
      <h2>What we offer</h2>
      <button type="button" class="btn btn--ghost btn--sm" data-repeater-add="#valuesRepeater"><i class="fa-solid fa-plus"></i> Add</button>
    </div>
    <div class="panel__body form-grid" style="margin-bottom:1rem">
      <div class="field"><label>Eyebrow</label><input name="values_eyebrow" value="<?= e($d['values_eyebrow'] ?? '') ?>"></div>
      <div class="field"><label>Title</label><input name="values_title" value="<?= e($d['values_title'] ?? '') ?>"></div>
    </div>
    <div class="panel__body" id="valuesRepeater" style="padding-top:0">
      <div class="repeater-row" data-repeater-template style="display:none">
        <div class="field"><label>Title</label><input name="value_title[]" value=""></div>
        <div class="field"><label>Text</label><input name="value_text[]" value=""></div>
        <button type="button" class="btn btn--ghost btn--sm" data-repeater-remove style="margin-top:1.6rem"><i class="fa-solid fa-trash"></i></button>
      </div>
      <?php foreach (($d['values'] ?? []) as $v): ?>
        <div class="repeater-row">
          <div class="field"><label>Title</label><input name="value_title[]" value="<?= e($v['title'] ?? '') ?>"></div>
          <div class="field"><label>Text</label><input name="value_text[]" value="<?= e($v['text'] ?? '') ?>"></div>
          <button type="button" class="btn btn--ghost btn--sm" data-repeater-remove style="margin-top:1.6rem"><i class="fa-solid fa-trash"></i></button>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="panel">
    <div class="panel__head"><h2>Closing</h2></div>
    <div class="panel__body form-grid">
      <div class="field full"><label>Title</label><input name="closing_title" value="<?= e($d['closing_title'] ?? '') ?>"></div>
      <div class="field full field--ckeditor"><label>Body (CKEditor)</label><textarea name="closing_body" data-ckeditor rows="6"><?= e($d['closing_body'] ?? '') ?></textarea></div>
    </div>
  </div>

<?php else: ?>
  <div class="panel">
    <div class="panel__head"><h2><?= e(ucfirst($key)) ?> content</h2></div>
    <div class="panel__body form-grid">
      <?php foreach ($d as $field => $value): ?>
        <?php if (is_array($value)) continue; ?>
        <div class="field full">
          <label><?= e(str_replace('_', ' ', $field)) ?></label>
          <?php if (strlen((string) $value) > 90): ?>
            <textarea name="<?= e($field) ?>" rows="4"><?= e((string) $value) ?></textarea>
          <?php else: ?>
            <input name="<?= e($field) ?>" value="<?= e((string) $value) ?>">
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
      <?php if ($key === 'projects'): ?>
        <div class="field full">
          <label>Hero image</label>
          <?php admin_upload_field([
              'name' => 'hero_image',
              'file_name' => 'hero_image_file',
              'label' => 'Upload hero image',
              'value' => $d['hero_image'] ?? '',
              'kind' => 'image',
          ]); ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
<?php endif; ?>

  <div class="form-actions">
    <button type="submit" class="btn btn--primary"><i class="fa-solid fa-floppy-disk"></i> Save page</button>
    <a class="btn btn--ghost" href="<?= e(admin_url('modules/pages/index.php')) ?>">Back</a>
    <a class="btn btn--ghost" href="<?= e(site_url($key === 'home' ? 'index.php' : ($key === 'projects' ? 'projects.php' : $key . '.php'))) ?>" target="_blank">Preview</a>
  </div>
</form>

<?php require dirname(__DIR__, 2) . '/includes/layout-footer.php'; ?>
