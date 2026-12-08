<?php
declare(strict_types=1);

namespace Stora\Backend\Controllers;

use PDO;
use function Stora\Backend\Http\out;

if (!defined('STORA_API_BOOTSTRAPPED')) {
    http_response_code(404);
    exit;
}

final class ReportController
{
    public static function show(PDO $pdo): void
    {
        $sales = $pdo->query("SELECT DATE(created_at) day, SUM(total) total, COUNT(*) count FROM transactions WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) GROUP BY DATE(created_at) ORDER BY day")->fetchAll();
        out(['sales' => $sales]);
    }
}
