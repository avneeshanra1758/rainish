<?php
/**
 * Process rainish logo: ensure transparent background, trim, save variants
 */
$src = 'C:/Users/ADMIN/.cursor/projects/c-xampp-htdocs-rainish/assets/c__Users_ADMIN_AppData_Roaming_Cursor_User_workspaceStorage_04946edf3c1b71df93ef4057768b4500_images_fulllogo_transparent_nobuffer-1d65b17c-d217-4a13-b157-86676ff7a09a.png';
$outDir = __DIR__ . '/../assets/images/icons';

if (!extension_loaded('gd')) {
    fwrite(STDERR, "GD required\n");
    exit(1);
}

$im = imagecreatefrompng($src);
if (!$im) {
    fwrite(STDERR, "Failed to load source\n");
    exit(1);
}

$w = imagesx($im);
$h = imagesy($im);
imagealphablending($im, false);
imagesavealpha($im, true);

echo "Source: {$w}x{$h}\n";

// Sample corners
foreach ([[0, 0], [$w - 1, 0], [0, $h - 1], [$w - 1, $h - 1], [intdiv($w, 2), intdiv($h, 2)]] as [$x, $y]) {
    $rgba = imagecolorat($im, $x, $y);
    $a = ($rgba & 0x7F000000) >> 24;
    $r = ($rgba >> 16) & 0xFF;
    $g = ($rgba >> 8) & 0xFF;
    $b = $rgba & 0xFF;
    echo "pixel($x,$y) r=$r g=$g b=$b a=$a\n";
}

// Make near-black / dark pixels transparent (logo sits on black bg in export)
$out = imagecreatetruecolor($w, $h);
imagealphablending($out, false);
imagesavealpha($out, true);
$transparent = imagecolorallocatealpha($out, 0, 0, 0, 127);
imagefilledrectangle($out, 0, 0, $w, $h, $transparent);
imagealphablending($out, true);

$minX = $w;
$minY = $h;
$maxX = 0;
$maxY = 0;

for ($y = 0; $y < $h; $y++) {
    for ($x = 0; $x < $w; $x++) {
        $rgba = imagecolorat($im, $x, $y);
        $a = ($rgba & 0x7F000000) >> 24; // 0 opaque .. 127 transparent
        $r = ($rgba >> 16) & 0xFF;
        $g = ($rgba >> 8) & 0xFF;
        $b = $rgba & 0xFF;

        // Already transparent
        if ($a >= 120) {
            continue;
        }

        // Treat near-black background as transparent
        $luma = (0.2126 * $r + 0.7152 * $g + 0.0722 * $b);
        if ($luma < 28 && $r < 40 && $g < 40 && $b < 40) {
            continue;
        }

        $col = imagecolorallocatealpha($out, $r, $g, $b, $a);
        imagesetpixel($out, $x, $y, $col);

        if ($x < $minX) $minX = $x;
        if ($y < $minY) $minY = $y;
        if ($x > $maxX) $maxX = $x;
        if ($y > $maxY) $maxY = $y;
    }
}

imagealphablending($out, false);
imagesavealpha($out, true);

if ($maxX <= $minX || $maxY <= $minY) {
    fwrite(STDERR, "No opaque content found\n");
    exit(1);
}

$pad = 8;
$minX = max(0, $minX - $pad);
$minY = max(0, $minY - $pad);
$maxX = min($w - 1, $maxX + $pad);
$maxY = min($h - 1, $maxY + $pad);
$cw = $maxX - $minX + 1;
$ch = $maxY - $minY + 1;

$cropped = imagecreatetruecolor($cw, $ch);
imagealphablending($cropped, false);
imagesavealpha($cropped, true);
$transparent2 = imagecolorallocatealpha($cropped, 0, 0, 0, 127);
imagefilledrectangle($cropped, 0, 0, $cw, $ch, $transparent2);
imagecopy($cropped, $out, 0, 0, $minX, $minY, $cw, $ch);
imagesavealpha($cropped, true);

$dest = $outDir . '/logo.png';
$destLight = $outDir . '/logo-light.png';

imagepng($cropped, $dest, 6);
echo "Saved $dest ({$cw}x{$ch})\n";

// Light version for dark footer: lighten gray wordmark toward white
$light = imagecreatetruecolor($cw, $ch);
imagealphablending($light, false);
imagesavealpha($light, true);
imagefilledrectangle($light, 0, 0, $cw, $ch, imagecolorallocatealpha($light, 0, 0, 0, 127));
imagealphablending($light, true);

for ($y = 0; $y < $ch; $y++) {
    for ($x = 0; $x < $cw; $x++) {
        $rgba = imagecolorat($cropped, $x, $y);
        $a = ($rgba & 0x7F000000) >> 24;
        $r = ($rgba >> 16) & 0xFF;
        $g = ($rgba >> 8) & 0xFF;
        $b = $rgba & 0xFF;
        if ($a >= 120) continue;

        // Neutral gray-ish pixels (wordmark) -> near white
        $maxc = max($r, $g, $b);
        $minc = min($r, $g, $b);
        $sat = $maxc - $minc;
        $luma = (0.2126 * $r + 0.7152 * $g + 0.0722 * $b);
        if ($sat < 35 && $luma > 40 && $luma < 200) {
            $r = $g = $b = 245;
        }

        imagesetpixel($light, $x, $y, imagecolorallocatealpha($light, $r, $g, $b, $a));
    }
}
imagealphablending($light, false);
imagesavealpha($light, true);
imagepng($light, $destLight, 6);
echo "Saved $destLight\n";

// Favicon from icon portion (top ~60% of logo usually)
$iconH = (int) round($ch * 0.62);
$icon = imagecreatetruecolor(128, 128);
imagealphablending($icon, false);
imagesavealpha($icon, true);
imagefilledrectangle($icon, 0, 0, 128, 128, imagecolorallocatealpha($icon, 0, 0, 0, 127));
imagealphablending($icon, true);
imagecopyresampled($icon, $cropped, 8, 8, 0, 0, 112, 112, $cw, $iconH);
imagealphablending($icon, false);
imagesavealpha($icon, true);
$fav = $outDir . '/favicon.png';
imagepng($icon, $fav, 6);
echo "Saved $fav\n";

imagedestroy($im);
imagedestroy($out);
imagedestroy($cropped);
imagedestroy($light);
imagedestroy($icon);
echo "Done\n";
