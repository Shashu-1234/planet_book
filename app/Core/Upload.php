<?php

namespace App\Core;

final class Upload
{
    public static function file(string $field, string $bucket): ?string
    {
        if (empty($_FILES[$field]['name']) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
            throw new \RuntimeException('File upload failed.');
        }

        $config = require __DIR__ . '/../../config/app.php';
        $mime = mime_content_type($_FILES[$field]['tmp_name']);
        $allowed = $bucket === 'pdfs' ? $config['allowed_books'] : $config['allowed_images'];

        if (!in_array($mime, $allowed, true)) {
            throw new \RuntimeException('Unsupported file type.');
        }

        if ($_FILES[$field]['size'] > 8 * 1024 * 1024) {
            throw new \RuntimeException('File size must be below 8 MB.');
        }

        $extension = pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION);
        $name = bin2hex(random_bytes(16)) . '.' . strtolower($extension);
        $target = rtrim($config['uploads'][$bucket], DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $name;

        if (!is_dir(dirname($target))) {
            mkdir(dirname($target), 0775, true);
        }

        if (!move_uploaded_file($_FILES[$field]['tmp_name'], $target)) {
            throw new \RuntimeException('Could not save uploaded file.');
        }

        return 'storage/uploads/' . $bucket . '/' . $name;
    }
}
