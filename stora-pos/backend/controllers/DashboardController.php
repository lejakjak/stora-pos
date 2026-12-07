<?php
declare(strict_types=1);

namespace Stora\Backend\Controllers;

use PDO;
use function Stora\Backend\Http\out;

if (!defined('STORA_API_BOOTSTRAPPED')) {
    http_response_code(404);
    exit;
}

final class DashboardController
{
    public static function show(PDO $pdo): void
    {
        $today = $pdo->query("SELECT COALESCE(SUM(total),0) sales, COUNT(*) transactions FROM transactions WHERE DATE(created_at)=CURDATE()")->fetch();
        $counts = $pdo->query("SELECT COUNT(*) total_products, SUM(stock <= min_stock AND stock > 0) low_stock, SUM(stock <= 0) out_stock, COALESCE(SUM(stock*cost_price),0) inventory_value FROM products")->fetch();
        $recent = $pdo->query("SELECT invoice_no,total,payment_method,created_at FROM transactions ORDER BY id DESC LIMIT 6")->fetchAll();
        $alerts = $pdo->query("SELECT name,stock,unit,min_stock FROM products WHERE stock <= min_stock ORDER BY stock ASC LIMIT 6")->fetchAll();
        $best = $pdo->query("SELECT product_name,SUM(quantity) qty, SUM(line_total) revenue FROM transaction_items GROUP BY product_id,product_name ORDER BY qty DESC LIMIT 5")->fetchAll();
        $payments = $pdo->query("SELECT payment_method, COUNT(*) transactions, COALESCE(SUM(total),0) amount FROM transactions WHERE DATE(created_at)=CURDATE() GROUP BY payment_method ORDER BY amount DESC")->fetchAll();

        out([
            'today' => $today,
            'counts' => $counts,
            'recent' => $recent,
            'alerts' => $alerts,
            'best' => $best,
            'payments' => $payments,
        ]);
    }
}
