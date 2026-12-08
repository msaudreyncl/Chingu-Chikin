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

    /**
     * Mark a payment as paid and record who collected it.
     */
    public static function updateStatus(int $orderId, string $status, ?int $collectedBy = null): void
    {
        $pdo  = Database::getConnection();
        if ($status === 'paid' && $collectedBy !== null) {
            $stmt = $pdo->prepare(
                'UPDATE payments
                 SET status = ?, amount_paid = amount_due, paid_at = NOW(), collected_by = ?
                 WHERE order_id = ?'
            );
            $stmt->execute([$status, $collectedBy, $orderId]);
        } else {
            $stmt = $pdo->prepare('UPDATE payments SET status = ? WHERE order_id = ?');
            $stmt->execute([$status, $orderId]);
        }
    }
}
