<?php
require dirname(__DIR__, 2) . '/bootstrap.php';
Auth::requireLogin();

$page_title = 'Images & Videos';
$active_module = 'media';

if (is_post()) {
    csrf_verify();
    $action = post_string('action', 'upload');

    if ($action === 'set_hero') {
        $path = post_string('path');
        $full = site_root() . '/' . ltrim(str_replace('\\', '/', $path), '/');
        if ($path === '' || !is_file($full)) {
            flash('error', 'Video file not found.');
            redirect(admin_url('modules/media/index.php'));
        }
        $pages = ContentStore::get('pages', []);
        if (!isset($pages['home']) || !is_array($pages['home'])) {
            $pages['home'] = ContentStore::pageDefaults('home');
        }
        $pages['home']['hero_video'] = $path;
        ContentStore::put('pages', $pages);
        activity_log((int) ($_SESSION['admin_user_id'] ?? 0), 'hero.video', $path);
        flash('success', 'Homepage hero video updated. Open the website to check.');
        redirect(admin_url('modules/media/index.php'));
    }

    try {
        $kind = post_string('kind', 'image');
        $subdir = post_string('subdir', $kind === 'video' ? 'videos' : 'general');
        if ($kind === 'video' && $subdir === 'general') {
            $subdir = 'videos';
        }
        $path = Uploader::handle($_FILES['file'] ?? [], $subdir, $kind);
        if ($path) {
            activity_log((int) ($_SESSION['admin_user_id'] ?? 0), 'media.upload', $path);
            if ($kind === 'video' && post_string('set_as_hero') === '1') {
                $pages = ContentStore::get('pages', []);
                if (!isset($pages['home']) || !is_array($pages['home'])) {
                    $pages['home'] = ContentStore::pageDefaults('home');
                }
                $pages['home']['hero_video'] = $path;
                ContentStore::put('pages', $pages);
                flash('success', 'Video uploaded and set as homepage hero.');
            } else {
                flash('success', 'File uploaded successfully.' . ($kind === 'video' ? ' Use “Set as hero” below to show it on homepage.' : ''));
            }
        } else {
            flash('error', 'Please choose a file to upload.');
        }
    } catch (Throwable $ex) {
        flash('error', $ex->getMessage());
    }
    redirect(admin_url('modules/media/index.php'));
}

$files = Uploader::listFiles();
$images = array_values(array_filter($files, fn($f) => !preg_match('/\.(mp4|webm|mov)$/i', $f['name'])));
$videos = array_values(array_filter($files, fn($f) => preg_match('/\.(mp4|webm|mov)$/i', $f['name'])));
$pages = ContentStore::get('pages', []);
$currentHero = $pages['home']['hero_video'] ?? '';

require dirname(__DIR__, 2) . '/includes/layout-header.php';
?>

<div class="panel">
  <div class="panel__head"><h2>Upload image or video</h2></div>
  <div class="panel__body">
    <form method="post" enctype="multipart/form-data" id="mediaUploadForm">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="upload">
      <div class="media-drop" id="mediaDrop">
        <p style="margin:0 0 0.75rem;font-weight:600">Drag & drop here, or choose a file</p>
        <p class="field-hint" style="margin:0 0 1rem">Hero video ke liye yahan upload karke neeche <strong>Set as homepage hero</strong> dabao — ya checkbox tick karke upload karo.</p>
        <div class="form-grid" style="text-align:left;max-width:520px;margin:0 auto">
          <div class="field">
            <label>Type</label>
            <select name="kind" id="mediaKind">
              <option value="image">Image</option>
              <option value="video" selected>Video</option>
            </select>
          </div>
          <div class="field">
            <label>Folder</label>
            <select name="subdir" id="mediaSubdir">
              <option value="videos">videos (recommended)</option>
              <option value="general">general</option>
              <option value="services">services</option>
              <option value="gallery">gallery</option>
              <option value="pages">pages</option>
            </select>
          </div>
          <div class="field full">
            <label class="btn btn--primary" for="mediaFileInput" style="display:inline-flex;cursor:pointer">
              <i class="fa-solid fa-folder-open"></i> Choose file
            </label>
            <input type="file" name="file" id="mediaFileInput" accept="image/*,video/mp4,video/webm,video/quicktime" required hidden>
          </div>
          <div class="field full">
            <label style="display:flex;align-items:center;gap:0.5rem;font-weight:600;cursor:pointer">
              <input type="checkbox" name="set_as_hero" value="1" checked>
              Set as homepage hero video (for video uploads)
            </label>
          </div>
        </div>
        <div class="media-drop__preview" id="mediaDropPreview"></div>
      </div>
      <div class="form-actions" style="border:0;padding-top:1rem;margin-top:0">
        <button type="submit" class="btn btn--primary"><i class="fa-solid fa-cloud-arrow-up"></i> Upload now</button>
        <a class="btn btn--ghost" href="<?= e(site_url('index.php')) ?>" target="_blank">View website</a>
      </div>
    </form>
  </div>
</div>

<?php if ($currentHero): ?>
<div class="alert alert--info">
  <i class="fa-solid fa-circle-info"></i>
  <span>Current homepage hero video: <code><?= e($currentHero) ?></code></span>
</div>
<?php endif; ?>

<div class="panel">
  <div class="panel__head"><h2>Videos (<?= count($videos) ?>)</h2></div>
  <div class="panel__body">
    <?php if (!$videos): ?>
      <div class="empty">No videos uploaded yet.</div>
    <?php else: ?>
      <div class="media-grid">
        <?php foreach ($videos as $f):
          $isHero = ($f['path'] === $currentHero);
        ?>
          <div class="media-card">
            <div class="media-card__thumb">
              <video src="<?= e(site_url($f['path'])) ?>" muted playsinline preload="metadata" controls></video>
            </div>
            <div class="media-card__meta">
              <?= e($f['name']) ?>
              <?php if ($isHero): ?>
                <div style="margin-top:0.35rem"><span class="badge badge--aluminium">Homepage hero</span></div>
              <?php else: ?>
                <form method="post" style="margin-top:0.45rem">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="set_hero">
                  <input type="hidden" name="path" value="<?= e($f['path']) ?>">
                  <button type="submit" class="btn btn--primary btn--sm">Set as homepage hero</button>
                </form>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<div class="panel">
  <div class="panel__head"><h2>Images (<?= count($images) ?>)</h2></div>
  <div class="panel__body">
    <?php if (!$images): ?>
      <div class="empty">No images uploaded yet.</div>
    <?php else: ?>
      <div class="media-grid">
        <?php foreach ($images as $f): ?>
          <div class="media-card">
            <div class="media-card__thumb">
              <img src="<?= e(site_url($f['path'])) ?>" alt="">
            </div>
            <div class="media-card__meta"><?= e($f['name']) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require dirname(__DIR__, 2) . '/includes/layout-footer.php'; ?>
