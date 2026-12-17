<?php
/**
 * views/orders/confirmation.php
 */

$pageTitle = 'Order Confirmed!';

require __DIR__ . '/../layouts/header.php';
?>

<div class="text-center py-4">
    <div style="font-size: 4rem;" class="mb-3">🎉</div>
    <h1 class="fw-bold mb-2" style="color: var(--cc-red);">Order Confirmed!</h1>
    <p class="text-muted mb-4">Thank you for your order. We'll have it ready for you soon!</p>

    <div class="card cc-card mx-auto mb-4" style="max-width: 460px;">
        <div class="card-body">
            <p class="text-muted small mb-1">Order Reference</p>
            <h2 class="fw-bold mb-3" style="letter-spacing: 0.05em; color: var(--cc-red);">
                <?= e($order['order_reference']) ?>
            </h2>
            <div class="d-flex justify-content-between mb-1">
                <span class="text-muted">Pickup Name</span>
                <span class="fw-semibold"><?= e($order['pickup_name']) ?></span>
            </div>
            <div class="d-flex justify-content-between mb-1">
                <span class="text-muted">Pickup Type</span>
                <span class="fw-semibold"><?= e(ucfirst($order['pickup_type'])) ?></span>
            </div>
            <?php if ($order['preferred_pickup_time']): ?>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Scheduled For</span>
                    <span class="fw-semibold"><?= e(format_datetime($order['preferred_pickup_time'])) ?></span>
                </div>
            <?php endif; ?>
            <hr>
            <div class="d-flex justify-content-between fs-5 fw-bold">
                <span>Total</span>
                <span class="cc-price"><?= format_currency((float) $order['total_amount']) ?></span>
            </div>
            <p class="text-muted small mt-2 mb-0">Payment: Cash on Pickup</p>
        </div>
    </div>

    <!-- Items -->
    <div class="card cc-card mx-auto mb-4" style="max-width: 460px;">
        <div class="card-header fw-semibold text-start">Items Ordered</div>
        <ul class="list-group list-group-flush">
            <?php foreach ($order['items'] as $item): ?>
                <li class="list-group-item">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="fw-semibold"><?= e($item['product_name']) ?></div>
                            <div class="text-muted small"><?= e($item['variant_label']) ?> × <?= (int) $item['quantity'] ?></div>
                            <?php if (!empty($item['flavors'])): ?>
                                <div class="text-muted small">
                                    <?php foreach ($item['flavors'] as $f): ?>
                                        <?= e($f['flavor_name']) ?> (<?= (int) $f['pieces_allocated'] ?>pcs)<?= !$f === end($item['flavors']) ? ', ' : '' ?>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <span class="cc-price"><?= format_currency((float) $item['line_total']) ?></span>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
        <a href="<?= e(base_url('orders/detail')) ?>?id=<?= (int) $order['order_id'] ?>"
           class="btn btn-cc-outline">Track My Order</a>
        <a href="<?= e(base_url('menu')) ?>" class="btn btn-cc-primary">Continue Shopping</a>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
