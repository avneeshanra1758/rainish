<?php
/**
 * Image / video uploader for admin media.
 */

declare(strict_types=1);

final class Uploader
{
    public static function handle(array $file, string $subdir = 'general', string $kind = 'image'): ?string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Upload failed (error code ' . (int) $file['error'] . ').');
        }

        $cfg = admin_config();
        $isVideo = $kind === 'video';
        $maxMb = $isVideo ? (int) ($cfg['upload_max_video_mb'] ?? 80) : (int) $cfg['upload_max_mb'];
        $max = $maxMb * 1024 * 1024;
        if (($file['size'] ?? 0) > $max) {
            throw new RuntimeException('File too large. Max ' . $maxMb . ' MB.');
        }

        $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
        $allowed = $isVideo
            ? ($cfg['allowed_videos'] ?? ['mp4', 'webm'])
            : ($cfg['allowed_images'] ?? []);
        if (!in_array($ext, $allowed, true)) {
            throw new RuntimeException('Invalid file type. Allowed: ' . implode(', ', $allowed));
        }

        $dir = rtrim($cfg['uploads_path'], '/\\') . DIRECTORY_SEPARATOR . $subdir;
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $name = date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
        $dest = $dir . DIRECTORY_SEPARATOR . $name;
        if (!move_uploaded_file((string) $file['tmp_name'], $dest)) {
            throw new RuntimeException('Could not save uploaded file.');
        }

        return 'assets/uploads/' . $subdir . '/' . $name;
    }

    public static function listFiles(string $subdir = ''): array
    {
        $base = admin_config()['uploads_path'];
        $dir = $subdir !== '' ? $base . '/' . $subdir : $base;
        if (!is_dir($dir)) {
            return [];
        }
        $files = [];
        $baseNorm = str_replace('\\', '/', $base);
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS));
        foreach ($it as $file) {
            if (!$file->isFile()) {
                continue;
            }
            $full = str_replace('\\', '/', $file->getPathname());
            $rel = 'assets/uploads/' . ltrim(substr($full, strlen($baseNorm)), '/');
            $files[] = [
                'path' => $rel,
                'name' => $file->getFilename(),
                'size' => $file->getSize(),
                'mtime'=> $file->getMTime(),
            ];
        }
        usort($files, fn($a, $b) => $b['mtime'] <=> $a['mtime']);
        return $files;
    }
}
