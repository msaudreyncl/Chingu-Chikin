<?php
/**
 * models/Order.php
 */

require_once __DIR__ . '/Payment.php';

class Order
{
    private static function generateReference(): string
    {
        return 'CC-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(4)));
    }

    /**
     * Full transactional order creation.
     *
     * @param array      $data      pickup_name, pickup_contact, pickup_type,
     *                              preferred_pickup_time, notes, user_id
     * @param array      $cartItems Items from $_SESSION['cart']
     * @return int  New order_id
     */
    public static function create(array $data, array $cartItems): int
    {
        $pdo = Database::getConnection();
        $pdo->beginTransaction();

        try {
            $subtotal = 0.0;
            foreach ($cartItems as $item) {
                $subtotal += (float) $item['line_total'];
            }

            $totalAmount = $subtotal;
            $reference = self::generateReference();

            // 1. INSERT orders
            $stmt = $pdo->prepare(
                'INSERT INTO orders
                 (user_id, order_reference, status, pickup_name, pickup_contact, pickup_type,
                  preferred_pickup_time, subtotal, total_amount, notes)
                 VALUES
                 (:user_id, :ref, \'pending\', :pickup_name, :pickup_contact, :pickup_type,
                  :pickup_time, :subtotal, :total, :notes)'
            );
            $stmt->execute([
                ':user_id'      => (int) $data['user_id'],
                ':ref'          => $reference,
                ':pickup_name'  => $data['pickup_name'],
                ':pickup_contact'=> $data['pickup_contact'],
                ':pickup_type'  => $data['pickup_type'],
                ':pickup_time'  => $data['preferred_pickup_time'] ?? null,
                ':subtotal'     => $subtotal,
                ':total'        => $totalAmount,
                ':notes'        => $data['notes'] ?? null,
            ]);
            $orderId = (int) $pdo->lastInsertId();

            $itemStmt = $pdo->prepare(
                'INSERT INTO order_items (order_id, variant_id, variant_label, quantity, unit_price, line_total)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            foreach ($cartItems as $item) {
                $itemStmt->execute([
                    $orderId,
                    (int) $item['variant_id'],
                    $item['variant_label'],
                    (int) $item['quantity'],
                    (float) $item['unit_price'],
                    (float) $item['line_total'],
                ]);
            }

            Payment::create($orderId, $totalAmount);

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
     * Returns full order detail: order + items + variants + payment.
     */
    public static function findDetailById(int $id): ?array
    {
        $pdo  = Database::getConnection();

        // Order row
        $oStmt = $pdo->prepare(
            'SELECT o.*, u.name AS customer_name, u.email AS customer_email
             FROM orders o
             INNER JOIN users u ON u.user_id = o.user_id
             WHERE o.order_id = ?'
        );
        $oStmt->execute([$id]);
        $order = $oStmt->fetch(PDO::FETCH_ASSOC);
        if (!$order) {
            return null;
        }

        // Items
        $iStmt = $pdo->prepare(
            'SELECT oi.*, p.name AS product_name, p.product_id
             FROM order_items oi
             INNER JOIN product_variants pv ON pv.variant_id = oi.variant_id
             INNER JOIN products p ON p.product_id = pv.product_id
             WHERE oi.order_id = ?
             ORDER BY oi.order_item_id ASC'
        );
        $iStmt->execute([$id]);
        $items = $iStmt->fetchAll(PDO::FETCH_ASSOC);

        $order['items'] = $items;
        $order['payment'] = Payment::findByOrderId($id);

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

    public static function advanceStatus(int $orderId, string $status): bool
    {
        $previous = ['preparing' => 'pending', 'ready' => 'preparing', 'completed' => 'ready'];
        if (!isset($previous[$status])) {
            return false;
        }

        $stmt = Database::getConnection()->prepare(
            "UPDATE orders o INNER JOIN payments p ON p.order_id = o.order_id
             SET o.status = ?
             WHERE o.order_id = ? AND o.status = ? AND p.status = ?"
        );
        $stmt->execute([$status, $orderId, $previous[$status], $status === 'completed' ? 'paid' : 'pending']);
        return $stmt->rowCount() === 1;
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

        $placeholders = implode(', ', array_fill(0, count($allowedStatuses), '?'));
        $stmt = $pdo->prepare(
            "UPDATE orders o INNER JOIN payments p ON p.order_id = o.order_id
             SET o.status = 'cancelled', o.cancelled_by = ?, o.cancelled_at = NOW(),
                 o.cancellation_reason = ?, p.status = 'cancelled'
             WHERE o.order_id = ? AND p.status = 'pending' AND o.status IN ($placeholders)"
        );
        $stmt->execute([$cancelledBy, $reason, $orderId, ...$allowedStatuses]);
        return $stmt->rowCount() > 0;
    }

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
            'SELECT p.name AS product_name, p.image_path,
                    SUM(oi.quantity) AS total_qty,
                    SUM(oi.line_total) AS total_revenue
             FROM order_items oi
             INNER JOIN product_variants pv ON pv.variant_id = oi.variant_id
             INNER JOIN products p ON p.product_id = pv.product_id
             INNER JOIN orders o ON o.order_id = oi.order_id
             WHERE o.created_at BETWEEN :from AND :to
               AND o.status = \'completed\'
             GROUP BY p.product_id, p.name, p.image_path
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
