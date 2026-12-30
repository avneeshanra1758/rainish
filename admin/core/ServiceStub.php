<?php
/**
 * Creates thin service PHP stubs under /services when a product is added.
 */

declare(strict_types=1);

final class ServiceStub
{
    public static function ensure(string $slug): void
    {
        $slug = preg_replace('/[^a-z0-9-]/', '', strtolower($slug)) ?? '';
        if ($slug === '') {
            return;
        }
        $file = site_root() . '/services/' . $slug . '.php';
        if (is_file($file)) {
            return;
        }
        $php = "<?php\n\$service_slug = '{$slug}';\nrequire __DIR__ . '/../includes/service-detail.php';\n";
        file_put_contents($file, $php);
    }

    public static function remove(string $slug): void
    {
        $slug = preg_replace('/[^a-z0-9-]/', '', strtolower($slug)) ?? '';
        if ($slug === '') {
            return;
        }
        $file = site_root() . '/services/' . $slug . '.php';
        if (is_file($file)) {
            @unlink($file);
        }
    }
}
