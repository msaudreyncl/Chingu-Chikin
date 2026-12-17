<?php
/**
 * models/Payment.php
 */

require_once __DIR__ . '/../config/database.php';

class Payment
{
    public static function create(int $orderId, float $amountDue): int
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO payments (order_id, method, status, amount_due)
             VALUES (?, \'cash_on_pickup\', \'pending\', ?)'
        );
        $stmt->execute([$orderId, $amountDue]);
        return (int) $pdo->lastInsertId();
    }

    public static function findByOrderId(int $orderId): ?array
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM payments WHERE order_id = ?');
        $stmt->execute([$orderId]);
        $row  = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public static function confirmCashPickup(int $orderId, int $adminId): bool
    {
        $stmt = Database::getConnection()->prepare(
            "UPDATE orders o INNER JOIN payments p ON p.order_id = o.order_id
             SET p.status = 'paid', p.amount_paid = p.amount_due,
                 p.paid_at = NOW(), p.collected_by = ?
             WHERE o.order_id = ? AND o.status = 'ready' AND p.status = 'pending'"
        );
        $stmt->execute([$adminId, $orderId]);
        return $stmt->rowCount() === 1;
    }
}
