<?php
declare(strict_types=1);

namespace Stora\Backend\Http;

if (!defined('STORA_API_BOOTSTRAPPED')) {
    http_response_code(404);
    exit;
}

function out($data, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
