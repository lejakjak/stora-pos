<?php
declare(strict_types=1);

namespace Stora\Backend\Controllers;

use PDO;
use RuntimeException;
use function Stora\Backend\Http\{body, cleanText, out};
use function Stora\Backend\Upload\uploadProductImage;

if (!defined('STORA_API_BOOTSTRAPPED')) {
    http_response_code(404);
    exit;
}

final class ProductController
{
    public static function categories(PDO $pdo): void
    {
        out($pdo->query("SELECT id,name FROM categories ORDER BY name")->fetchAll());
    }

    public static function index(PDO $pdo): void
    {
        $query = cleanText($_GET['q'] ?? '', 100);
        $sql = "SELECT p.*,c.name category FROM products p LEFT JOIN categories c ON c.id=p.category_id";
        $params = [];
        if ($query !== '') {
            $sql .= " WHERE p.name LIKE ? OR p.sku LIKE ? OR p.barcode LIKE ?";
            $params = ["%$query%", "%$query%", "%$query%"];
        }
        $sql .= " ORDER BY p.name";

        $statement = $pdo->prepare($sql);
        $statement->execute($params);
        out($statement->fetchAll());
    }

    public static function create(PDO $pdo): void
    {
        $data = body();
        $name = cleanText($data['name'] ?? '');
        $sku = cleanText($data['sku'] ?? '', 40);
        $price = (float) ($data['selling_price'] ?? -1);
        $cost = (float) ($data['cost_price'] ?? -1);
        $stock = (float) ($data['stock'] ?? -1);
        if ($name === '' || $sku === '' || $price < 0 || $cost < 0 || $stock < 0) {
            out(['error' => 'Nama, SKU, harga, dan stok harus diisi dengan nilai yang valid.'], 422);
        }

        $statement = $pdo->prepare(
            "INSERT INTO products (sku,barcode,name,category_id,cost_price,selling_price,stock,unit,min_stock,expiry_date,supplier) VALUES (?,?,?,?,?,?,?,?,?,?,?)"
        );
        $statement->execute([
            $sku,
            cleanText($data['barcode'] ?? '', 80),
            $name,
            (int) ($data['category_id'] ?? 0) ?: null,
            $cost,
            $price,
            $stock,
            cleanText($data['unit'] ?? 'pcs', 30),
            (float) ($data['min_stock'] ?? 0),
            ($data['expiry_date'] ?? '') ?: null,
            cleanText($data['supplier'] ?? '', 120),
        ]);

        out(['message' => 'Produk berhasil ditambahkan.', 'id' => $pdo->lastInsertId()], 201);
    }

    public static function update(PDO $pdo): void
    {
        $data = body();
        $id = (int) ($data['id'] ?? 0);
        if ($id < 1 || cleanText($data['name'] ?? '') === '' || cleanText($data['sku'] ?? '') === '') {
            out(['error' => 'Data produk belum lengkap.'], 422);
        }

        $statement = $pdo->prepare(
            "UPDATE products SET sku=?,barcode=?,name=?,category_id=?,cost_price=?,selling_price=?,stock=?,unit=?,min_stock=?,expiry_date=?,supplier=? WHERE id=?"
        );
        $statement->execute([
            cleanText($data['sku'], 40),
            cleanText($data['barcode'] ?? '', 80),
            cleanText($data['name']),
            (int) ($data['category_id'] ?? 0) ?: null,
            (float) $data['cost_price'],
            (float) $data['selling_price'],
            (float) $data['stock'],
            cleanText($data['unit'] ?? 'pcs', 30),
            (float) ($data['min_stock'] ?? 0),
            ($data['expiry_date'] ?? '') ?: null,
            cleanText($data['supplier'] ?? '', 120),
            $id,
        ]);

        out(['message' => 'Produk berhasil diperbarui.']);
    }

    public static function delete(PDO $pdo): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $statement = $pdo->prepare("DELETE FROM products WHERE id=?");
        $statement->execute([$id]);
        out(['message' => 'Produk berhasil dihapus.']);
    }

    public static function uploadImage(PDO $pdo): void
    {
        $productId = (int) ($_POST['product_id'] ?? 0);
        if ($productId < 1) {
            out(['error' => 'ID produk tidak valid.'], 422);
        }
        if (!isset($_FILES['image'])) {
            out(['error' => 'Pilih gambar produk terlebih dahulu.'], 422);
        }

        $check = $pdo->prepare("SELECT id FROM products WHERE id = ?");
        $check->execute([$productId]);
        if (!$check->fetch()) {
            out(['error' => 'Produk tidak ditemukan.'], 404);
        }

        try {
            $imagePath = uploadProductImage($_FILES['image']);

            $update = $pdo->prepare("UPDATE products SET image = ? WHERE id = ?");
            $update->execute([$imagePath, $productId]);

            out([
                'message' => 'Foto produk berhasil disimpan.',
                'image' => $imagePath,
            ]);
        } catch (RuntimeException $e) {
            out(['error' => $e->getMessage()], 422);
        }
    }
}
