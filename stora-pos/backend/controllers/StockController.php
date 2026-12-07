<?php
declare(strict_types=1);

namespace Stora\Backend\Controllers;

use PDO;
use Stora\Backend\Repositories\StockRepository;
use function Stora\Backend\Http\{body, cleanText, out};

if (!defined('STORA_API_BOOTSTRAPPED')) {
    http_response_code(404);
    exit;
}

final class StockController
{
    public static function update(PDO $pdo): void
    {
        $data = body();
        $productId = (int) ($data['product_id'] ?? 0);
        $quantity = (float) ($data['quantity'] ?? 0);
        $type = $data['type'] ?? 'Masuk';
        $note = cleanText($data['note'] ?? '', 255);
        if ($productId < 1 || $quantity <= 0 || !in_array($type, ['Masuk', 'Keluar', 'Penyesuaian'], true)) {
            out(['error' => 'Data pergerakan stok tidak valid.'], 422);
        }

        $stock = new StockRepository($pdo);
        $pdo->beginTransaction();
        $product = $stock->lockStock($productId);
        if (!$product) {
            $pdo->rollBack();
            out(['error' => 'Produk tidak ditemukan.'], 404);
        }

        $currentStock = (float) $product['stock'];
        $newStock = match ($type) {
            'Masuk' => $currentStock + $quantity,
            'Keluar' => $currentStock - $quantity,
            'Penyesuaian' => $quantity,
        };
        if ($newStock < 0) {
            $pdo->rollBack();
            out(['error' => 'Stok tidak mencukupi untuk pengeluaran tersebut.'], 422);
        }

        $stock->setStock($productId, $newStock);
        $stock->recordMovement($productId, $type, $quantity, $note);
        $pdo->commit();

        out(['message' => 'Stok berhasil diperbarui.', 'stock' => $newStock]);
    }

    public static function movements(PDO $pdo): void
    {
        out((new StockRepository($pdo))->recentMovements());
    }
}
