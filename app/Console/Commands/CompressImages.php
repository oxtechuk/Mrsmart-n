<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class CompressImages extends Command
{
    protected $signature = 'images:compress {--quality=78 : Compression quality (1-100)} {--max-width=1600 : Maximum image width in px}';
    protected $description = 'Compress and resize existing JPG, PNG, and WebP images in public/storage/images and public/assets/images in-place';

    public function handle()
    {
        if (!extension_loaded('gd')) {
            $this->error('PHP GD extension is not enabled.');
            return 1;
        }

        $quality = max(40, min(95, (int) $this->option('quality')));
        $maxWidth = max(400, (int) $this->option('max-width'));

        $directories = array_filter([
            public_path('storage/images'),
            public_path('assets/images'),
        ], 'is_dir');

        $totalSaved = 0;
        $processed = 0;

        foreach ($directories as $dir) {
            $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
            foreach ($iterator as $file) {
                if (!$file->isFile()) {
                    continue;
                }

                $path = $file->getPathname();
                $ext = strtolower($file->getExtension());
                if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                    continue;
                }

                $beforeSize = filesize($path);
                if ($beforeSize < 15 * 1024) {
                    continue; // Skip already tiny images (<15KB)
                }

                $info = @getimagesize($path);
                if (!$info) {
                    continue;
                }

                [$width, $height, $type] = $info;
                $src = match ($type) {
                    IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
                    IMAGETYPE_PNG  => @imagecreatefrompng($path),
                    IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false,
                    default        => false,
                };

                if (!$src) {
                    continue;
                }

                $targetImg = $src;
                if ($width > $maxWidth) {
                    $newWidth = $maxWidth;
                    $newHeight = (int) round(($height / $width) * $newWidth);
                    $resized = imagecreatetruecolor($newWidth, $newHeight);
                    if ($type === IMAGETYPE_PNG || $type === IMAGETYPE_WEBP) {
                        imagealphablending($resized, false);
                        imagesavealpha($resized, true);
                    }
                    imagecopyresampled($resized, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
                    imagedestroy($src);
                    $targetImg = $resized;
                } elseif ($type === IMAGETYPE_PNG || $type === IMAGETYPE_WEBP) {
                    imagesavealpha($targetImg, true);
                }

                $tmpPath = $path . '.opt_tmp';
                $ok = match ($type) {
                    IMAGETYPE_JPEG => imagejpeg($targetImg, $tmpPath, $quality),
                    IMAGETYPE_PNG  => imagepng($targetImg, $tmpPath, 9),
                    IMAGETYPE_WEBP => function_exists('imagewebp') ? imagewebp($targetImg, $tmpPath, $quality) : false,
                    default        => false,
                };

                imagedestroy($targetImg);

                if ($ok && file_exists($tmpPath)) {
                    $afterSize = filesize($tmpPath);
                    if ($afterSize > 0 && $afterSize < $beforeSize) {
                        rename($tmpPath, $path);
                        $saved = $beforeSize - $afterSize;
                        $totalSaved += $saved;
                        $processed++;
                    } else {
                        @unlink($tmpPath);
                    }
                } else {
                    @unlink($tmpPath);
                }
            }
        }

        $savedMB = round($totalSaved / (1024 * 1024), 2);
        $this->info("Done! Compressed {$processed} images, saved {$savedMB} MB.");
        return 0;
    }
}
