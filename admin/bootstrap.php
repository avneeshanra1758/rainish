<?php
/**
 * Admin bootstrap — load core, ensure install, timezone.
 */

declare(strict_types=1);

define('ADMIN_ROOT', __DIR__);
define('SITE_ROOT', dirname(__DIR__));

$config = require ADMIN_ROOT . '/config.php';
date_default_timezone_set($config['timezone']);

require_once ADMIN_ROOT . '/core/helpers.php';
require_once ADMIN_ROOT . '/core/Database.php';
require_once ADMIN_ROOT . '/core/Auth.php';
require_once ADMIN_ROOT . '/core/ContentStore.php';
require_once ADMIN_ROOT . '/core/Uploader.php';
require_once ADMIN_ROOT . '/core/ServiceStub.php';
require_once ADMIN_ROOT . '/core/Phone.php';
require_once ADMIN_ROOT . '/includes/upload-field.php';

Auth::startSession();
Auth::ensureInstalled();
