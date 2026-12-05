<?php

function save_order_image(array $file, bool $required = false): ?string
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        if ($required) {
            throw new RuntimeException('Please choose an image for this order.');
        }
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException('The image upload failed. Please try again.');
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        throw new RuntimeException('Images must be 5 MB or smaller.');
    }

    $imageInfo = getimagesize($file['tmp_name']);
    if ($imageInfo === false) {
        throw new RuntimeException('Choose a valid JPG, PNG, GIF, or WEBP image.');
    }

    $mime = $imageInfo['mime'] ?? '';
    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
    ];
    if (!isset($extensions[$mime])) {
        throw new RuntimeException('Choose a valid JPG, PNG, GIF, or WEBP image.');
    }

    $directory = __DIR__ . '/uploads/orders';
    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
        throw new RuntimeException('The image upload directory could not be created.');
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
    if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $filename)) {
        throw new RuntimeException('The image could not be saved. Please try again.');
    }

    return 'uploads/orders/' . $filename;
}

function remove_order_image(?string $path): void
{
    if ($path === null || !preg_match('/\Auploads\/orders\/[a-f0-9]{32}\.(jpg|png|gif|webp)\z/', $path)) {
        return;
    }

    $fullPath = __DIR__ . '/' . $path;
    if (is_file($fullPath) && !unlink($fullPath)) {
        throw new RuntimeException('The replaced image could not be removed.');
    }
}
