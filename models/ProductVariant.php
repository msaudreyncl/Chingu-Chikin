<?php
/**
 * models/ProductVariant.php
 */

require_once __DIR__ . '/../config/database.php';

class ProductVariant
{
    // ── Read ─────────────────────────────────────────────────────

    public static function getByProductId(int $productId): array
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT * FROM product_variants
             WHERE product_id = ? AND is_available = 1
             ORDER BY base_price ASC'
        );
        $stmt->execute([$productId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getAllByProductId(int $productId): array
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT * FROM product_variants WHERE product_id = ? ORDER BY base_price ASC'
        );
        $stmt->execute([$productId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findById(int $id): ?array
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM product_variants WHERE variant_id = ?');
        $stmt->execute([$id]);
        $row  = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    // ── Write ────────────────────────────────────────────────────

    public static function create(array $data): int
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO product_variants (product_id, label, piece_count, base_price, max_flavors, is_available)
             VALUES (:product_id, :label, :piece_count, :base_price, :max_flavors, :is_available)'
        );
        $stmt->execute([
            ':product_id'   => (int) $data['product_id'],
            ':label'        => $data['label'],
            ':piece_count'  => (int) ($data['piece_count'] ?? 0),
            ':base_price'   => (float) $data['base_price'],
            ':max_flavors'  => (int) ($data['max_flavors'] ?? 0),
            ':is_available' => (int) ($data['is_available'] ?? 1),
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'UPDATE product_variants
             SET label = :label, piece_count = :piece_count, base_price = :base_price,
                 max_flavors = :max_flavors, is_available = :is_available
             WHERE variant_id = :id'
        );
        $stmt->execute([
            ':label'        => $data['label'],
            ':piece_count'  => (int) ($data['piece_count'] ?? 0),
            ':base_price'   => (float) $data['base_price'],
            ':max_flavors'  => (int) ($data['max_flavors'] ?? 0),
            ':is_available' => (int) ($data['is_available'] ?? 1),
            ':id'           => $id,
        ]);
    }

    /**
     * Hard-delete if no order references exist.
     */
    public static function delete(int $id): bool
    {
        $pdo  = Database::getConnection();
        // Check for order references
        $check = $pdo->prepare('SELECT COUNT(*) FROM order_items WHERE variant_id = ?');
        $check->execute([$id]);
        if ((int) $check->fetchColumn() > 0) {
            return false;
        }
        $stmt = $pdo->prepare('DELETE FROM product_variants WHERE variant_id = ?');
        $stmt->execute([$id]);
        return true;
    }
}
