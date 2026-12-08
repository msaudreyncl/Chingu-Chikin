<?php
/**
 * helpers/upload.php
 *
 * Image upload helper with MIME validation, size limit, and safe filename generation.
 */

/**
 * Handles a single image file upload.
 *
 * @param array  $file     Entry from $_FILES (e.g. $_FILES['image'])
 * @param string $destDir  Destination directory relative to project root
 *                         (e.g. 'public/assets/images/products')
 * @return array{success:bool, path:string, error:string}
 */
function handleImageUpload(array $file, string $destDir): array
{
    $maxBytes     = 2 * 1024 * 1024; // 2 MB
    $extMap       = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    if (($file['error'] ?? null) !== UPLOAD_ERR_OK || !is_string($file['tmp_name'] ?? null)
        || !is_uploaded_file($file['tmp_name'])) {
        return ['success' => false, 'path' => '', 'error' => 'No file uploaded or upload error.'];
    }

    if (filesize($file['tmp_name']) > $maxBytes) {
        return ['success' => false, 'path' => '', 'error' => 'File exceeds the 2 MB size limit.'];
    }

    // MIME detection via finfo (not just extension)
    $finfo    = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!isset($extMap[$mimeType]) || (getimagesize($file['tmp_name'])['mime'] ?? null) !== $mimeType) {
        return ['success' => false, 'path' => '', 'error' => 'Invalid file type. Only JPEG, PNG, and WebP are allowed.'];
    }

    $ext     = $extMap[$mimeType];
    $safeName = bin2hex(random_bytes(16)) . '.' . $ext;

    $imageRoot = realpath(__DIR__ . '/../public/assets/images');
    if ($imageRoot === false || !in_array($destDir, [
        'public/assets/images/categories',
        'public/assets/images/products',
    ], true)) {
        return ['success' => false, 'path' => '', 'error' => 'Invalid upload destination.'];
    }

    $absDestDir = $imageRoot . DIRECTORY_SEPARATOR . basename($destDir);
    if ((!is_dir($absDestDir) && !mkdir($absDestDir, 0755))
        || realpath($absDestDir) !== $absDestDir) {
        return ['success' => false, 'path' => '', 'error' => 'Cannot access the upload directory.'];
    }

    $destPath = $absDestDir . '/' . $safeName;

    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        return ['success' => false, 'path' => '', 'error' => 'Failed to save the uploaded file.'];
    }

    $relativePath = rtrim($destDir, '/') . '/' . $safeName;
    return ['success' => true, 'path' => $relativePath, 'error' => ''];
}
