<?php

/**
 * Laravel - A PHP Framework For Web Artisans
 *
 * @package  Laravel
 * @author   Taylor Otwell <taylor@laravel.com>
 */

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)
);

$public_path = __DIR__ . '/public';

// Function to serve static files if they exist
function try_serve($path) {
    if ($path && file_exists($path) && is_file($path)) {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $mimes = [
            'css'  => 'text/css',
            'js'   => 'application/javascript',
            'png'  => 'image/png',
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'gif'  => 'image/gif',
            'webp' => 'image/webp',
            'svg'  => 'image/svg+xml',
            'ico'  => 'image/x-icon',
            'woff' => 'font/woff',
            'woff2'=> 'font/woff2',
            'ttf'  => 'font/ttf',
            'otf'  => 'font/otf',
        ];
        
        $contentType = isset($mimes[$extension]) ? $mimes[$extension] : 'application/octet-stream';
        header('Content-Type: ' . $contentType);
        readfile($path);
        exit;
    }
}

// 1. Try with exact URI
if ($uri !== '/' && $uri !== '') {
    try_serve($public_path . $uri);
}

// 2. Try stripping the root folder name (handles /Mr/ or /Mr./ etc)
$dir_name = basename(__DIR__);
$stripped_uri = preg_replace('/^\/' . preg_quote($dir_name, '/') . '[^\/]*\//i', '/', $uri);

if ($stripped_uri !== $uri && $stripped_uri !== '/' && $stripped_uri !== '') {
    try_serve($public_path . $stripped_uri);
}

// 3. Fallback to Laravel
require_once __DIR__ . '/public/index.php';
