<?php
/**
 * models/PromoCode.php
 */

require_once __DIR__ . '/../config/database.php';

class PromoCode
{
    // ── Read ─────────────────────────────────────────────────────

    public static function getAll(): array
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM promo_codes ORDER BY promo_code_id DESC');
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findById(int $id): ?array
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM promo_codes WHERE promo_code_id = ?');
        $stmt->execute([$id]);
        $row  = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public static function findByCode(string $code): ?array
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM promo_codes WHERE code = ?');
        $stmt->execute([strtoupper(trim($code))]);
        $row  = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Validates a promo code for a given user and subtotal.
     * Returns ['valid'=>true, 'discount'=>float] or ['valid'=>false, 'error'=>string].
     */
    public static function validateForUser(array $promo, int $userId, float $subtotal): array
    {
        $today = date('Y-m-d');

        if (!$promo['is_active']) {
            return ['valid' => false, 'error' => 'This promo code is no longer active.'];
        }

        if ($today < $promo['valid_from'] || $today > $promo['valid_until']) {
            return ['valid' => false, 'error' => 'This promo code has expired or is not yet valid.'];
        }

        if ($promo['max_uses'] !== null && $promo['times_used'] >= $promo['max_uses']) {
            return ['valid' => false, 'error' => 'This promo code has reached its maximum number of uses.'];
        }

        if ($subtotal < (float) $promo['min_order_amount']) {
            return [
                'valid' => false,
                'error' => 'Your order must be at least ₱' . number_format((float) $promo['min_order_amount'], 2) . ' to use this code.',
            ];
        }

        if ($promo['per_user_limit'] !== null) {
            $pdo  = Database::getConnection();
            $stmt = $pdo->prepare(
                'SELECT COUNT(*) FROM promo_code_uses
                 INNER JOIN orders ON orders.order_id = promo_code_uses.order_id
                 WHERE promo_code_uses.promo_code_id = ?
                   AND promo_code_uses.user_id = ?
                   AND orders.status != \'cancelled\''
            );
            $stmt->execute([$promo['promo_code_id'], $userId]);
            $uses = (int) $stmt->fetchColumn();
            if ($uses >= (int) $promo['per_user_limit']) {
                return ['valid' => false, 'error' => 'You have already used this promo code the maximum number of times.'];
            }
        }

        // Calculate discount
        $discount = 0.0;
        if ($promo['discount_type'] === 'flat') {
            $discount = min((float) $promo['discount_value'], $subtotal);
        } else {
            $discount = round($subtotal * ((float) $promo['discount_value'] / 100), 2);
        }

        return ['valid' => true, 'discount' => $discount];
    }

    public static function incrementUses(int $promoId): void
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'UPDATE promo_codes SET times_used = times_used + 1 WHERE promo_code_id = ?'
        );
        $stmt->execute([$promoId]);
    }

    public static function decrementUses(int $promoId): void
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'UPDATE promo_codes SET times_used = GREATEST(times_used - 1, 0) WHERE promo_code_id = ?'
        );
        $stmt->execute([$promoId]);
    }

    // ── Write ────────────────────────────────────────────────────

    public static function create(array $data): int
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO promo_codes
             (code, description, discount_type, discount_value, min_order_amount,
              max_uses, per_user_limit, valid_from, valid_until, is_active)
             VALUES
             (:code, :description, :discount_type, :discount_value, :min_order_amount,
              :max_uses, :per_user_limit, :valid_from, :valid_until, :is_active)'
        );
        $stmt->execute([
            ':code'             => strtoupper(trim($data['code'])),
            ':description'      => $data['description'] ?? null,
            ':discount_type'    => $data['discount_type'],
            ':discount_value'   => (float) $data['discount_value'],
            ':min_order_amount' => (float) ($data['min_order_amount'] ?? 0),
            ':max_uses'         => isset($data['max_uses']) && $data['max_uses'] !== '' ? (int) $data['max_uses'] : null,
            ':per_user_limit'   => isset($data['per_user_limit']) && $data['per_user_limit'] !== '' ? (int) $data['per_user_limit'] : null,
            ':valid_from'       => $data['valid_from'],
            ':valid_until'      => $data['valid_until'],
            ':is_active'        => (int) ($data['is_active'] ?? 1),
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'UPDATE promo_codes
             SET code = :code, description = :description, discount_type = :discount_type,
                 discount_value = :discount_value, min_order_amount = :min_order_amount,
                 max_uses = :max_uses, per_user_limit = :per_user_limit,
                 valid_from = :valid_from, valid_until = :valid_until, is_active = :is_active
             WHERE promo_code_id = :id'
        );
        $stmt->execute([
            ':code'             => strtoupper(trim($data['code'])),
            ':description'      => $data['description'] ?? null,
            ':discount_type'    => $data['discount_type'],
            ':discount_value'   => (float) $data['discount_value'],
            ':min_order_amount' => (float) ($data['min_order_amount'] ?? 0),
            ':max_uses'         => isset($data['max_uses']) && $data['max_uses'] !== '' ? (int) $data['max_uses'] : null,
            ':per_user_limit'   => isset($data['per_user_limit']) && $data['per_user_limit'] !== '' ? (int) $data['per_user_limit'] : null,
            ':valid_from'       => $data['valid_from'],
            ':valid_until'      => $data['valid_until'],
            ':is_active'        => (int) ($data['is_active'] ?? 1),
            ':id'               => $id,
        ]);
    }

    public static function deactivate(int $id): void
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare('UPDATE promo_codes SET is_active = 0 WHERE promo_code_id = ?');
        $stmt->execute([$id]);
    }

    // ── Reports ──────────────────────────────────────────────────

    public static function getUsageSummary(string $dateFrom, string $dateTo): array
    {
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT pc.code, pc.discount_type, pc.discount_value,
                    COUNT(o.order_id) AS redemptions,
                    SUM(o.discount_amount) AS total_discount
             FROM promo_codes pc
             LEFT JOIN promo_code_uses pcu ON pcu.promo_code_id = pc.promo_code_id
             LEFT JOIN orders o ON o.order_id = pcu.order_id
                               AND o.created_at BETWEEN :from AND :to
             GROUP BY pc.promo_code_id, pc.code, pc.discount_type, pc.discount_value
             ORDER BY redemptions DESC'
        );
        $stmt->execute([':from' => $dateFrom . ' 00:00:00', ':to' => $dateTo . ' 23:59:59']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
