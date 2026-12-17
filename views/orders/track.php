<?php
$pageTitle = 'Track Your Order';
$publicTracking = true;
require __DIR__ . '/_header.php';
?>
<h1 class="od-title">Track your order</h1>
<p class="sub">Enter your order reference and the name on the order.</p>
<section class="od-card od-card-pad mb-4">
    <form method="POST" action="<?= e(base_url('orders/track')) ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label" for="orderRef">Order reference</label>
            <input type="text" id="orderRef" name="order_reference" class="form-control"
                   placeholder="CC-20261217-A1B2C3D4" value="<?= e($_POST['order_reference'] ?? '') ?>"
                   autocomplete="off" autocapitalize="characters" required>
        </div>
        <div class="mb-4">
            <label class="form-label" for="trackName">Pickup name</label>
            <input type="text" id="trackName" name="pickup_name" class="form-control"
                   value="<?= e($_POST['pickup_name'] ?? '') ?>" autocomplete="name" required>
        </div>
        <button type="submit" class="od-btn od-btn-block">Track order</button>
    </form>
</section>

<?php if ($searched && !$order): ?>
    <div class="alert alert-warning text-center" role="alert">
        We couldn&rsquo;t find an order with that reference and name. Check both and try again.
    </div>
<?php endif; ?>

<?php if ($order): ?>
    <section class="od-card od-card-pad" aria-label="Tracking result">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <p class="od-ref"><?= e($order['order_reference']) ?></p>
                <div class="text-muted small mt-1"><?= e(format_datetime($order['created_at'])) ?></div>
            </div>
            <span class="st st-<?= e($order['status']) ?>"><?= e(ucfirst($order['status'])) ?></span>
        </div>
        <?php if ($order['status'] === 'cancelled'): ?>
            <div class="od-cancelled">
                <strong>Order cancelled</strong>
                <?php if ($order['cancellation_reason']): ?>
                    <small><?= e($order['cancellation_reason']) ?></small>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <?php $progressStatus = $order['status']; require __DIR__ . '/_progress.php'; ?>
        <?php endif; ?>
        <hr class="my-4">
        <div class="od-kv"><span>Pickup name</span><span><?= e($order['pickup_name']) ?></span></div>
        <div class="od-kv"><span>Pickup time</span><span><?= e($order['preferred_pickup_time'] ? format_datetime($order['preferred_pickup_time']) : 'As soon as ready') ?></span></div>
        <div class="od-total"><span>Total</span><strong class="cc-price"><?= format_currency((float) $order['total_amount']) ?></strong></div>
    </section>
<?php endif; ?>

<?php require __DIR__ . '/_footer.php'; ?>
