<?php
/**
 * views/orders/detail.php
 */

$pageTitle = 'Order ' . e($order['order_reference']);

require __DIR__ . '/../layouts/header.php';
?>

<?php if ($msg = flash('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= e($msg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<?php if ($msg = flash('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= e($msg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= e(base_url('orders/history')) ?>" class="cc-link">My Orders</a></li>
        <li class="breadcrumb-item active"><?= e($order['order_reference']) ?></li>
    </ol>
</nav>

<div class="row g-4">
    <!-- Order header -->
    <div class="col-12">
        <div class="card cc-card">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <p class="text-muted small mb-1">Order Reference</p>
                        <h4 class="fw-bold" style="color: var(--cc-red);"><?= e($order['order_reference']) ?></h4>
                    </div>
                    <div class="col-md-4">
                        <p class="text-muted small mb-1">Status</p>
                        <div><?= status_badge($order['status']) ?></div>
                    </div>
                    <div class="col-md-4">
                        <p class="text-muted small mb-1">Date Placed</p>
                        <p class="fw-semibold mb-0"><?= e(format_datetime($order['created_at'])) ?></p>
                    </div>
                    <div class="col-md-4">
                        <p class="text-muted small mb-1">Pickup Name</p>
                        <p class="fw-semibold mb-0"><?= e($order['pickup_name']) ?></p>
                    </div>
                    <div class="col-md-4">
                        <p class="text-muted small mb-1">Contact</p>
                        <p class="fw-semibold mb-0"><?= e($order['pickup_contact']) ?></p>
                    </div>
                    <div class="col-md-4">
                        <p class="text-muted small mb-1">Pickup Type</p>
                        <p class="fw-semibold mb-0"><?= e(ucfirst($order['pickup_type'])) ?>
                            <?php if ($order['preferred_pickup_time']): ?>
                                — <?= e(format_datetime($order['preferred_pickup_time'])) ?>
                            <?php endif; ?>
                        </p>
                    </div>
                    <?php if ($order['status'] === 'cancelled'): ?>
                        <div class="col-12">
                            <div class="alert alert-danger mb-0">
                                <strong>Cancelled</strong> on <?= e(format_datetime($order['cancelled_at'])) ?><br>
                                <span class="text-muted">Reason: <?= e($order['cancellation_reason']) ?></span>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Items -->
    <div class="col-lg-8">
        <div class="card cc-card">
            <div class="card-header fw-semibold">Items</div>
            <div class="table-responsive">
                <table class="table table-cc mb-0">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Unit</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order['items'] as $item): ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold"><?= e($item['product_name']) ?></div>
                                    <div class="text-muted small"><?= e($item['variant_label']) ?></div>
                                    <?php if (!empty($item['flavors'])): ?>
                                        <table class="table table-sm mb-0 mt-1">
                                            <thead class="table-light">
                                                <tr>
                                                    <th class="small py-1">Flavor</th>
                                                    <th class="small py-1 text-center">Pcs</th>
                                                    <th class="small py-1 text-end">Surcharge</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($item['flavors'] as $f): ?>
                                                    <tr>
                                                        <td class="small py-1"><?= e($f['flavor_name']) ?></td>
                                                        <td class="small py-1 text-center"><?= (int) $f['pieces_allocated'] ?></td>
                                                        <td class="small py-1 text-end">
                                                            <?= $f['line_surcharge'] > 0 ? format_currency((float) $f['line_surcharge']) : '—' ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center align-middle"><?= (int) $item['quantity'] ?></td>
                                <td class="text-end align-middle cc-price"><?= format_currency((float) $item['unit_price']) ?></td>
                                <td class="text-end align-middle cc-price fw-bold"><?= format_currency((float) $item['line_total']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Summary -->
    <div class="col-lg-4">
        <div class="card cc-card mb-3">
            <div class="card-header fw-semibold">Payment</div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal</span>
                    <span><?= format_currency((float) $order['subtotal']) ?></span>
                </div>
                <?php if ((float) $order['discount_amount'] > 0): ?>
                    <div class="d-flex justify-content-between mb-2 text-success">
                        <span>Discount<?= $order['promo_code'] ? ' (' . e($order['promo_code']) . ')' : '' ?></span>
                        <span>−<?= format_currency((float) $order['discount_amount']) ?></span>
                    </div>
                <?php endif; ?>
                <hr>
                <div class="d-flex justify-content-between fs-5 fw-bold">
                    <span>Total</span>
                    <span class="cc-price"><?= format_currency((float) $order['total_amount']) ?></span>
                </div>
                <?php if ($order['payment']): ?>
                    <div class="mt-2">
                        Payment Status: <?= status_badge($order['payment']['status']) ?>
                        <?php if ($order['payment']['status'] === 'paid' && $order['payment']['paid_at']): ?>
                            <div class="text-muted small">Paid <?= e(format_datetime($order['payment']['paid_at'])) ?></div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($order['status'] === 'pending'): ?>
            <button type="button" class="btn btn-outline-danger w-100"
                    data-bs-toggle="modal" data-bs-target="#cancelModal">
                Cancel This Order
            </button>

            <div class="modal fade" id="cancelModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Cancel Order</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form method="POST" action="<?= e(base_url('orders/cancel-order')) ?>">
                            <?= csrf_field() ?>
                            <div class="modal-body">
                                <input type="hidden" name="order_id" value="<?= (int) $order['order_id'] ?>">
                                <div class="mb-3">
                                    <label class="form-label">Reason for Cancellation</label>
                                    <textarea name="cancellation_reason" class="form-control" rows="3"
                                              placeholder="Please tell us why…" required></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Keep Order</button>
                                <button type="submit" class="btn btn-danger">Cancel Order</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
