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

    if (!in_array($destDir, [
        'public/assets/images/categories',
        'public/assets/images/products',
    ], true)) {
        return ['success' => false, 'path' => '', 'error' => 'Invalid upload destination.'];
    }

    if (getenv('APP_ENV') === 'production' || getenv('CLOUDINARY_CLOUD_NAME')) {
        return uploadCloudinaryImage($file['tmp_name'], $mimeType, basename($destDir), $safeName);
    }

    $imageRoot = realpath(__DIR__ . '/../public/assets/images');
    if ($imageRoot === false) {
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

function uploadCloudinaryImage(string $file, string $mimeType, string $folder, string $safeName): array
{
    $cloud = getenv('CLOUDINARY_CLOUD_NAME');
    $key = getenv('CLOUDINARY_API_KEY');
    $secret = getenv('CLOUDINARY_API_SECRET');
    if (!$cloud || !preg_match('/^[a-zA-Z0-9_-]+$/D', $cloud) || !$key || !$secret || !extension_loaded('curl')) {
        return ['success' => false, 'path' => '', 'error' => 'Cloud image storage is not configured.'];
    }

    $request = curl_init('https://api.cloudinary.com/v1_1/' . $cloud . '/image/upload');
    curl_setopt_array($request, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => [
            'file' => new CURLFile($file, $mimeType, $safeName),
            'public_id' => 'chingu-chikin/' . $folder . '/' . pathinfo($safeName, PATHINFO_FILENAME),
            'overwrite' => 'false',
        ],
        CURLOPT_HTTPAUTH => CURLAUTH_BASIC,
        CURLOPT_USERPWD => $key . ':' . $secret,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 8,
        CURLOPT_TIMEOUT => 25,
    ]);
    $response = curl_exec($request);
    $status = curl_getinfo($request, CURLINFO_RESPONSE_CODE);
    curl_close($request);

    $data = is_string($response) ? json_decode($response, true) : null;
    $url = $data['secure_url'] ?? '';
    if ($status !== 200 || !is_string($url) || !str_starts_with($url, 'https://res.cloudinary.com/') || strlen($url) > 255) {
        error_log('Cloudinary image upload failed with HTTP status ' . $status);
        return ['success' => false, 'path' => '', 'error' => 'Could not save the image. Please try again.'];
    }
    return ['success' => true, 'path' => $url, 'error' => ''];
}
