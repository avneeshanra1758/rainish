<?php
require dirname(__DIR__, 2) . '/bootstrap.php';
Auth::requireLogin();

$page_title = 'Homepage Products (6)';
$active_module = 'featured';

$services = ContentStore::get('services', []);
$featured = ContentStore::get('featured', []);
$selected = $featured['home'] ?? [];

if (!is_array($selected) || !$selected) {
    $selected = [];
    foreach ($services as $slug => $svc) {
        if (($svc['category'] ?? '') === 'aluminium') {
            $selected[] = $slug;
        }
        if (count($selected) >= 6) {
            break;
        }
    }
}

if (is_post()) {
    csrf_verify();
    $picks = post_array('featured');
    $ordered = [];
    foreach ($picks as $slug) {
        $slug = preg_replace('/[^a-z0-9-]/', '', strtolower((string) $slug)) ?? '';
        if ($slug !== '' && isset($services[$slug]) && !in_array($slug, $ordered, true)) {
            $ordered[] = $slug;
        }
        if (count($ordered) >= 6) {
            break;
        }
    }

    if (count($ordered) < 1) {
        flash('error', 'Select at least 1 product (max 6).');
        redirect(admin_url('modules/services/featured.php'));
    }

    ContentStore::put('featured', ['home' => $ordered]);
    activity_log((int) ($_SESSION['admin_user_id'] ?? 0), 'featured.update', implode(',', $ordered));
    flash('success', count($ordered) . ' products set for homepage.');
    redirect(admin_url('modules/services/featured.php'));
}

$selectedMap = array_flip($selected);
$imageUrls = [];
foreach ($services as $slug => $svc) {
    $img = (string) ($svc['image'] ?? '');
    $imageUrls[$slug] = $img !== '' ? site_url($img) : '';
}

require dirname(__DIR__, 2) . '/includes/layout-header.php';
?>

<div class="alert alert--info">
  <i class="fa-solid fa-house"></i>
  <span>Homepage pe <strong>maximum 6 products</strong> dikhenge. Dropdown se choose karo, ya neeche list se tick karo.</span>
</div>

<form method="post" id="featuredForm">
  <?= csrf_field() ?>

  <div class="panel">
    <div class="panel__head">
      <h2>Homepage slots <span id="pickCount" class="badge badge--aluminium"><?= min(6, count($selected)) ?> / 6</span></h2>
      <div class="panel__actions">
        <a class="btn btn--ghost btn--sm" href="<?= e(admin_url('modules/services/index.php')) ?>">All products</a>
        <a class="btn btn--ghost btn--sm" href="<?= e(site_url('index.php')) ?>#aluminium" target="_blank">Preview site</a>
      </div>
    </div>
    <div class="panel__body">
      <div class="featured-slots" id="featuredSlots">
        <?php for ($i = 0; $i < 6; $i++):
          $slug = $selected[$i] ?? '';
          $svc = ($slug !== '' && isset($services[$slug])) ? $services[$slug] : null;
        ?>
          <div class="featured-slot" data-slot="<?= $i ?>">
            <span class="featured-slot__num"><?= $i + 1 ?></span>
            <select name="featured[]" class="featured-slot__select" data-featured-select>
              <option value="">— Empty slot —</option>
              <?php foreach ($services as $sSlug => $s): ?>
                <option value="<?= e($sSlug) ?>" <?= $slug === $sSlug ? 'selected' : '' ?>>
                  <?= e($s['name'] ?? $sSlug) ?> (<?= e($s['category'] ?? '') ?>)
                </option>
              <?php endforeach; ?>
            </select>
            <div class="featured-slot__preview" data-preview>
              <?php if ($svc && !empty($svc['image'])): ?>
                <img src="<?= e(site_url($svc['image'])) ?>" alt="">
              <?php else: ?>
                <div class="featured-slot__empty"><i class="fa-solid fa-box-open"></i></div>
              <?php endif; ?>
            </div>
          </div>
        <?php endfor; ?>
      </div>
    </div>
  </div>

  <div class="panel">
    <div class="panel__head">
      <h2>Quick pick</h2>
      <input type="search" class="search" id="featuredSearch" placeholder="Search products…" style="max-width:240px">
    </div>
    <div class="panel__body" style="padding:0">
      <div class="table-wrap">
        <table class="data" id="featuredPickTable">
          <thead>
            <tr>
              <th style="width:48px"></th>
              <th>Image</th>
              <th>Name</th>
              <th>Category</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($services as $slug => $svc): ?>
              <tr>
                <td>
                  <input type="checkbox" class="featured-quick" value="<?= e($slug) ?>"
                    <?= isset($selectedMap[$slug]) ? 'checked' : '' ?>>
                </td>
                <td>
                  <?php if (!empty($svc['image'])): ?>
                    <img class="thumb" src="<?= e(site_url($svc['image'])) ?>" alt="">
                  <?php endif; ?>
                </td>
                <td><strong><?= e($svc['name'] ?? $slug) ?></strong></td>
                <td><span class="badge badge--<?= e($svc['category'] ?? '') ?>"><?= e($svc['category'] ?? '') ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="form-actions">
    <button type="submit" class="btn btn--primary"><i class="fa-solid fa-floppy-disk"></i> Save homepage products</button>
  </div>
</form>

<script>
(function () {
  const imageMap = <?= json_encode($imageUrls, JSON_UNESCAPED_SLASHES) ?>;
  const selects = Array.from(document.querySelectorAll('[data-featured-select]'));
  const countEl = document.getElementById('pickCount');

  function selectedValues() {
    return selects.map((s) => s.value).filter(Boolean);
  }

  function updateCount() {
    if (countEl) countEl.textContent = selectedValues().length + ' / 6';
  }

  function setPreview(select) {
    const preview = select.closest('.featured-slot')?.querySelector('[data-preview]');
    if (!preview) return;
    const slug = select.value;
    const img = imageMap[slug] || '';
    preview.innerHTML = (slug && img)
      ? '<img src="' + img + '" alt="">'
      : '<div class="featured-slot__empty"><i class="fa-solid fa-box-open"></i></div>';
  }

  function syncQuickChecks() {
    const set = new Set(selectedValues());
    document.querySelectorAll('.featured-quick').forEach((cb) => {
      cb.checked = set.has(cb.value);
      cb.disabled = !cb.checked && set.size >= 6;
    });
    updateCount();
  }

  selects.forEach((sel) => {
    sel.addEventListener('change', () => {
      const val = sel.value;
      if (val) {
        selects.forEach((other) => {
          if (other !== sel && other.value === val) {
            other.value = '';
            setPreview(other);
          }
        });
      }
      setPreview(sel);
      syncQuickChecks();
    });
  });

  document.querySelectorAll('.featured-quick').forEach((cb) => {
    cb.addEventListener('change', () => {
      if (cb.checked) {
        if (selectedValues().includes(cb.value)) return;
        if (selectedValues().length >= 6) {
          cb.checked = false;
          alert('Maximum 6 products only.');
          return;
        }
        const empty = selects.find((s) => !s.value);
        if (empty) {
          empty.value = cb.value;
          setPreview(empty);
        }
      } else {
        selects.forEach((s) => {
          if (s.value === cb.value) {
            s.value = '';
            setPreview(s);
          }
        });
      }
      syncQuickChecks();
    });
  });

  const search = document.getElementById('featuredSearch');
  const table = document.getElementById('featuredPickTable');
  if (search && table) {
    search.addEventListener('input', () => {
      const q = search.value.toLowerCase().trim();
      table.querySelectorAll('tbody tr').forEach((row) => {
        row.style.display = !q || row.textContent.toLowerCase().includes(q) ? '' : 'none';
      });
    });
  }

  syncQuickChecks();
})();
</script>

<?php require dirname(__DIR__, 2) . '/includes/layout-footer.php'; ?>
