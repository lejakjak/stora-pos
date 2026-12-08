<?php
declare(strict_types=1);

namespace Stora\Backend\Http;

if (!defined('STORA_API_BOOTSTRAPPED')) {
    http_response_code(404);
    exit;
}

function body(): array
{
    $raw = file_get_contents('php://input');
    $data = json_decode($raw ?: '{}', true);
    return is_array($data) ? $data : [];
}

function cleanText($value, int $max = 160): string
{
    return mb_substr(trim((string) $value), 0, $max);
}
