<?php
/**
 * models/Order.php
 */

require_once __DIR__ . '/../config/database.php';

class Order
{
    /**
     * Generates a unique order reference: CC-YYYYMMDD-NNNN
     */
    public static function generateReference(): string
    {
        $pdo  = Database::getConnection();
        $date = date('Ymd');
        $like = 'CC-' . $date . '-%';
        $stmt = $pdo->prepare(
            'SELECT MAX(order_reference) FROM orders WHERE order_reference LIKE ?'
        );
        $stmt->execute([$like]);
        $max = $stmt->fetchColumn();
        $seq = 1;
        if ($max) {
            $parts = explode('-', $max);
            $seq   = (int) end($parts) + 1;
        }
        return 'CC-' . $date . '-' . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Full transactional order creation.
     *
     * @param array      $data      pickup_name, pickup_contact, pickup_type,
     *                              preferred_pickup_time, notes, user_id
     * @param array      $cartItems Items from $_SESSION['cart']
     * @param array|null $promo     Applied promo from $_SESSION['promo'] or null
     * @return int  New order_id
     */
    public static function create(array $data, array $cartItems, ?array $promo): int
    {
        $pdo = Database::getConnection();
        $pdo->beginTransaction();

        try {
            $subtotal = 0.0;
            foreach ($cartItems as $item) {
                $subtotal += (float) $item['line_total'];
            }

            $discountAmount = 0.0;
            $promoCodeId    = null;
            if ($promo) {
                $discountAmount = (float) $promo['discount_amount'];
                $promoCodeId    = (int) $promo['promo_code_id'];
            }
            $totalAmount = max(0.0, $subtotal - $discountAmount);

            $reference = self::generateReference();

            // 1. INSERT orders
            $stmt = $pdo->prepare(
                'INSERT INTO orders
                 (user_id, order_reference, status, pickup_name, pickup_contact, pickup_type,
                  preferred_pickup_time, promo_code_id, discount_amount, subtotal, total_amount, notes)
                 VALUES
                 (:user_id, :ref, \'pending\', :pickup_name, :pickup_contact, :pickup_type,
                  :pickup_time, :promo_id, :discount, :subtotal, :total, :notes)'
            );
            $stmt->execute([
                ':user_id'      => (int) $data['user_id'],
                ':ref'          => $reference,
                ':pickup_name'  => $data['pickup_name'],
                ':pickup_contact'=> $data['pickup_contact'],
                ':pickup_type'  => $data['pickup_type'],
                ':pickup_time'  => $data['preferred_pickup_time'] ?? null,
                ':promo_id'     => $promoCodeId,
                ':discount'     => $discountAmount,
                ':subtotal'     => $subtotal,
                ':total'        => $totalAmount,
                ':notes'        => $data['notes'] ?? null,
            ]);
            $orderId = (int) $pdo->lastInsertId();

            // 2. INSERT order_items + order_item_flavors
            foreach ($cartItems as $item) {
                $flavorSurcharge = (float) $item['item_surcharge'];
                $lineTotal       = (float) $item['line_total'];
                $itemStmt        = $pdo->prepare(
                    'INSERT INTO order_items
                     (order_id, variant_id, quantity, unit_price, flavor_surcharge, line_total)
                     VALUES (?, ?, ?, ?, ?, ?)'
                );
                $itemStmt->execute([
                    $orderId,
                    (int) $item['variant_id'],
                    (int) $item['quantity'],
                    (float) $item['unit_price'],
                    $flavorSurcharge,
                    $lineTotal,
                ]);
                $orderItemId = (int) $pdo->lastInsertId();

                // Flavors
                if (!empty($item['flavors'])) {
                    $fStmt = $pdo->prepare(
                        'INSERT INTO order_item_flavors
                         (order_item_id, flavor_id, pieces_allocated, surcharge_per_piece, line_surcharge)
                         VALUES (?, ?, ?, ?, ?)'
                    );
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

            // 3. INSERT payment
            $pStmt = $pdo->prepare(
                'INSERT INTO payments (order_id, method, status, amount_due)
                 VALUES (?, \'cash_on_pickup\', \'pending\', ?)'
            );
            $pStmt->execute([$orderId, $totalAmount]);

            // 4. Promo code use
            if ($promo && $promoCodeId) {
                $puStmt = $pdo->prepare(
                    'INSERT INTO promo_code_uses (promo_code_id, user_id, order_id) VALUES (?, ?, ?)'
                );
                $puStmt->execute([$promoCodeId, (int) $data['user_id'], $orderId]);

                $incStmt = $pdo->prepare(
                    'UPDATE promo_codes SET times_used = times_used + 1 WHERE promo_code_id = ?'
                );
                $incStmt->execute([$promoCodeId]);
            }

            $pdo->commit();
            return $orderId;

        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    // ── Read ─────────────────────────────────────────────────────

    public static function findById(int $id): ?array
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM orders WHERE order_id = ?');
        $stmt->execute([$id]);
        $row  = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Returns full order detail: order + items + variants + flavors + payment.
     */
    public static function findDetailById(int $id): ?array
    {
        $pdo  = Database::getConnection();

        // Order row
        $oStmt = $pdo->prepare(
            'SELECT o.*, u.name AS customer_name, u.email AS customer_email,
                    pc.code AS promo_code
             FROM orders o
             INNER JOIN users u ON u.user_id = o.user_id
             LEFT JOIN promo_codes pc ON pc.promo_code_id = o.promo_code_id
             WHERE o.order_id = ?'
        );
        $oStmt->execute([$id]);
        $order = $oStmt->fetch(PDO::FETCH_ASSOC);
        if (!$order) {
            return null;
        }

        // Items
        $iStmt = $pdo->prepare(
            'SELECT oi.*, pv.label AS variant_label, p.name AS product_name, p.product_id
             FROM order_items oi
             INNER JOIN product_variants pv ON pv.variant_id = oi.variant_id
             INNER JOIN products p ON p.product_id = pv.product_id
             WHERE oi.order_id = ?
             ORDER BY oi.order_item_id ASC'
        );
        $iStmt->execute([$id]);
        $items = $iStmt->fetchAll(PDO::FETCH_ASSOC);

        // Flavors per item
        $fStmt = $pdo->prepare(
            'SELECT oif.*, f.name AS flavor_name, f.is_premium
             FROM order_item_flavors oif
             INNER JOIN flavors f ON f.flavor_id = oif.flavor_id
             WHERE oif.order_item_id = ?
             ORDER BY oif.pieces_allocated DESC'
        );
        foreach ($items as &$item) {
            $fStmt->execute([(int) $item['order_item_id']]);
            $item['flavors'] = $fStmt->fetchAll(PDO::FETCH_ASSOC);
        }
        unset($item);

        // Payment
        $pStmt = $pdo->prepare('SELECT * FROM payments WHERE order_id = ?');
        $pStmt->execute([$id]);
        $payment = $pStmt->fetch(PDO::FETCH_ASSOC);

        $order['items']   = $items;
        $order['payment'] = $payment ?: null;

        return $order;
    }

    public static function findByUserId(int $userId): array
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT o.*, p.status AS payment_status
             FROM orders o
             LEFT JOIN payments p ON p.order_id = o.order_id
             WHERE o.user_id = ?
             ORDER BY o.created_at DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findByReferenceAndName(string $ref, string $name): ?array
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT * FROM orders
             WHERE order_reference = ? AND LOWER(pickup_name) = LOWER(?)'
        );
        $stmt->execute([strtoupper(trim($ref)), trim($name)]);
        $row  = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public static function updateStatus(int $orderId, string $status): void
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare('UPDATE orders SET status = ? WHERE order_id = ?');
        $stmt->execute([$status, $orderId]);
    }

    /**
     * Cancel an order. Only cancels if current status is in $allowedStatuses.
     */
    public static function cancel(
        int $orderId,
        int $cancelledBy,
        string $reason,
        array $allowedStatuses
    ): bool {
        $pdo  = Database::getConnection();

        // Check current status
        $check = $pdo->prepare('SELECT status, promo_code_id FROM orders WHERE order_id = ?');
        $check->execute([$orderId]);
        $order = $check->fetch(PDO::FETCH_ASSOC);
        if (!$order || !in_array($order['status'], $allowedStatuses, true)) {
            return false;
        }

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare(
                'UPDATE orders
                 SET status = \'cancelled\', cancelled_by = ?, cancelled_at = NOW(), cancellation_reason = ?
                 WHERE order_id = ?'
            );
            $stmt->execute([$cancelledBy, $reason, $orderId]);

            $pdo->prepare('UPDATE payments SET status = \'cancelled\' WHERE order_id = ?')
                ->execute([$orderId]);

            if ($order['promo_code_id']) {
                $pdo->prepare('DELETE FROM promo_code_uses WHERE order_id = ?')
                    ->execute([$orderId]);
                $pdo->prepare(
                    'UPDATE promo_codes SET times_used = GREATEST(times_used - 1, 0) WHERE promo_code_id = ?'
                )->execute([$order['promo_code_id']]);
            }

            $pdo->commit();
            return true;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    // ── Reports ──────────────────────────────────────────────────

    public static function getSummary(string $dateFrom, string $dateTo): array
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT
               COUNT(*) AS total_orders,
               SUM(CASE WHEN status = \'completed\' THEN 1 ELSE 0 END) AS completed_count,
               COALESCE(SUM(CASE WHEN status = \'completed\' THEN total_amount ELSE 0 END), 0) AS total_revenue,
               COALESCE(AVG(CASE WHEN status = \'completed\' THEN total_amount END), 0) AS avg_order_value
             FROM orders
             WHERE created_at BETWEEN :from AND :to'
        );
        $stmt->execute([':from' => $dateFrom . ' 00:00:00', ':to' => $dateTo . ' 23:59:59']);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    public static function getTopProducts(string $dateFrom, string $dateTo, int $limit = 10): array
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT p.name AS product_name,
                    SUM(oi.quantity) AS total_qty,
                    SUM(oi.line_total) AS total_revenue
             FROM order_items oi
             INNER JOIN product_variants pv ON pv.variant_id = oi.variant_id
             INNER JOIN products p ON p.product_id = pv.product_id
             INNER JOIN orders o ON o.order_id = oi.order_id
             WHERE o.created_at BETWEEN :from AND :to
               AND o.status = \'completed\'
             GROUP BY p.product_id, p.name
             ORDER BY total_qty DESC
             LIMIT :lim'
        );
        $stmt->bindValue(':from', $dateFrom . ' 00:00:00');
        $stmt->bindValue(':to', $dateTo . ' 23:59:59');
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getCategoryRevenue(string $dateFrom, string $dateTo): array
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT c.name AS category_name, SUM(oi.line_total) AS total_revenue
             FROM order_items oi
             INNER JOIN product_variants pv ON pv.variant_id = oi.variant_id
             INNER JOIN products p ON p.product_id = pv.product_id
             INNER JOIN categories c ON c.category_id = p.category_id
             INNER JOIN orders o ON o.order_id = oi.order_id
             WHERE o.created_at BETWEEN :from AND :to
               AND o.status = \'completed\'
             GROUP BY c.category_id, c.name
             ORDER BY total_revenue DESC'
        );
        $stmt->execute([':from' => $dateFrom . ' 00:00:00', ':to' => $dateTo . ' 23:59:59']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getWeeklyTrend(int $days = 7): array
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT DATE(created_at) AS day, SUM(total_amount) AS revenue
             FROM orders
             WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL :days DAY)
               AND status = \'completed\'
             GROUP BY DATE(created_at)
             ORDER BY day ASC'
        );
        $stmt->bindValue(':days', $days, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ── Admin / Staff list ────────────────────────────────────────

    public static function getAllWithFilters(array $filters = []): array
    {
        $pdo    = Database::getConnection();
        $sql    = 'SELECT o.*, u.name AS customer_name, p.status AS payment_status
                   FROM orders o
                   INNER JOIN users u ON u.user_id = o.user_id
                   LEFT JOIN payments p ON p.order_id = o.order_id
                   WHERE 1=1';
        $params = [];

        if (!empty($filters['status'])) {
            $sql .= ' AND o.status = :status';
            $params[':status'] = $filters['status'];
        }
        if (!empty($filters['date_from'])) {
            $sql .= ' AND DATE(o.created_at) >= :date_from';
            $params[':date_from'] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $sql .= ' AND DATE(o.created_at) <= :date_to';
            $params[':date_to'] = $filters['date_to'];
        }

        $sql .= ' ORDER BY o.created_at DESC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getTodaysOrders(): array
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT o.*, u.name AS customer_name, p.status AS payment_status
             FROM orders o
             INNER JOIN users u ON u.user_id = o.user_id
             LEFT JOIN payments p ON p.order_id = o.order_id
             WHERE DATE(o.created_at) = CURDATE()
             ORDER BY o.created_at ASC'
        );
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
