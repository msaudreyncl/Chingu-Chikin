<?php
$pageTitle = 'My Orders';
$usesCancelDialog = in_array('pending', array_column($orders, 'status'), true);
require __DIR__ . '/_header.php';
?>
<?php if ($msg = flash('success')): ?><div class="alert alert-success" role="status"><?= e($msg) ?></div><?php endif; ?>
<?php if ($msg = flash('error')): ?><div class="alert alert-danger" role="alert"><?= e($msg) ?></div><?php endif; ?>

<div class="od-head">
    <h1 class="od-title">My orders</h1>
    <?php if ($orders): ?>
        <a href="<?= e($menuHref) ?>" class="od-btn od-btn-sm">Order more</a>
    <?php endif; ?>
</div>

<?php if (!$orders): ?>
    <div class="od-empty">
        <?= storefront_icon('package') ?>
        <h2>No orders yet</h2>
        <p>Your orders will show up here once you place one.</p>
        <a href="<?= e($menuHref) ?>" class="od-btn">Browse the menu</a>
    </div>
<?php else: ?>
    <ul class="od-orders">
        <?php foreach ($orders as $order): ?>
            <?php
            $detailHref = base_url('orders/detail') . '?id=' . (int) $order['order_id'];
            $cancelModalId = 'cancelModal' . (int) $order['order_id'];
            ?>
            <li class="od-card od-order is-<?= e($order['status']) ?>">
                <div>
                    <a class="od-order-ref" href="<?= e($detailHref) ?>"><?= e($order['order_reference']) ?></a>
                    <div class="od-order-date"><?= e(format_datetime($order['created_at'])) ?></div>
                </div>
                <div class="od-order-mid">
                    <span class="st st-<?= e($order['status']) ?>"><?= e(ucfirst($order['status'])) ?></span>
                    <span class="od-order-total cc-price"><?= format_currency((float) $order['total_amount']) ?></span>
                </div>
                <div class="od-order-act">
                    <a href="<?= e($detailHref) ?>" class="od-btn-ghost od-btn-sm">View</a>
                    <?php if ($order['status'] === 'pending'): ?>
                        <button type="button" class="od-btn-danger od-btn-sm"
                                data-bs-toggle="modal" data-bs-target="#<?= e($cancelModalId) ?>">Cancel</button>
                    <?php endif; ?>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
    <?php foreach ($orders as $order): ?>
        <?php if ($order['status'] === 'pending'): ?>
            <?php $cancelModalId = 'cancelModal' . (int) $order['order_id']; require __DIR__ . '/_cancel.php'; ?>
        <?php endif; ?>
    <?php endforeach; ?>
<?php endif; ?>

<?php require __DIR__ . '/_footer.php'; ?>
