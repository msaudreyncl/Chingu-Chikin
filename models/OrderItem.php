<?php
/**
 * models/OrderItem.php
 */

require_once __DIR__ . '/../config/database.php';

class OrderItem
{
    /**
     * Bulk-insert order items + their flavor allocations.
     * Note: Order::create() handles this inline in a transaction.
     * This model is provided as an explicit interface.
     */
    public static function createBulk(int $orderId, array $items): void
    {
        $pdo = Database::getConnection();

        $itemStmt = $pdo->prepare(
            'INSERT INTO order_items
             (order_id, variant_id, quantity, unit_price, flavor_surcharge, line_total)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $fStmt = $pdo->prepare(
            'INSERT INTO order_item_flavors
             (order_item_id, flavor_id, pieces_allocated, surcharge_per_piece, line_surcharge)
             VALUES (?, ?, ?, ?, ?)'
        );

        foreach ($items as $item) {
            $itemStmt->execute([
                $orderId,
                (int) $item['variant_id'],
                (int) $item['quantity'],
                (float) $item['unit_price'],
                (float) $item['item_surcharge'],
                (float) $item['line_total'],
            ]);
            $orderItemId = (int) $pdo->lastInsertId();

            if (!empty($item['flavors'])) {
                foreach ($item['flavors'] as $f) {
                    $lineSurcharge = (float) $f['pieces'] * (float) $f['surcharge_per_piece'];
                    $fStmt->execute([
                        $orderItemId,
                        (int) $f['flavor_id'],
                        (int) $f['pieces'],
                        (float) $f['surcharge_per_piece'],
                        $lineSurcharge,
                    ]);
                }
            }
        }
    }
}
