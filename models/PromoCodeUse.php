<?php
/**
 * models/PromoCodeUse.php
 */

require_once __DIR__ . '/../config/database.php';

class PromoCodeUse
{
    public static function create(int $promoId, int $userId, int $orderId): void
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO promo_code_uses (promo_code_id, user_id, order_id) VALUES (?, ?, ?)'
        );
        $stmt->execute([$promoId, $userId, $orderId]);
    }

    public static function countByUser(int $promoId, int $userId): int
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT COUNT(*) FROM promo_code_uses WHERE promo_code_id = ? AND user_id = ?'
        );
        $stmt->execute([$promoId, $userId]);
        return (int) $stmt->fetchColumn();
    }

    public static function deleteByOrderId(int $orderId): void
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare('DELETE FROM promo_code_uses WHERE order_id = ?');
        $stmt->execute([$orderId]);
    }
}
