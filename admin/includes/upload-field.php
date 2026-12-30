<?php
/**
 * Reusable upload field with live preview — no path typing needed for clients.
 *
 * @param array{
 *   name: string,
 *   file_name: string,
 *   label?: string,
 *   value?: string,
 *   kind?: 'image'|'video',
 *   hint?: string,
 *   accept?: string
 * } $opts
 */
function admin_upload_field(array $opts): void
{
    $name = $opts['name'];
    $fileName = $opts['file_name'];
    $label = $opts['label'] ?? 'Upload';
    $value = (string) ($opts['value'] ?? '');
    $kind = $opts['kind'] ?? 'image';
    $hint = $opts['hint'] ?? ($kind === 'video'
        ? 'Click to choose a video (mp4 / webm). Preview shows instantly.'
        : 'Click to choose an image. Preview shows instantly.');
    $accept = $opts['accept'] ?? ($kind === 'video' ? 'video/mp4,video/webm,video/quicktime' : 'image/*');
    $url = $value !== '' ? site_url($value) : '';
    $uid = 'upl_' . preg_replace('/[^a-z0-9_]/i', '_', $name) . '_' . substr(md5($fileName . $name), 0, 6);
    ?>
    <div class="upload-box" data-upload-box data-kind="<?= e($kind) ?>">
      <div class="upload-box__preview" data-upload-preview>
        <?php if ($kind === 'video'): ?>
          <?php if ($url !== ''): ?>
            <video src="<?= e($url) ?>" controls muted playsinline preload="metadata"></video>
          <?php else: ?>
            <div class="upload-box__empty">
              <i class="fa-solid fa-video" aria-hidden="true"></i>
              <span>No video yet</span>
            </div>
          <?php endif; ?>
        <?php else: ?>
          <?php if ($url !== ''): ?>
            <img src="<?= e($url) ?>" alt="Preview">
          <?php else: ?>
            <div class="upload-box__empty">
              <i class="fa-solid fa-image" aria-hidden="true"></i>
              <span>No image yet</span>
            </div>
          <?php endif; ?>
        <?php endif; ?>
      </div>
      <div class="upload-box__actions">
        <label class="btn btn--primary btn--sm upload-box__btn" for="<?= e($uid) ?>">
          <i class="fa-solid fa-cloud-arrow-up" aria-hidden="true"></i>
          <?= e($label) ?>
        </label>
        <input
          type="file"
          id="<?= e($uid) ?>"
          name="<?= e($fileName) ?>"
          class="upload-box__input"
          accept="<?= e($accept) ?>"
          data-upload-input
          hidden
        >
        <input type="hidden" name="<?= e($name) ?>" value="<?= e($value) ?>" data-upload-path>
        <?php if ($value !== ''): ?>
          <button type="button" class="btn btn--ghost btn--sm" data-upload-clear>Remove</button>
        <?php else: ?>
          <button type="button" class="btn btn--ghost btn--sm" data-upload-clear hidden>Remove</button>
        <?php endif; ?>
      </div>
      <p class="field-hint" data-upload-name><?= $value !== '' ? 'Saved file ready' : e($hint) ?></p>
    </div>
    <?php
}
