<?php
declare(strict_types=1);

namespace Stora\Backend\Controllers;

use PDO;
use Stora\Backend\Repositories\{StockRepository, TransactionRepository};
use function Stora\Backend\Http\{body, out};

if (!defined('STORA_API_BOOTSTRAPPED')) {
    http_response_code(404);
    exit;
}

final class TransactionController
{
    public static function index(PDO $pdo): void
    {
        out((new TransactionRepository($pdo))->recent());
    }

    public static function checkout(PDO $pdo): void
    {
        $data = body();
        $items = $data['items'] ?? [];
        $paymentMethod = $data['payment_method'] ?? 'Tunai';
        if (!is_array($items) || count($items) === 0) {
            out(['error' => 'Keranjang masih kosong.'], 422);
        }
        if (!in_array($paymentMethod, ['Tunai', 'QRIS', 'Transfer Bank', 'Kartu Debit'], true)) {
            out(['error' => 'Metode pembayaran tidak valid.'], 422);
        }

        $quantities = [];
        foreach ($items as $item) {
            if (!is_array($item)) {
                out(['error' => 'Item transaksi tidak valid.'], 422);
            }
            $productId = (int) ($item['product_id'] ?? 0);
            $quantity = (float) ($item['quantity'] ?? 0);
            if ($productId < 1 || $quantity <= 0) {
                out(['error' => 'Item transaksi tidak valid.'], 422);
            }
            $quantities[$productId] = ($quantities[$productId] ?? 0) + $quantity;
        }

        $stock = new StockRepository($pdo);
        $transactions = new TransactionRepository($pdo);
        $pdo->beginTransaction();

        $subtotal = 0;
        $validated = [];
        foreach ($quantities as $productId => $quantity) {
            $product = $stock->lockCheckoutProduct($productId);
            if (!$product) {
                $pdo->rollBack();
                out(['error' => 'Produk tidak ditemukan.'], 404);
            }
            if ((float) $product['stock'] < $quantity) {
                $pdo->rollBack();
                out(['error' => 'Stok tidak cukup untuk ' . $product['name'] . '.'], 422);
            }

            $lineTotal = $quantity * (float) $product['selling_price'];
            $subtotal += $lineTotal;
            $validated[] = ['product' => $product, 'quantity' => $quantity, 'line_total' => $lineTotal];
        }

        $discount = (float) ($data['discount'] ?? 0);
        if ($discount < 0 || $discount > $subtotal) {
            $pdo->rollBack();
            out(['error' => 'Diskon tidak boleh negatif atau melebihi subtotal.'], 422);
        }

        $total = $subtotal - $discount;
        if ($paymentMethod === 'Tunai') {
            if (!array_key_exists('paid', $data) || !is_numeric($data['paid'])) {
                $pdo->rollBack();
                out(['error' => 'Uang diterima harus diisi dengan nominal yang valid.'], 422);
            }
            $paid = (float) $data['paid'];
            if ($paid < $total) {
                $pdo->rollBack();
                out(['error' => 'Uang diterima kurang dari total pembayaran.'], 422);
            }
        } else {
            $paid = $total;
        }

        $invoice = 'STR-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $change = $paymentMethod === 'Tunai' ? max(0, $paid - $total) : 0;
        $transactionId = $transactions->insert($invoice, $subtotal, $discount, $total, $paymentMethod, $paid, $change);

        foreach ($validated as $item) {
            $product = $item['product'];
            $productId = (int) $product['id'];
            $quantity = $item['quantity'];

            $transactions->insertItem($transactionId, $product, $quantity, $item['line_total']);
            $stock->decreaseStock($productId, $quantity);
            $stock->recordSale($productId, $quantity, $invoice);
        }

        $pdo->commit();
        out([
            'message' => 'Transaksi berhasil disimpan.',
            'invoice_no' => $invoice,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => $total,
            'change' => $change,
        ]);
    }
}
