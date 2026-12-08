<?php
declare(strict_types=1);

namespace Stora\Backend\Upload;

use finfo;
use RuntimeException;

if (!defined('STORA_API_BOOTSTRAPPED')) {
    http_response_code(404);
    exit;
}

function uploadProductImage(array $file): string
{
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload gambar gagal.');
    }

    if ($file['size'] > 3 * 1024 * 1024) {
        throw new RuntimeException('Ukuran gambar maksimal 3 MB.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($allowed[$mime])) {
        throw new RuntimeException(
            'Format gambar harus JPG, PNG, atau WEBP.'
        );
    }

    $directory = dirname(__DIR__, 2) . '/assets/products/';

    if (!is_dir($directory)) {
        if (!mkdir($directory, 0755, true)) {
            throw new RuntimeException(
                'Folder penyimpanan gambar gagal dibuat.'
            );
        }
    }

    $filename = bin2hex(random_bytes(16))
        . '.' . $allowed[$mime];

    $destination = $directory . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException(
            'Gambar tidak dapat disimpan.'
        );
    }

    return 'assets/products/' . $filename;
}
