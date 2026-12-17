<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

class ImageHelper
{
    /**
     * Direct Save to Public Directory (Shared Hosting Friendly)
     */
    private static function safeSave($file, $path, $maxWidth = 1200, $maxHeight = 1200, $quality = 78)
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $canWebp = in_array($extension, ['jpg', 'jpeg', 'png']) && (function_exists('imagewebp') || extension_loaded('imagick'));
        $saveExt = $canWebp ? 'webp' : $extension;
        $name = 'OM_' . time() . Str::random(8) . '.' . $saveExt;

        // Use public_path to ensure we write directly to where the web server can see
        $targetDir = public_path('storage/' . $path);

        // Create directory if not exists
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $fullPath = $targetDir . '/' . $name;

        try {
            // Skip processing for animated GIFs and SVGs
            if (in_array($extension, ['gif', 'svg'])) {
                $file->move($targetDir, $name);
            } elseif (extension_loaded('gd') || extension_loaded('imagick')) {
                $image = Image::make($file);
                $image->resize($maxWidth, $maxHeight, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });
                if ($canWebp) {
                    $image->encode('webp', $quality)->save($fullPath);
                } else {
                    $image->save($fullPath, $quality);
                }
            } else {
                // Fallback: move file directly
                $name = 'OM_' . time() . Str::random(8) . '.' . $extension;
                $file->move($targetDir, $name);
            }
        } catch (\Exception $e) {
            // Failure in processing? Fallback to direct move with original extension
            $name = 'OM_' . time() . Str::random(8) . '.' . $extension;
            $file->move($targetDir, $name);
        }

        return $name;
    }

    public static function handleUploadedImage($file, $path, $delete = null, $maxWidth = 1200, $maxHeight = 1200, $quality = 80)
    {
        if ($file) {
            if ($delete) {
                $oldFile = public_path('storage/' . $path . '/' . $delete);
                if (file_exists($oldFile))
                    @unlink($oldFile);
            }
            return self::safeSave($file, $path, $maxWidth, $maxHeight, $quality);
        }
    }

    public static function uploadSummernoteImage($file, $path)
    {
        if ($file) {
            return self::safeSave($file, $path, 1000, 1000, 70);
        }
    }

    public static function ItemhandleUploadedImage($file, $path, $delete = null)
    {
        if ($file) {
            if ($delete) {
                $oldFile = public_path('storage/' . $path . '/' . $delete);
                if (file_exists($oldFile))
                    @unlink($oldFile);
            }

            $photoName = self::safeSave($file, $path, 1000, 1000, 78);
            $thumbnailName = 'THUMB_' . $photoName;
            $targetDir = public_path('storage/' . $path);

            try {
                if (extension_loaded('gd') || extension_loaded('imagick')) {
                    $thumbnail = Image::make($targetDir . '/' . $photoName)->fit(400, 400);
                    if (str_ends_with(strtolower($thumbnailName), '.webp')) {
                        $thumbnail->encode('webp', 72)->save($targetDir . '/' . $thumbnailName);
                    } else {
                        $thumbnail->save($targetDir . '/' . $thumbnailName, 72);
                    }
                } else {
                    $thumbnailName = $photoName;
                }
            } catch (\Exception $e) {
                $thumbnailName = $photoName;
            }

            return [$photoName, $thumbnailName];
        }
    }

    public static function handleUpdatedUploadedImage($file, $path, $data, $delete_path, $field)
    {
        $name = self::safeSave($file, $path);

        if (!empty($data[$field])) {
            $oldFile = public_path('storage/' . $delete_path . '/' . $data[$field]);
            if (file_exists($oldFile))
                @unlink($oldFile);
        }

        return $name;
    }

    public static function ItemhandleUpdatedUploadedImage($file, $path, $data, $delete_path, $field)
    {
        $res = self::ItemhandleUploadedImage($file, $path);
        $photoName = $res[0];
        $thumbnailName = $res[1];

        if (!empty($data['thumbnail'])) {
            $oldThumb = public_path('storage/' . $delete_path . '/' . $data['thumbnail']);
            if (file_exists($oldThumb))
                @unlink($oldThumb);
        }

        if (!empty($data[$field])) {
            $oldPhoto = public_path('storage/' . $delete_path . '/' . $data[$field]);
            if (file_exists($oldPhoto))
                @unlink($oldPhoto);
        }

        return [$photoName, $thumbnailName];
    }

    public static function handleDeletedImage($data, $field, $delete_path)
    {
        if (!empty($data[$field])) {
            $oldFile = public_path('storage/' . $delete_path . '/' . $data[$field]);
            if (file_exists($oldFile))
                @unlink($oldFile);
        }
    }
}
