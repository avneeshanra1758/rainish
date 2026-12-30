<?php
/**
 * Admin panel configuration — RAINISH INDIA CMS
 * Change defaults here; passwords live hashed in SQLite after install.
 */

declare(strict_types=1);

return [
    'app_name'       => 'RAINISH Admin',
    'session_name'   => 'rainish_admin_sess',
    'csrf_key'       => 'rainish_csrf',
    'timezone'       => 'Asia/Kolkata',

    /* Default login (used only on first install) */
    'default_user'   => 'admin',
    'default_pass'   => 'Rainish@2026',

    'storage_path'   => dirname(__DIR__) . '/storage',
    'content_path'   => dirname(__DIR__) . '/storage/content',
    'uploads_path'   => dirname(__DIR__) . '/assets/uploads',
    'backups_path'   => dirname(__DIR__) . '/storage/backups',
    'db_path'        => dirname(__DIR__) . '/storage/admin.sqlite',

    'upload_max_mb'  => 8,
    'upload_max_video_mb' => 80,
    'allowed_images' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'],
    'allowed_videos' => ['mp4', 'webm', 'mov'],

    /* Modules shown in sidebar (key => label, icon, path) */
    'modules' => [
        'dashboard'  => ['label' => 'Dashboard',   'icon' => 'fa-gauge-high',        'path' => 'index.php'],
        'settings'   => ['label' => 'Phone & Contact','icon' => 'fa-phone',             'path' => 'modules/settings/index.php'],
        'services'   => ['label' => 'Products',     'icon' => 'fa-box-open',          'path' => 'modules/services/index.php'],
        'featured'   => ['label' => 'Home Products','icon' => 'fa-star',              'path' => 'modules/services/featured.php'],
        'pages'      => ['label' => 'Pages',        'icon' => 'fa-file-lines',        'path' => 'modules/pages/index.php'],
        'gallery'    => ['label' => 'Gallery',      'icon' => 'fa-images',            'path' => 'modules/gallery/index.php'],
        'locations'  => ['label' => 'Locations',    'icon' => 'fa-location-dot',      'path' => 'modules/locations/index.php'],
        'seo'        => ['label' => 'SEO',          'icon' => 'fa-magnifying-glass',  'path' => 'modules/seo/index.php'],
        'media'      => ['label' => 'Images & Videos','icon' => 'fa-photo-film', 'path' => 'modules/media/index.php'],
        'guide'      => ['label' => 'How to Edit',  'icon' => 'fa-circle-question',   'path' => 'modules/guide/index.php'],
        'account'    => ['label' => 'Account',      'icon' => 'fa-user-shield',       'path' => 'modules/account/index.php'],
    ],
];
