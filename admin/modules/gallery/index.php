<?php
require dirname(__DIR__, 2) . '/bootstrap.php';
Auth::requireLogin();

$page_title = 'Gallery';
$active_module = 'gallery';
$gallery = ContentStore::get('gallery', []);

function gallery_src_admin(string $img): string
{
    if ($img === '') return '';
    if (str_contains($img, '/')) {
        return site_url($img);
    }
    return site_url('assets/images/projects/' . $img);
}

if (is_post()) {
    csrf_verify();
    $action = post_string('action');

    if ($action === 'delete') {
        $idx = (int) post_string('index', '-1');
        if (isset($gallery[$idx])) {
            array_splice($gallery, $idx, 1);
            ContentStore::put('gallery', array_values($gallery));
            activity_log((int) ($_SESSION['admin_user_id'] ?? 0), 'gallery.delete', (string) $idx);
            flash('success', 'Gallery item deleted.');
        }
        redirect(admin_url('modules/gallery/index.php'));
    }

    if ($action === 'save') {
        $titles = post_array('title');
        $cats = post_array('cat');
        $labels = post_array('label');
        $imgs = post_array('img');
        $new = [];
        foreach ($titles as $i => $title) {
            $title = trim((string) $title);
            $img = trim((string) ($imgs[$i] ?? ''));
            if ($title === '' && $img === '') {
                continue;
            }
            $new[] = [
                'title' => $title !== '' ? $title : 'Untitled',
                'cat'   => trim((string) ($cats[$i] ?? 'aluminium')),
                'label' => trim((string) ($labels[$i] ?? '')),
                'img'   => $img,
            ];
        }

        /* Replace image for a row if uploaded */
        foreach ($new as $i => &$row) {
            $key = 'replace_file_' . $i;
            if (!empty($_FILES[$key]['name'])) {
                try {
                    $up = Uploader::handle($_FILES[$key], 'gallery', 'image');
                    if ($up) {
                        $row['img'] = $up;
                    }
                } catch (Throwable $ex) {
                    flash('error', $ex->getMessage());
                    redirect(admin_url('modules/gallery/index.php'));
                }
            }
        }
        unset($row);

        $addTitle = post_string('add_title');
        $addImg = '';
        try {
            if (!empty($_FILES['add_file']['name'])) {
                $up = Uploader::handle($_FILES['add_file'], 'gallery', 'image');
                if ($up) {
                    $addImg = $up;
                }
            }
        } catch (Throwable $ex) {
            flash('error', $ex->getMessage());
            redirect(admin_url('modules/gallery/index.php'));
        }

        if ($addTitle !== '' || $addImg !== '') {
            if ($addImg === '') {
                flash('error', 'Please upload an image for the new gallery item.');
                redirect(admin_url('modules/gallery/index.php'));
            }
            $new[] = [
                'title' => $addTitle !== '' ? $addTitle : 'Untitled',
                'cat'   => post_string('add_cat', 'aluminium'),
                'label' => post_string('add_label', 'Aluminium'),
                'img'   => $addImg,
            ];
        }

        ContentStore::put('gallery', $new);
        activity_log((int) ($_SESSION['admin_user_id'] ?? 0), 'gallery.update', count($new) . ' items');
        flash('success', 'Gallery saved.');
        redirect(admin_url('modules/gallery/index.php'));
    }
}

require dirname(__DIR__, 2) . '/includes/layout-header.php';
?>

<form method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <input type="hidden" name="action" value="save">

  <div class="panel">
    <div class="panel__head"><h2>Add new gallery image</h2></div>
    <div class="panel__body form-grid">
      <div class="field"><label>Title</label><input name="add_title" placeholder="Aluminium Sliding Doors"></div>
      <div class="field"><label>Category</label>
        <select name="add_cat">
          <?php foreach (['aluminium','upvc','railing','skylights','residential','commercial'] as $c): ?>
            <option value="<?= e($c) ?>"><?= e($c) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field"><label>Label</label><input name="add_label" value="Aluminium"></div>
      <div class="field full">
        <label>Upload image</label>
        <?php admin_upload_field([
            'name' => 'add_img_unused',
            'file_name' => 'add_file',
            'label' => 'Choose gallery image',
            'value' => '',
            'kind' => 'image',
        ]); ?>
      </div>
    </div>
  </div>

  <div class="panel">
    <div class="panel__head"><h2>Gallery items (<?= count($gallery) ?>)</h2></div>
    <div class="panel__body" style="padding:0">
      <?php if (!$gallery): ?>
        <div class="empty">No gallery items yet. Upload above and save.</div>
      <?php else: ?>
        <div class="table-wrap">
          <table class="data">
            <thead>
              <tr><th>Preview</th><th>Title</th><th>Category</th><th>Label</th><th>Replace image</th><th></th></tr>
            </thead>
            <tbody>
              <?php foreach ($gallery as $i => $item):
                $src = gallery_src_admin((string) ($item['img'] ?? ''));
              ?>
                <tr>
                  <td>
                    <?php if ($src): ?>
                      <img class="thumb" src="<?= e($src) ?>" alt="" style="width:72px;height:54px">
                    <?php endif; ?>
                    <input type="hidden" name="img[]" value="<?= e($item['img'] ?? '') ?>">
                  </td>
                  <td><input name="title[]" value="<?= e($item['title'] ?? '') ?>" style="width:100%;border:1px solid var(--line);border-radius:8px;padding:0.45rem 0.6rem"></td>
                  <td><input name="cat[]" value="<?= e($item['cat'] ?? '') ?>" style="width:110px;border:1px solid var(--line);border-radius:8px;padding:0.45rem 0.6rem"></td>
                  <td><input name="label[]" value="<?= e($item['label'] ?? '') ?>" style="width:110px;border:1px solid var(--line);border-radius:8px;padding:0.45rem 0.6rem"></td>
                  <td>
                    <input type="file" name="replace_file_<?= (int) $i ?>" accept="image/*" style="font-size:0.8rem;max-width:180px">
                  </td>
                  <td>
                    <button type="button" class="btn btn--danger btn--sm" onclick="if(confirm('Delete this item?')){document.getElementById('del-<?= (int)$i ?>').submit();}">Delete</button>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="form-actions">
    <button type="submit" class="btn btn--primary"><i class="fa-solid fa-floppy-disk"></i> Save gallery</button>
  </div>
</form>

<?php foreach ($gallery as $i => $item): ?>
  <form id="del-<?= (int)$i ?>" method="post" style="display:none">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="index" value="<?= (int)$i ?>">
  </form>
<?php endforeach; ?>

<?php require dirname(__DIR__, 2) . '/includes/layout-footer.php'; ?>
