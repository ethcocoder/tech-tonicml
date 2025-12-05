<?php

namespace App\Helpers;

class FileUpload {
    private static $allowedTypes = [
        'pdf' => ['application/pdf'],
        'image' => ['image/jpeg', 'image/png', 'image/gif', 'image/webp'],
        'video' => ['video/mp4', 'video/webm', 'video/ogg']
    ];
    
    private static $maxSize = 50 * 1024 * 1024; // 50MB

    public static function uploadPdf($file, $customName = null) {
        return self::upload($file, 'pdfs', 'pdf', $customName);
    }

    public static function uploadImage($file, $customName = null) {
        return self::upload($file, 'images', 'image', $customName);
    }

    private static function upload($file, $folder, $type, $customName = null) {
        // Check for errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'error' => 'Upload error: ' . self::getErrorMessage($file['error'])];
        }

        // Check file size
        if ($file['size'] > self::$maxSize) {
            return ['success' => false, 'error' => 'File too large. Maximum size is 50MB.'];
        }

        // Check file type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mimeType, self::$allowedTypes[$type])) {
            return ['success' => false, 'error' => 'Invalid file type. Allowed: ' . implode(', ', self::$allowedTypes[$type])];
        }

        // Generate unique filename
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = $customName ? $customName . '.' . $extension : uniqid() . '_' . time() . '.' . $extension;
        
        // Sanitize filename
        $filename = preg_replace('/[^a-zA-Z0-9._-]/', '', $filename);
        
        // Upload path
        $uploadDir = __DIR__ . '/../../assets/uploads/' . $folder . '/';
        
        // Create directory if not exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $uploadPath = $uploadDir . $filename;
        $publicPath = '/assets/uploads/' . $folder . '/' . $filename;

        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            return [
                'success' => true,
                'filename' => $filename,
                'path' => $publicPath,
                'fullPath' => $uploadPath
            ];
        }

        return ['success' => false, 'error' => 'Failed to move uploaded file.'];
    }

    private static function getErrorMessage($code) {
        switch ($code) {
            case UPLOAD_ERR_INI_SIZE:
                return 'File exceeds upload_max_filesize directive.';
            case UPLOAD_ERR_FORM_SIZE:
                return 'File exceeds MAX_FILE_SIZE directive.';
            case UPLOAD_ERR_PARTIAL:
                return 'File was only partially uploaded.';
            case UPLOAD_ERR_NO_FILE:
                return 'No file was uploaded.';
            case UPLOAD_ERR_NO_TMP_DIR:
                return 'Missing temporary folder.';
            case UPLOAD_ERR_CANT_WRITE:
                return 'Failed to write file to disk.';
            case UPLOAD_ERR_EXTENSION:
                return 'A PHP extension stopped the upload.';
            default:
                return 'Unknown upload error.';
        }
    }
}
