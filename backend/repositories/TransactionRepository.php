<?php
declare(strict_types=1);

namespace Stora\Backend\Repositories;

use PDO;

if (!defined('STORA_API_BOOTSTRAPPED')) {
    http_response_code(404);
    exit;
}

final class TransactionRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function recent(): array
    {
        return $this->pdo->query("SELECT * FROM transactions ORDER BY id DESC LIMIT 100")->fetchAll();
    }

    public function insert(
        string $invoice,
        float $subtotal,
        float $discount,
        float $total,
        string $paymentMethod,
        float $paid,
        float $change
    ): int {
        $statement = $this->pdo->prepare(
            "INSERT INTO transactions(invoice_no,subtotal,discount,total,payment_method,paid,change_amount) VALUES(?,?,?,?,?,?,?)"
        );
        $statement->execute([$invoice, $subtotal, $discount, $total, $paymentMethod, $paid, $change]);
        return (int) $this->pdo->lastInsertId();
    }

    public function insertItem(int $transactionId, array $product, float $quantity, float $lineTotal): void
    {
        $this->pdo->prepare(
            "INSERT INTO transaction_items(transaction_id,product_id,product_name,sku,quantity,unit_price,line_total) VALUES(?,?,?,?,?,?,?)"
        )->execute([
            $transactionId,
            $product['id'],
            $product['name'],
            $product['sku'],
            $quantity,
            $product['selling_price'],
            $lineTotal,
        ]);
    }
}
