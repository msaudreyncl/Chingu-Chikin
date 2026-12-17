<?php
/**
 * models/Category.php
 */

require_once __DIR__ . '/../config/database.php';

class Category
{
    // ── Read ─────────────────────────────────────────────────────

    public static function getAll(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT * FROM categories ORDER BY display_order ASC, name ASC'
        );
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getActive(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT * FROM categories WHERE is_active = 1 ORDER BY display_order ASC, name ASC'
        );
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findById(int $id): ?array
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM categories WHERE category_id = ?');
        $stmt->execute([$id]);
        $row  = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    // ── Write ────────────────────────────────────────────────────

    public static function create(array $data): int
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO categories (name, description, image_path, display_order, is_active)
             VALUES (:name, :description, :image_path, :display_order, :is_active)'
        );
        $stmt->execute([
            ':name'          => $data['name'],
            ':description'   => $data['description'] ?? null,
            ':image_path'    => $data['image_path'] ?? null,
            ':display_order' => (int) ($data['display_order'] ?? 0),
            ':is_active'     => (int) ($data['is_active'] ?? 1),
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'UPDATE categories
             SET name = :name, description = :description, image_path = :image_path,
                 display_order = :display_order, is_active = :is_active
             WHERE category_id = :id'
        );
        $stmt->execute([
            ':name'          => $data['name'],
            ':description'   => $data['description'] ?? null,
            ':image_path'    => $data['image_path'] ?? null,
            ':display_order' => (int) ($data['display_order'] ?? 0),
            ':is_active'     => (int) ($data['is_active'] ?? 1),
            ':id'            => $id,
        ]);
    }

    public static function softDelete(int $id): void
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare('UPDATE categories SET is_active = 0 WHERE category_id = ?');
        $stmt->execute([$id]);
    }
}
