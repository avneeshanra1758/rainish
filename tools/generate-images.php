<?php
/**
 * One-time image asset generator (GD).
 * Run: php tools/generate-images.php
 * Creates premium architectural placeholder JPEGs for all required assets.
 */
$root = dirname(__DIR__);

$images = [
    // Hero & categories
    'assets/images/hero/hero-main.jpg' => ['Premium Indian villa with floor-to-ceiling aluminium glass windows at dusk', 1920, 1080, [28, 30, 34], [180, 160, 130]],
    'assets/images/categories/aluminium-category.jpg' => ['Modern aluminium façade', 1200, 1500, [40, 42, 48], [190, 195, 200]],
    'assets/images/categories/upvc-windows-category.jpg' => ['uPVC windows on Indian apartment', 1200, 1500, [55, 58, 62], [210, 205, 195]],
    'assets/images/categories/upvc-doors-category.jpg' => ['uPVC sliding doors to terrace', 1200, 1500, [45, 48, 52], [200, 190, 175]],
    'assets/images/about/about-hero.jpg' => ['Architectural studio glass wall', 1600, 900, [32, 34, 38], [170, 165, 150]],
    'assets/images/about/about-workspace.jpg' => ['Fabrication workshop detail', 1200, 1500, [50, 48, 45], [160, 150, 135]],
    'assets/images/about/custom-fabrication.jpg' => ['Custom fabrication', 1200, 800, [42, 44, 48], [175, 170, 160]],
    'assets/images/about/design-consultation.jpg' => ['Design consultation', 1200, 800, [60, 58, 54], [200, 190, 175]],
    'assets/images/about/site-measurement.jpg' => ['Site measurement', 1200, 800, [48, 50, 55], [180, 185, 190]],
    'assets/images/about/professional-installation.jpg' => ['Professional installation', 1200, 800, [38, 40, 44], [165, 160, 150]],
    'assets/images/about/delivery-installation.jpg' => ['Delivery and installation', 1200, 800, [44, 46, 50], [170, 168, 160]],
];

// Aluminium products
$alu = [
    'aluminium-casement-window', 'aluminium-vertical-sliding-window', 'aluminium-tilt-turn-window',
    'aluminium-parallel-window', 'aluminium-pivot-window', 'aluminium-sliding-window', 'aluminium-sliding-door',
    'aluminium-lift-slide-door', 'aluminium-fold-slide-door', 'aluminium-pocket-sliding-door',
    'aluminium-french-door', 'aluminium-synchronized-sliding-door', 'aluminium-perfection-slide-door',
    'aluminium-railing', 'aluminium-glass-railing', 'skylights', 'customized-aluminium-solutions',
];
foreach ($alu as $i => $name) {
    $images["assets/images/aluminium/{$name}.jpg"] = [
        ucwords(str_replace('-', ' ', $name)),
        1200, 900,
        [35 + ($i % 5) * 3, 37 + ($i % 4) * 2, 42 + ($i % 3) * 3],
        [170 + ($i % 6) * 5, 175 + ($i % 5) * 4, 180 + ($i % 4) * 3],
    ];
}

$upvc = [
    'upvc-sliding-window', 'upvc-casement-window', 'upvc-vertical-sliding-window',
    'upvc-tilt-turn-window', 'upvc-parallel-window', 'upvc-twin-sash-window',
    'customized-upvc-solutions',
];
foreach ($upvc as $i => $name) {
    $images["assets/images/upvc/{$name}.jpg"] = [
        ucwords(str_replace('-', ' ', $name)),
        1200, 900,
        [50 + ($i % 4) * 4, 52 + ($i % 3) * 3, 55],
        [200, 195 - ($i % 5) * 3, 185],
    ];
}

$doors = [
    'upvc-sliding-door', 'upvc-casement-door', 'upvc-invisi-fold-door', 'upvc-fold-slide-door',
    'upvc-twin-sash-door', 'upvc-lift-slide-door', 'upvc-heavy-duty-patio-door',
    'upvc-french-door', 'upvc-low-threshold-door',
];
foreach ($doors as $i => $name) {
    $images["assets/images/doors/{$name}.jpg"] = [
        ucwords(str_replace('-', ' ', $name)),
        1200, 900,
        [40 + ($i % 5) * 3, 42, 46],
        [190, 185, 175],
    ];
}

$projects = [
    'project-villa-01' => 'Luxury Villa',
    'project-apartment-01' => 'Apartment Façade',
    'project-residential-01' => 'Residential Home',
    'project-commercial-01' => 'Commercial Building',
    'project-office-01' => 'Office Interior',
    'project-hotel-01' => 'Hotel Lobby Glass',
    'project-retail-01' => 'Retail Front',
    'project-architectural-01' => 'Architectural Opening',
    'residential-solutions' => 'Residential Solutions',
    'commercial-solutions' => 'Commercial Solutions',
    'industrial-solutions' => 'Large Project Solutions',
];
$pi = 0;
foreach ($projects as $name => $label) {
    $images["assets/images/projects/{$name}.jpg"] = [
        $label, 1200, 900,
        [30 + ($pi % 6) * 4, 32 + ($pi % 5) * 3, 36],
        [175 + ($pi % 4) * 8, 170, 160],
    ];
    $pi++;
}

$apps = ['luxury-homes', 'villas', 'apartments', 'offices', 'commercial', 'hotels', 'retail', 'architectural'];
foreach ($apps as $i => $name) {
    $images["assets/images/applications/{$name}.jpg"] = [
        ucwords(str_replace('-', ' ', $name)),
        900, 700,
        [34 + $i * 2, 36 + $i, 40],
        [180, 175, 165],
    ];
}

if (!function_exists('imagecreatetruecolor')) {
    fwrite(STDERR, "GD extension required.\n");
    exit(1);
}

function rainish_make_image(string $path, string $label, int $w, int $h, array $c1, array $c2): void
{
    $dir = dirname($path);
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    $im = imagecreatetruecolor($w, $h);
    // Gradient background
    for ($y = 0; $y < $h; $y++) {
        $t = $y / max($h - 1, 1);
        $r = (int)($c1[0] + ($c2[0] - $c1[0]) * $t);
        $g = (int)($c1[1] + ($c2[1] - $c1[1]) * $t);
        $b = (int)($c1[2] + ($c2[2] - $c1[2]) * $t);
        $col = imagecolorallocate($im, $r, $g, $b);
        imageline($im, 0, $y, $w, $y, $col);
    }

    // Architectural window grid overlay
    $line = imagecolorallocatealpha($im, 255, 255, 255, 100);
    $accent = imagecolorallocatealpha($im, 154, 123, 79, 60);
    $padX = (int)($w * 0.12);
    $padY = (int)($h * 0.14);
    $fw = $w - 2 * $padX;
    $fh = $h - 2 * $padY;
    imagerectangle($im, $padX, $padY, $padX + $fw, $padY + $fh, $line);
    // Mullions
    $cols = 3;
    $rows = 2;
    for ($i = 1; $i < $cols; $i++) {
        $x = $padX + (int)($fw * $i / $cols);
        imageline($im, $x, $padY, $x, $padY + $fh, $line);
    }
    for ($i = 1; $i < $rows; $i++) {
        $y = $padY + (int)($fh * $i / $rows);
        imageline($im, $padX, $y, $padX + $fw, $y, $line);
    }
    // Soft glow panels
    for ($cx = 0; $cx < $cols; $cx++) {
        for ($cy = 0; $cy < $rows; $cy++) {
            $x1 = $padX + (int)($fw * $cx / $cols) + 8;
            $y1 = $padY + (int)($fh * $cy / $rows) + 8;
            $x2 = $padX + (int)($fw * ($cx + 1) / $cols) - 8;
            $y2 = $padY + (int)($fh * ($cy + 1) / $rows) - 8;
            imagefilledrectangle($im, $x1, $y1, $x2, $y2, $accent);
        }
    }

    $white = imagecolorallocate($im, 250, 249, 246);
    $gold = imagecolorallocate($im, 210, 185, 145);
    $brand = 'RAINISH INDIA';
    imagestring($im, 3, 24, 20, $brand, $gold);

    // Wrap label
    $label = strtoupper($label);
    $maxLen = 42;
    if (strlen($label) > $maxLen) {
        $label = substr($label, 0, $maxLen - 1) . '…';
    }
    $tx = (int)(($w - imagefontwidth(5) * strlen($label)) / 2);
    $ty = (int)($h * 0.82);
    imagestring($im, 5, max(20, $tx), $ty, $label, $white);

    imagejpeg($im, $path, 85);
    imagedestroy($im);
    echo "Created: {$path}\n";
}

foreach ($images as $rel => $meta) {
    rainish_make_image($root . '/' . $rel, $meta[0], $meta[1], $meta[2], $meta[3], $meta[4]);
}

echo "Done. " . count($images) . " images generated.\n";
