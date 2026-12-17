<?php
/**
 * models/Flavor.php
 */

require_once __DIR__ . '/../config/database.php';

class Flavor
{
    // ── Read ─────────────────────────────────────────────────────

    public static function getAll(): array
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM flavors ORDER BY is_premium ASC, name ASC');
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getActive(): array
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT * FROM flavors WHERE is_active = 1 ORDER BY is_premium ASC, name ASC'
        );
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findById(int $id): ?array
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM flavors WHERE flavor_id = ?');
        $stmt->execute([$id]);
        $row  = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Returns all active flavors linked to a product via product_flavors.
     */
    public static function getByProductId(int $productId): array
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT f.*
             FROM flavors f
             INNER JOIN product_flavors pf ON pf.flavor_id = f.flavor_id
             WHERE pf.product_id = ? AND f.is_active = 1
             ORDER BY f.is_premium ASC, f.name ASC'
        );
        $stmt->execute([$productId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ── Write ────────────────────────────────────────────────────

    public static function create(array $data): int
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO flavors (name, is_premium, surcharge_amount, is_active)
             VALUES (:name, :is_premium, :surcharge_amount, :is_active)'
        );
        $stmt->execute([
            ':name'             => $data['name'],
            ':is_premium'       => (int) ($data['is_premium'] ?? 0),
            ':surcharge_amount' => (float) ($data['surcharge_amount'] ?? 0.00),
            ':is_active'        => (int) ($data['is_active'] ?? 1),
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'UPDATE flavors
             SET name = :name, is_premium = :is_premium,
                 surcharge_amount = :surcharge_amount, is_active = :is_active
             WHERE flavor_id = :id'
        );
        $stmt->execute([
            ':name'             => $data['name'],
            ':is_premium'       => (int) ($data['is_premium'] ?? 0),
            ':surcharge_amount' => (float) ($data['surcharge_amount'] ?? 0.00),
            ':is_active'        => (int) ($data['is_active'] ?? 1),
            ':id'               => $id,
        ]);
    }

    public static function softDelete(int $id): void
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare('UPDATE flavors SET is_active = 0 WHERE flavor_id = ?');
        $stmt->execute([$id]);
    }

    // ── Product-flavor assignments ───────────────────────────────

    public static function assignToProduct(int $productId, int $flavorId): void
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'INSERT IGNORE INTO product_flavors (product_id, flavor_id) VALUES (?, ?)'
        );
        $stmt->execute([$productId, $flavorId]);
    }

    public static function unassignFromProduct(int $productId, int $flavorId): void
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'DELETE FROM product_flavors WHERE product_id = ? AND flavor_id = ?'
        );
        $stmt->execute([$productId, $flavorId]);
    }

    // ── Reports ──────────────────────────────────────────────────

    public static function getPopularFlavors(string $dateFrom, string $dateTo): array
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT f.name, SUM(oif.pieces_allocated) AS total_pieces
             FROM order_item_flavors oif
             INNER JOIN flavors f ON f.flavor_id = oif.flavor_id
             INNER JOIN order_items oi ON oi.order_item_id = oif.order_item_id
             INNER JOIN orders o ON o.order_id = oi.order_id
             WHERE o.created_at BETWEEN :from AND :to
               AND o.status = \'completed\'
             GROUP BY f.flavor_id, f.name
             ORDER BY total_pieces DESC'
        );
        $stmt->execute([':from' => $dateFrom . ' 00:00:00', ':to' => $dateTo . ' 23:59:59']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
