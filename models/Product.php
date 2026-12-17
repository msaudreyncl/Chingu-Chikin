<?php
/**
 * models/Product.php
 */

require_once __DIR__ . '/../config/database.php';

class Product
{
    // ── Read ─────────────────────────────────────────────────────

    /**
     * Returns available products, optionally filtered by category.
     * Each product includes base_price (minimum variant price).
     */
    public static function getAllByCategory(?int $categoryId = null): array
    {
        $pdo = Database::getConnection();
        $sql = 'SELECT p.*,
                       c.name AS category_name,
                       pv.base_price,
                       pv.label AS serving_label
                FROM products p
                INNER JOIN categories c ON c.category_id = p.category_id
                LEFT JOIN product_variants pv ON pv.variant_id = (
                    SELECT v.variant_id FROM product_variants v
                    WHERE v.product_id = p.product_id AND v.is_available = 1
                    ORDER BY v.base_price ASC, v.variant_id ASC LIMIT 1
                )
                WHERE p.is_available = 1 AND c.is_active = 1';
        $params = [];
        if ($categoryId !== null) {
            $sql    .= ' AND p.category_id = :cat_id';
            $params[':cat_id'] = $categoryId;
        }
        $sql .= ' ORDER BY c.display_order ASC, p.name ASC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Returns all products for admin (including unavailable ones).
     */
    public static function getAll(?int $categoryId = null): array
    {
        $pdo    = Database::getConnection();
        $sql    = 'SELECT p.*, c.name AS category_name,
                          MIN(pv.base_price) AS base_price
                   FROM products p
                   INNER JOIN categories c ON c.category_id = p.category_id
                   LEFT JOIN product_variants pv ON pv.product_id = p.product_id
                   WHERE 1=1';
        $params = [];
        if ($categoryId !== null) {
            $sql .= ' AND p.category_id = :cat_id';
            $params[':cat_id'] = $categoryId;
        }
        $sql .= ' GROUP BY p.product_id ORDER BY c.display_order ASC, p.name ASC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Returns a single product with its variants.
     */
    public static function findById(int $id): ?array
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT p.*, c.name AS category_name
             FROM products p
             INNER JOIN categories c ON c.category_id = p.category_id
             WHERE p.product_id = ?'
        );
        $stmt->execute([$id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$product) {
            return null;
        }

        // Attach variants
        $vStmt = $pdo->prepare(
            'SELECT * FROM product_variants WHERE product_id = ? AND is_available = 1 ORDER BY base_price ASC'
        );
        $vStmt->execute([$id]);
        $product['variants'] = $vStmt->fetchAll(PDO::FETCH_ASSOC);

        return $product;
    }

    /**
     * Returns featured products (all categories, ordered by cheapest base price).
     * Used for the homepage.
     */
    public static function getFeatured(int $limit = 6): array
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT p.*, c.name AS category_name, MIN(pv.base_price) AS base_price
             FROM products p
             INNER JOIN categories c ON c.category_id = p.category_id
             LEFT JOIN product_variants pv ON pv.product_id = p.product_id AND pv.is_available = 1
             WHERE p.is_available = 1 AND c.is_active = 1
             GROUP BY p.product_id
             ORDER BY p.product_id ASC
             LIMIT ?'
        );
        $stmt->execute([$limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ── Write ────────────────────────────────────────────────────

    public static function create(array $data): int
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO products (category_id, name, description, image_path, is_available)
             VALUES (:category_id, :name, :description, :image_path, :is_available)'
        );
        $stmt->execute([
            ':category_id'  => (int) $data['category_id'],
            ':name'         => $data['name'],
            ':description'  => $data['description'] ?? null,
            ':image_path'   => $data['image_path'] ?? 'public/assets/images/placeholder.jpg',
            ':is_available' => (int) ($data['is_available'] ?? 1),
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'UPDATE products
             SET category_id = :category_id, name = :name, description = :description,
                 image_path = :image_path, is_available = :is_available
             WHERE product_id = :id'
        );
        $stmt->execute([
            ':category_id'  => (int) $data['category_id'],
            ':name'         => $data['name'],
            ':description'  => $data['description'] ?? null,
            ':image_path'   => $data['image_path'] ?? 'public/assets/images/placeholder.jpg',
            ':is_available' => (int) ($data['is_available'] ?? 1),
            ':id'           => $id,
        ]);
    }

    public static function deactivate(int $id): void
    {
        $stmt = Database::getConnection()->prepare('UPDATE products SET is_available = 0 WHERE product_id = ?');
        $stmt->execute([$id]);
    }

    public static function delete(int $id): bool
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare('DELETE FROM products WHERE product_id = ?');
        $stmt->execute([$id]);
        return $stmt->rowCount() === 1;
    }
}
