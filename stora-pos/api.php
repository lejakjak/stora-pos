<?php
declare(strict_types=1);

use Stora\Backend\Controllers\{
    DashboardController,
    ProductController,
    ReportController,
    StockController,
    TransactionController
};
use function Stora\Backend\Http\out;

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');

$method = $_SERVER['REQUEST_METHOD'];
if ($method === 'OPTIONS') {
    exit;
}

require __DIR__ . '/config.php';

define('STORA_API_BOOTSTRAPPED', true);
require __DIR__ . '/backend/helpers/response.php';
require __DIR__ . '/backend/helpers/request.php';
require __DIR__ . '/backend/helpers/upload.php';
require __DIR__ . '/backend/repositories/StockRepository.php';
require __DIR__ . '/backend/repositories/TransactionRepository.php';
require __DIR__ . '/backend/controllers/DashboardController.php';
require __DIR__ . '/backend/controllers/ProductController.php';
require __DIR__ . '/backend/controllers/ReportController.php';
require __DIR__ . '/backend/controllers/StockController.php';
require __DIR__ . '/backend/controllers/TransactionController.php';

$routes = [
    'GET' => [
        'dashboard' => [DashboardController::class, 'show'],
        'categories' => [ProductController::class, 'categories'],
        'products' => [ProductController::class, 'index'],
        'movements' => [StockController::class, 'movements'],
        'transactions' => [TransactionController::class, 'index'],
        'report' => [ReportController::class, 'show'],
    ],
    'POST' => [
        'upload-product-image' => [ProductController::class, 'uploadImage'],
        'products' => [ProductController::class, 'create'],
        'stock' => [StockController::class, 'update'],
        'checkout' => [TransactionController::class, 'checkout'],
    ],
    'PUT' => [
        'products' => [ProductController::class, 'update'],
    ],
    'DELETE' => [
        'products' => [ProductController::class, 'delete'],
    ],
];

$action = $_GET['action'] ?? '';

try {
    $handler = is_string($action) ? ($routes[$method][$action] ?? null) : null;
    if ($handler !== null) {
        $handler($pdo);
    }

    out(['error' => 'Endpoint tidak ditemukan.'], 404);
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $message = $e->getCode() === '23000'
        ? 'SKU sudah digunakan atau data masih memiliki relasi transaksi.'
        : 'Terjadi kesalahan database.';
    out(['error' => $message], 500);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    out(['error' => 'Terjadi kesalahan pada server.'], 500);
}
