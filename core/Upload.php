<?php
/**
 * ==========================================================
 * Upload — Secure File Upload Handler
 * ==========================================================
 */

class Upload
{
    private static array $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'pdf'];
    private static array $allowedMimeTypes = [
        'image/jpeg', 'image/png', 'image/gif',
        'image/webp', 'image/svg+xml', 'application/pdf',
    ];
    private static int $maxSize = 10485760; // 10MB

    /**
     * Handle a file upload
     * Returns the relative path to the uploaded file, or false on failure
     */
    public static function handle(array $file, string $directory = 'general'): array
    {
        $result = ['success' => false, 'path' => '', 'error' => ''];

        // Check for upload errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $result['error'] = self::getUploadError($file['error']);
            return $result;
        }

        // Validate file size
        if ($file['size'] > self::$maxSize) {
            $result['error'] = 'File size exceeds the maximum limit of 10MB.';
            return $result;
        }

        // Validate extension
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, self::$allowedExtensions)) {
            $result['error'] = 'File type is not allowed.';
            return $result;
        }

        // Validate MIME type
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);
        if (!in_array($mimeType, self::$allowedMimeTypes)) {
            $result['error'] = 'Invalid file type detected.';
            return $result;
        }

        // Validate actual image (for image types)
        if (str_starts_with($mimeType, 'image/') && $mimeType !== 'image/svg+xml') {
            $imageInfo = getimagesize($file['tmp_name']);
            if ($imageInfo === false) {
                $result['error'] = 'File is not a valid image.';
                return $result;
            }
        }

        // Generate safe filename
        $newName = self::generateFilename($extension);

        // Create upload directory
        $uploadDir = UPLOADS_PATH . '/' . $directory;
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Move file
        $destination = $uploadDir . '/' . $newName;
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            $result['success'] = true;
            $result['path'] = $directory . '/' . $newName;
            $result['filename'] = $newName;
            $result['original_name'] = $file['name'];
            $result['size'] = $file['size'];
            $result['mime_type'] = $mimeType;
        } else {
            $result['error'] = 'Failed to move uploaded file.';
        }

        return $result;
    }

    /**
     * Handle multiple file uploads
     */
    public static function handleMultiple(array $files, string $directory = 'general'): array
    {
        $results = [];
        $fileCount = count($files['name']);

        for ($i = 0; $i < $fileCount; $i++) {
            $file = [
                'name'     => $files['name'][$i],
                'type'     => $files['type'][$i],
                'tmp_name' => $files['tmp_name'][$i],
                'error'    => $files['error'][$i],
                'size'     => $files['size'][$i],
            ];
            $results[] = self::handle($file, $directory);
        }

        return $results;
    }

    /**
     * Delete an uploaded file
     */
    public static function delete(string $path): bool
    {
        $fullPath = UPLOADS_PATH . '/' . $path;
        if (file_exists($fullPath)) {
            return unlink($fullPath);
        }
        return false;
    }

    /**
     * Generate a unique filename
     */
    private static function generateFilename(string $extension): string
    {
        return date('Y-m-d_') . bin2hex(random_bytes(8)) . '.' . $extension;
    }

    /**
     * Get human-readable upload error
     */
    private static function getUploadError(int $errorCode): string
    {
        return match ($errorCode) {
            UPLOAD_ERR_INI_SIZE   => 'File exceeds the server upload limit.',
            UPLOAD_ERR_FORM_SIZE  => 'File exceeds the form upload limit.',
            UPLOAD_ERR_PARTIAL    => 'File was only partially uploaded.',
            UPLOAD_ERR_NO_FILE    => 'No file was uploaded.',
            UPLOAD_ERR_NO_TMP_DIR => 'Server temporary directory is missing.',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk.',
            UPLOAD_ERR_EXTENSION  => 'A PHP extension blocked the upload.',
            default               => 'Unknown upload error.',
        };
    }
}
