<?php
require dirname(__DIR__, 2) . '/bootstrap.php';
Auth::requireLogin();

$page_title = 'Phone, WhatsApp & Contact';
$active_module = 'settings';
$site = ContentStore::get('site', []);
$contact = ContentStore::get('contact', []);

/* Ensure defaults from PHP config if JSON thin */
if (empty($site['phones'])) {
    $fallback = require site_root() . '/config/site.php';
    $site = array_replace_recursive($fallback, $site);
}

if (is_post()) {
    csrf_verify();

    $site['company_name'] = post_string('company_name');
    $site['tagline'] = post_string('tagline');
    $site['short_desc'] = post_string('short_desc');
    $site['website_name'] = post_string('website_name', $site['company_name']);
    $site['base_url'] = rtrim(post_string('base_url'), '/');
    $site['email'] = post_string('email');

    /* Phones */
    [$p1display, $p1tel] = admin_normalize_phone(post_string('phone_primary'));
    [$p2display, $p2tel] = admin_normalize_phone(post_string('phone_secondary'));
    $site['phones'] = [
        'primary'   => $p1display !== '' ? $p1display : post_string('phone_primary'),
        'secondary' => $p2display !== '' ? $p2display : post_string('phone_secondary'),
    ];
    $site['phone_links'] = [
        'primary'   => $p1tel,
        'secondary' => $p2tel,
    ];

    /* WhatsApp — can be same as primary or different */
    $waRaw = post_string('whatsapp_number');
    if ($waRaw === '') {
        $waRaw = $site['phones']['primary'];
    }
    [, , $waNum, $waUrl] = admin_normalize_phone($waRaw, true);
    $waDisplay = post_string('whatsapp_display');
    if ($waDisplay === '' && $waNum !== '') {
        $waDisplay = substr($waNum, -10);
    }
    $site['whatsapp'] = [
        'number'  => $waNum,
        'display' => $waDisplay,
        'url'     => $waUrl,
    ];

    /* Address */
    $line1 = post_string('addr_line1');
    $line2 = post_string('addr_line2');
    $city = post_string('addr_city');
    $state = post_string('addr_state');
    $pin = post_string('addr_pincode');
    $full = post_string('addr_full');
    if ($full === '') {
        $full = trim(implode(', ', array_filter([$line1, $line2, $city, $state . ($pin !== '' ? '-' . $pin : '')])));
    }
    $mapsQuery = rawurlencode($full !== '' ? $full : ($line1 . ' ' . $city . ' ' . $pin));
    $mapsEmbed = post_string('maps_embed');
    $mapsLink = post_string('maps_link');
    if ($mapsEmbed === '' && $full !== '') {
        $mapsEmbed = 'https://www.google.com/maps?q=' . $mapsQuery . '&output=embed';
    }
    if ($mapsLink === '' && $full !== '') {
        $mapsLink = 'https://www.google.com/maps/search/?api=1&query=' . $mapsQuery;
    }

    $site['address'] = [
        'line1'      => $line1,
        'line2'      => $line2,
        'city'       => $city,
        'state'      => $state,
        'pincode'    => $pin,
        'full'       => $full,
        'maps_embed' => $mapsEmbed,
        'maps_link'  => $mapsLink,
    ];

    $site['geo'] = [
        'latitude'  => (float) post_string('geo_lat', (string) ($site['geo']['latitude'] ?? '0')),
        'longitude' => (float) post_string('geo_lng', (string) ($site['geo']['longitude'] ?? '0')),
    ];

    $site['business_hours'] = [
        'weekdays' => post_string('hours_weekdays'),
        'sunday'   => post_string('hours_sunday'),
    ];

    $site['social'] = [
        'facebook'  => post_string('social_facebook'),
        'instagram' => post_string('social_instagram'),
        'linkedin'  => post_string('social_linkedin'),
        'youtube'   => post_string('social_youtube'),
    ];

    $site['cta'] = [
        'primary'  => post_string('cta_primary', 'Get a Free Consultation'),
        'quote'    => post_string('cta_quote', 'Get a Free Quote'),
        'whatsapp' => post_string('cta_whatsapp', 'WhatsApp Us'),
        'call'     => post_string('cta_call', 'Call Now'),
        'expert'   => post_string('cta_expert', 'Talk to Our Expert'),
        'explore'  => post_string('cta_explore', 'Explore Products'),
    ];

    /* Logos */
    $site['logo'] = post_string('logo', $site['logo'] ?? '');
    $site['logo_light'] = post_string('logo_light', $site['logo_light'] ?? '');
    $site['favicon'] = post_string('favicon', $site['favicon'] ?? '');
    try {
        if (!empty($_FILES['logo_file']['name'])) {
            $up = Uploader::handle($_FILES['logo_file'], 'brand', 'image');
            if ($up) $site['logo'] = $up;
        }
        if (!empty($_FILES['logo_light_file']['name'])) {
            $up = Uploader::handle($_FILES['logo_light_file'], 'brand', 'image');
            if ($up) $site['logo_light'] = $up;
        }
        if (!empty($_FILES['favicon_file']['name'])) {
            $up = Uploader::handle($_FILES['favicon_file'], 'brand', 'image');
            if ($up) $site['favicon'] = $up;
        }
    } catch (Throwable $ex) {
        flash('error', $ex->getMessage());
        redirect(admin_url('modules/settings/index.php'));
    }

    if (empty($site['nav'])) {
        $fallback = require site_root() . '/config/site.php';
        $site['nav'] = $fallback['nav'] ?? [];
    }

    if (!isset($contact['form']) || !is_array($contact['form'])) {
        $contact['form'] = [];
    }
    $contact['form']['heading'] = post_string('form_heading', $contact['form']['heading'] ?? 'Send an Enquiry');
    $contact['form']['subheading'] = post_string('form_subheading', $contact['form']['subheading'] ?? '');
    $contact['form']['submit'] = post_string('form_submit', $contact['form']['submit'] ?? 'Submit Enquiry');
    $contact['form']['note'] = post_string('form_note', $contact['form']['note'] ?? '');
    $contact['form']['mailto'] = post_string('form_mailto', $site['email']);
    $contact['form']['interests'] = lines_to_array(post_string('form_interests'));
    if (empty($contact['form']['fields'])) {
        $contact['form']['fields'] = [
            'name' => 'Full Name', 'phone' => 'Phone Number', 'email' => 'Email Address',
            'city' => 'City', 'interest' => 'I am interested in', 'message' => 'Project Details',
        ];
    }
    $contact['map_title'] = post_string('map_title', $contact['map_title'] ?? '');

    ContentStore::put('site', $site);
    ContentStore::put('contact', $contact);
    activity_log((int) ($_SESSION['admin_user_id'] ?? 0), 'settings.update', 'phones/whatsapp/address');
    flash('success', 'Contact settings saved. Website pe turant update ho jayega.');
    redirect(admin_url('modules/settings/index.php'));
}

$waPreview = $site['whatsapp']['url'] ?? '';
$tab = preg_replace('/[^a-z]/', '', strtolower((string) ($_GET['tab'] ?? 'phones'))) ?: 'phones';

require dirname(__DIR__, 2) . '/includes/layout-header.php';
?>

<div class="alert alert--info">
  <i class="fa-solid fa-circle-info"></i>
  <span>
    Yahan se <strong>Phone</strong>, <strong>WhatsApp</strong>, <strong>Address</strong> change karo —
    header, footer, floating WhatsApp button, contact page sab auto update ho jayenge.
  </span>
</div>

<form method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>

  <div data-tabs>
    <div class="tabs-bar">
      <button type="button" class="tab-btn <?= $tab === 'phones' ? 'is-active' : '' ?>" data-tab="phones">Phone & WhatsApp</button>
      <button type="button" class="tab-btn <?= $tab === 'address' ? 'is-active' : '' ?>" data-tab="address">Address / Location</button>
      <button type="button" class="tab-btn <?= $tab === 'company' ? 'is-active' : '' ?>" data-tab="company">Company & Logo</button>
      <button type="button" class="tab-btn <?= $tab === 'social' ? 'is-active' : '' ?>" data-tab="social">Social & CTA</button>
      <button type="button" class="tab-btn <?= $tab === 'form' ? 'is-active' : '' ?>" data-tab="form">Contact Form</button>
    </div>

    <!-- PHONES -->
    <div class="tab-panel <?= $tab === 'phones' ? 'is-active' : '' ?>" data-tab-panel="phones">
      <div class="panel">
        <div class="panel__head"><h2>Call numbers (website pe dikhenge)</h2></div>
        <div class="panel__body form-grid">
          <div class="field">
            <label>Primary phone (main number)</label>
            <input name="phone_primary" value="<?= e($site['phones']['primary'] ?? '') ?>" placeholder="8439435637" inputmode="numeric">
            <p class="field-hint">Header, footer, Call buttons — 10 digit number likho</p>
          </div>
          <div class="field">
            <label>Secondary phone</label>
            <input name="phone_secondary" value="<?= e($site['phones']['secondary'] ?? '') ?>" placeholder="7011213524" inputmode="numeric">
            <p class="field-hint">Doosra number (optional)</p>
          </div>
        </div>
      </div>

      <div class="panel">
        <div class="panel__head"><h2>WhatsApp number</h2></div>
        <div class="panel__body form-grid">
          <div class="field">
            <label>WhatsApp number</label>
            <input name="whatsapp_number" id="waNumber" value="<?= e(isset($site['whatsapp']['number']) ? substr((string) $site['whatsapp']['number'], -10) : '') ?>" placeholder="8439435637" inputmode="numeric">
            <p class="field-hint">Floating WhatsApp button + saare WhatsApp links isi number pe jayenge</p>
          </div>
          <div class="field">
            <label>WhatsApp display text</label>
            <input name="whatsapp_display" value="<?= e($site['whatsapp']['display'] ?? '') ?>" placeholder="8439435637">
          </div>
          <div class="field full">
            <label>Email</label>
            <input type="email" name="email" value="<?= e($site['email'] ?? '') ?>" placeholder="info@rainish.in">
          </div>
          <?php if ($waPreview): ?>
            <div class="field full">
              <a class="btn btn--primary" href="<?= e($waPreview) ?>" target="_blank" rel="noopener">
                <i class="fa-brands fa-whatsapp"></i> Test WhatsApp link
              </a>
              <p class="field-hint" style="margin-top:0.5rem">Current link: <code><?= e($waPreview) ?></code></p>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- ADDRESS -->
    <div class="tab-panel <?= $tab === 'address' ? 'is-active' : '' ?>" data-tab-panel="address">
      <div class="panel">
        <div class="panel__head"><h2>Office / showroom address</h2></div>
        <div class="panel__body form-grid">
          <div class="field"><label>Address line 1</label><input name="addr_line1" value="<?= e($site['address']['line1'] ?? '') ?>"></div>
          <div class="field"><label>Address line 2</label><input name="addr_line2" value="<?= e($site['address']['line2'] ?? '') ?>"></div>
          <div class="field"><label>City</label><input name="addr_city" value="<?= e($site['address']['city'] ?? '') ?>"></div>
          <div class="field"><label>State</label><input name="addr_state" value="<?= e($site['address']['state'] ?? '') ?>"></div>
          <div class="field"><label>Pincode</label><input name="addr_pincode" value="<?= e($site['address']['pincode'] ?? '') ?>"></div>
          <div class="field full"><label>Full address (footer / contact)</label><input name="addr_full" value="<?= e($site['address']['full'] ?? '') ?>"></div>
          <div class="field"><label>Weekday hours</label><input name="hours_weekdays" value="<?= e($site['business_hours']['weekdays'] ?? '') ?>"></div>
          <div class="field"><label>Sunday hours</label><input name="hours_sunday" value="<?= e($site['business_hours']['sunday'] ?? '') ?>"></div>
          <div class="field"><label>Latitude</label><input name="geo_lat" value="<?= e((string) ($site['geo']['latitude'] ?? '')) ?>"></div>
          <div class="field"><label>Longitude</label><input name="geo_lng" value="<?= e((string) ($site['geo']['longitude'] ?? '')) ?>"></div>
          <div class="field full"><label>Google Maps embed URL</label><input name="maps_embed" value="<?= e($site['address']['maps_embed'] ?? '') ?>"><p class="field-hint">Blank chhodo to address se auto ban jayega</p></div>
          <div class="field full"><label>Google Maps link</label><input name="maps_link" value="<?= e($site['address']['maps_link'] ?? '') ?>"></div>
          <div class="field full"><label>Contact page map title</label><input name="map_title" value="<?= e($contact['map_title'] ?? '') ?>"></div>
        </div>
      </div>
    </div>

    <!-- COMPANY -->
    <div class="tab-panel <?= $tab === 'company' ? 'is-active' : '' ?>" data-tab-panel="company">
      <div class="panel">
        <div class="panel__head"><h2>Company details</h2></div>
        <div class="panel__body form-grid">
          <div class="field"><label>Company name</label><input name="company_name" value="<?= e($site['company_name'] ?? '') ?>" required></div>
          <div class="field"><label>Website name</label><input name="website_name" value="<?= e($site['website_name'] ?? '') ?>"></div>
          <div class="field full"><label>Tagline</label><input name="tagline" value="<?= e($site['tagline'] ?? '') ?>"></div>
          <div class="field full"><label>Short description</label><textarea name="short_desc" rows="3"><?= e($site['short_desc'] ?? '') ?></textarea></div>
          <div class="field full"><label>Live website URL (optional)</label><input name="base_url" value="<?= e($site['base_url'] ?? '') ?>" placeholder="https://www.rainish.in"></div>
        </div>
      </div>
      <div class="panel">
        <div class="panel__head"><h2>Logo & favicon</h2></div>
        <div class="panel__body form-grid">
          <div class="field full">
            <label>Main logo</label>
            <?php admin_upload_field(['name'=>'logo','file_name'=>'logo_file','label'=>'Upload logo','value'=>$site['logo']??'','kind'=>'image']); ?>
          </div>
          <div class="field full">
            <label>Light logo (dark backgrounds)</label>
            <?php admin_upload_field(['name'=>'logo_light','file_name'=>'logo_light_file','label'=>'Upload light logo','value'=>$site['logo_light']??'','kind'=>'image']); ?>
          </div>
          <div class="field full">
            <label>Favicon</label>
            <?php admin_upload_field(['name'=>'favicon','file_name'=>'favicon_file','label'=>'Upload favicon','value'=>$site['favicon']??'','kind'=>'image']); ?>
          </div>
        </div>
      </div>
    </div>

    <!-- SOCIAL -->
    <div class="tab-panel <?= $tab === 'social' ? 'is-active' : '' ?>" data-tab-panel="social">
      <div class="panel">
        <div class="panel__head"><h2>Social media links</h2></div>
        <div class="panel__body form-grid">
          <div class="field"><label>Facebook</label><input name="social_facebook" value="<?= e($site['social']['facebook'] ?? '') ?>"></div>
          <div class="field"><label>Instagram</label><input name="social_instagram" value="<?= e($site['social']['instagram'] ?? '') ?>"></div>
          <div class="field"><label>LinkedIn</label><input name="social_linkedin" value="<?= e($site['social']['linkedin'] ?? '') ?>"></div>
          <div class="field"><label>YouTube</label><input name="social_youtube" value="<?= e($site['social']['youtube'] ?? '') ?>"></div>
        </div>
      </div>
      <div class="panel">
        <div class="panel__head"><h2>Button texts (CTA)</h2></div>
        <div class="panel__body form-grid">
          <div class="field"><label>Primary CTA</label><input name="cta_primary" value="<?= e($site['cta']['primary'] ?? '') ?>"></div>
          <div class="field"><label>Quote CTA</label><input name="cta_quote" value="<?= e($site['cta']['quote'] ?? '') ?>"></div>
          <div class="field"><label>WhatsApp button text</label><input name="cta_whatsapp" value="<?= e($site['cta']['whatsapp'] ?? '') ?>"></div>
          <div class="field"><label>Call button text</label><input name="cta_call" value="<?= e($site['cta']['call'] ?? '') ?>"></div>
          <div class="field"><label>Expert CTA</label><input name="cta_expert" value="<?= e($site['cta']['expert'] ?? '') ?>"></div>
          <div class="field"><label>Explore CTA</label><input name="cta_explore" value="<?= e($site['cta']['explore'] ?? '') ?>"></div>
        </div>
      </div>
    </div>

    <!-- FORM -->
    <div class="tab-panel <?= $tab === 'form' ? 'is-active' : '' ?>" data-tab-panel="form">
      <div class="panel">
        <div class="panel__head"><h2>Contact form text</h2></div>
        <div class="panel__body form-grid">
          <div class="field"><label>Form heading</label><input name="form_heading" value="<?= e($contact['form']['heading'] ?? '') ?>"></div>
          <div class="field"><label>Submit button</label><input name="form_submit" value="<?= e($contact['form']['submit'] ?? '') ?>"></div>
          <div class="field full"><label>Subheading</label><input name="form_subheading" value="<?= e($contact['form']['subheading'] ?? '') ?>"></div>
          <div class="field"><label>Form emails to</label><input name="form_mailto" value="<?= e($contact['form']['mailto'] ?? '') ?>"></div>
          <div class="field full"><label>Form note</label><textarea name="form_note" rows="2"><?= e($contact['form']['note'] ?? '') ?></textarea></div>
          <div class="field full">
            <label>Interest dropdown options (one per line)</label>
            <textarea name="form_interests" rows="8"><?= e(array_to_lines($contact['form']['interests'] ?? [])) ?></textarea>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="form-actions">
    <button type="submit" class="btn btn--primary"><i class="fa-solid fa-floppy-disk"></i> Save all contact settings</button>
    <a class="btn btn--ghost" href="<?= e(site_url('contact.php')) ?>" target="_blank">Preview contact page</a>
  </div>
</form>

<?php require dirname(__DIR__, 2) . '/includes/layout-footer.php'; ?>
