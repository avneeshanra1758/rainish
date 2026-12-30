<?php
/**
 * Full location catalogue — expanded from seeds.
 * Requires includes/locations/helpers.php to be loaded first.
 */
$seeds = require __DIR__ . '/locations-seed.php';
$locations = [];
foreach ($seeds as $seed) {
    $locations[$seed['slug']] = rainish_expand_location($seed);
}
return $locations;
