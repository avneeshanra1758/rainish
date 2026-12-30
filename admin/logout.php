<?php
require __DIR__ . '/bootstrap.php';
Auth::logout();
flash('success', 'You have been logged out.');
redirect(admin_url('login.php'));
