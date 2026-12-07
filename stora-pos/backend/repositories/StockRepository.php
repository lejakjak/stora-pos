<?php
declare(strict_types=1);

namespace Stora\Backend\Repositories;

use PDO;

if (!defined('STORA_API_BOOTSTRAPPED')) {
    http_response_code(404);
    exit;
}

final class StockRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function lockStock(int $productId): array|false
    {
        $statement = $this->pdo->prepare("SELECT stock FROM products WHERE id=? FOR UPDATE");
        $statement->execute([$productId]);
        return $statement->fetch();
    }

    public function lockCheckoutProduct(int $productId): array|false
    {
        $statement = $this->pdo->prepare("SELECT id,sku,name,selling_price,stock FROM products WHERE id=? FOR UPDATE");
        $statement->execute([$productId]);
        return $statement->fetch();
    }

    public function setStock(int $productId, float $newStock): void
    {
        $this->pdo->prepare("UPDATE products SET stock=? WHERE id=?")->execute([$newStock, $productId]);
    }

    public function decreaseStock(int $productId, float $quantity): void
    {
        $this->pdo->prepare("UPDATE products SET stock=stock-? WHERE id=?")->execute([$quantity, $productId]);
    }

    public function recordMovement(int $productId, string $type, float $quantity, string $note): void
    {
        $this->pdo->prepare("INSERT INTO stock_movements(product_id,movement_type,quantity,note) VALUES(?,?,?,?)")
            ->execute([$productId, $type, $quantity, $note]);
    }

    public function recordSale(int $productId, float $quantity, string $invoice): void
    {
        $this->pdo->prepare("INSERT INTO stock_movements(product_id,movement_type,quantity,note) VALUES(?,'Penjualan',?,?)")
            ->execute([$productId, $quantity, 'Transaksi ' . $invoice]);
    }

    public function recentMovements(): array
    {
        return $this->pdo->query("SELECT m.*,p.name,p.sku,p.unit FROM stock_movements m JOIN products p ON p.id=m.product_id ORDER BY m.id DESC LIMIT 100")
            ->fetchAll();
    }
}
