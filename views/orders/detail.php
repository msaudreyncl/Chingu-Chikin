<?php
$pageTitle = 'Order ' . $order['order_reference'];
$status = $order['status'];
$usesCancelDialog = $status === 'pending';
$cancelModalId = 'cancelModal';
require __DIR__ . '/_header.php';
?>

<?php if ($msg = flash('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= e($msg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
<?php if ($msg = flash('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= e($msg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= e(base_url('orders/history')) ?>">My orders</a></li>
        <li class="breadcrumb-item active"><?= e($order['order_reference']) ?></li>
    </ol>
</nav>

<div class="row g-4">
    <!-- Header: reference, status, progress, pickup facts -->
    <div class="col-12">
        <section class="od-card od-card-pad">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                <div>
                    <div class="text-muted small">Order reference</div>
                    <h1 class="od-ref"><?= e($order['order_reference']) ?></h1>
                </div>
                <span class="st st-<?= e($status) ?>"><?= e(ucfirst($status)) ?></span>
            </div>

            <?php if ($status === 'cancelled'): ?>
                <div class="od-cancelled">
                    <strong>Order cancelled</strong>
                    <?php if ($order['cancelled_at']): ?>
                        on <?= e(format_datetime($order['cancelled_at'])) ?>
                    <?php endif; ?>
                    <?php if ($order['cancellation_reason']): ?>
                        <small>Reason: <?= e($order['cancellation_reason']) ?></small>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <?php $progressStatus = $status; require __DIR__ . '/_progress.php'; ?>
            <?php endif; ?>

            <hr class="my-4" style="border-color: var(--od-line); opacity: 1;">

            <dl class="od-facts">
                <div><dt>Date placed</dt><dd><?= e(format_datetime($order['created_at'])) ?></dd></div>
                <div><dt>Pickup name</dt><dd><?= e($order['pickup_name']) ?></dd></div>
                <div><dt>Contact</dt><dd><?= e($order['pickup_contact']) ?></dd></div>
                <div>
                    <dt>Pickup</dt>
                    <dd>
                        <?= e(ucfirst($order['pickup_type'])) ?>
                        <?php if ($order['preferred_pickup_time']): ?>
                            <br><span class="fw-semibold"><?= e(format_datetime($order['preferred_pickup_time'])) ?></span>
                        <?php endif; ?>
                    </dd>
                </div>
            </dl>
        </section>
    </div>

    <!-- Items -->
    <div class="col-lg-8">
        <section class="od-card od-card-pad">
            <h2 class="od-h">Items</h2>
            <ul class="od-items">
                <?php foreach ($order['items'] as $item): ?>
                    <li>
                        <span class="od-qty"><?= (int) $item['quantity'] ?>×</span>
                        <div class="od-item-info">
                            <div class="od-item-name"><?= e($item['product_name']) ?></div>
                            <div class="od-item-sub"><?= e($item['variant_label']) ?> · <?= format_currency((float) $item['unit_price']) ?> each</div>
                        </div>
                        <span class="cc-price"><?= format_currency((float) $item['line_total']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    </div>

    <!-- Payment -->
    <div class="col-lg-4">
        <section class="od-card od-card-pad mb-3">
            <h2 class="od-h">Payment</h2>
            <div class="od-row"><span>Subtotal</span><span><?= format_currency((float) $order['subtotal']) ?></span></div>
            <?php if ((float) ($order['discount_amount'] ?? 0) > 0): ?>
                <div class="od-row is-discount"><span>Discount</span><span>−<?= format_currency((float) $order['discount_amount']) ?></span></div>
            <?php endif; ?>
            <div class="od-total"><span>Total</span><strong class="cc-price"><?= format_currency((float) $order['total_amount']) ?></strong></div>

            <?php if ($order['payment']): ?>
                <div class="od-pay">
                    <div>
                        <span>Cash on pickup</span>
                        <?php if ($order['payment']['status'] === 'paid' && $order['payment']['paid_at']): ?>
                            <small>Paid <?= e(format_datetime($order['payment']['paid_at'])) ?></small>
                        <?php endif; ?>
                    </div>
                    <span class="st st-<?= e($order['payment']['status']) ?>"><?= e(ucfirst($order['payment']['status'])) ?></span>
                </div>
            <?php endif; ?>
        </section>

        <?php if ($status === 'pending'): ?>
            <button type="button" class="od-btn-danger od-btn-block" data-bs-toggle="modal" data-bs-target="#cancelModal">
                Cancel this order
            </button>

            <?php require __DIR__ . '/_cancel.php'; ?>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/_footer.php'; ?>