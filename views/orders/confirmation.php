<?php
$pageTitle = 'Order Confirmed';
require __DIR__ . '/_header.php';
?>
<div class="od-confirm">
    <div class="od-check">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
    </div>
    <h1>Order confirmed</h1>
    <p class="lead">Keep your reference handy for pickup.</p>

    <section class="od-card od-ticket" aria-label="Order receipt">
        <div class="od-ticket-top">
            <div class="label">Order reference</div>
            <p class="od-ref"><?= e($order['order_reference']) ?></p>
        </div>
        <div class="od-ticket-body">
            <div class="od-kv"><span>Pickup name</span><span><?= e($order['pickup_name']) ?></span></div>
            <div class="od-kv"><span>Pickup</span><span><?= e($order['preferred_pickup_time'] ? format_datetime($order['preferred_pickup_time']) : 'As soon as ready') ?></span></div>
            <div class="od-ticket-items">
                <ul class="od-items">
                    <?php foreach ($order['items'] as $item): ?>
                        <li>
                            <span class="od-qty"><?= (int) $item['quantity'] ?>&times;</span>
                            <div class="od-item-info">
                                <div class="od-item-name"><?= e($item['product_name']) ?></div>
                                <div class="od-item-sub"><?= e($item['variant_label']) ?></div>
                            </div>
                            <span class="cc-price"><?= format_currency((float) $item['line_total']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="od-total"><span>Total</span><strong class="cc-price"><?= format_currency((float) $order['total_amount']) ?></strong></div>
            <div class="od-pay"><span><strong>Cash on pickup.</strong> Pay when you collect your order.</span></div>
        </div>
    </section>
    <div class="od-actions">
        <a href="<?= e(base_url('orders/detail')) ?>?id=<?= (int) $order['order_id'] ?>" class="od-btn-ghost">Track my order</a>
        <a href="<?= e($menuHref) ?>" class="od-btn">Continue shopping</a>
    </div>
</div>
<?php require __DIR__ . '/_footer.php'; ?>
