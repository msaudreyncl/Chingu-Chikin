<?php
/**
 * views/staff/order_detail.php
 */

$pageTitle = 'Order ' . e($order['order_reference']);
$extraCss  = ['public/assets/css/staff.css'];

require __DIR__ . '/../layouts/header.php';
?>

<?php if ($msg = flash('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= e($msg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= e(base_url('staff')) ?>" class="cc-link">Queue</a></li>
        <li class="breadcrumb-item active"><?= e($order['order_reference']) ?></li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-lg-8">
        <!-- Order info -->
        <div class="card cc-card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong><?= e($order['order_reference']) ?></strong>
                <?= status_badge($order['status']) ?>
            </div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-sm-6">
                        <p class="text-muted small mb-0">Customer</p>
                        <p class="fw-semibold mb-1"><?= e($order['customer_name']) ?></p>
                    </div>
                    <div class="col-sm-6">
                        <p class="text-muted small mb-0">Contact</p>
                        <p class="fw-semibold mb-1"><?= e($order['pickup_contact']) ?></p>
                    </div>
                    <div class="col-sm-6">
                        <p class="text-muted small mb-0">Pickup Type</p>
                        <p class="fw-semibold mb-1"><?= e(ucfirst($order['pickup_type'])) ?></p>
                    </div>
                    <?php if ($order['preferred_pickup_time']): ?>
                        <div class="col-sm-6">
                            <p class="text-muted small mb-0">Scheduled For</p>
                            <p class="fw-semibold mb-1"><?= e(format_datetime($order['preferred_pickup_time'])) ?></p>
                        </div>
                    <?php endif; ?>
                    <?php if ($order['notes']): ?>
                        <div class="col-12">
                            <p class="text-muted small mb-0">Notes</p>
                            <p class="mb-0"><?= e($order['notes']) ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Items -->
        <div class="card cc-card">
            <div class="card-header fw-semibold">Items</div>
            <div class="table-responsive">
                <table class="table table-cc mb-0">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Price</th>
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
                                        <div class="mt-1">
                                            <?php foreach ($item['flavors'] as $f): ?>
                                                <span class="badge bg-light text-dark border me-1 small">
                                                    <?= e($f['flavor_name']) ?> × <?= (int) $f['pieces_allocated'] ?>pcs
                                                </span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center align-middle"><?= (int) $item['quantity'] ?></td>
                                <td class="text-end align-middle cc-price">
                                    <?= format_currency((float) $item['unit_price']) ?>
                                    <?php if ((float) $item['flavor_surcharge'] > 0): ?>
                                        <div class="text-muted small">+<?= format_currency((float) $item['flavor_surcharge']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end align-middle cc-price fw-bold"><?= format_currency((float) $item['line_total']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Payment + actions -->
        <div class="card cc-card mb-3">
            <div class="card-header fw-semibold">Payment</div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal</span><span><?= format_currency((float) $order['subtotal']) ?></span>
                </div>
                <?php if ((float) $order['discount_amount'] > 0): ?>
                    <div class="d-flex justify-content-between mb-2 text-success">
                        <span>Discount</span><span>−<?= format_currency((float) $order['discount_amount']) ?></span>
                    </div>
                <?php endif; ?>
                <hr>
                <div class="d-flex justify-content-between fs-5 fw-bold mb-2">
                    <span>Total Due</span>
                    <span class="cc-price"><?= format_currency((float) $order['total_amount']) ?></span>
                </div>
                <?php if ($order['payment']): ?>
                    <div>
                        Status: <?= status_badge($order['payment']['status']) ?>
                        <?php if ($order['payment']['status'] === 'paid' && $order['payment']['paid_at']): ?>
                            <div class="text-muted small mt-1">Collected <?= e(format_datetime($order['payment']['paid_at'])) ?></div>
                        <?php endif; ?>
                    </div>

                    <?php if ($order['payment']['status'] === 'pending' && $order['status'] !== 'cancelled'): ?>
                        <form method="POST" action="<?= e(base_url('staff/confirm-payment')) ?>" class="mt-3">
                            <?= csrf_field() ?>
                            <input type="hidden" name="order_id" value="<?= (int) $order['order_id'] ?>">
                            <button type="submit" class="btn btn-cc-primary w-100">
                                ✅ Confirm Cash Collected
                            </button>
                        </form>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Status actions -->
        <?php if (!in_array($order['status'], ['completed', 'cancelled'], true)): ?>
            <?php
            $nextStatus = ['pending' => 'preparing', 'preparing' => 'ready', 'ready' => 'completed'];
            $btnLabels  = ['pending' => 'Mark Preparing', 'preparing' => 'Mark Ready', 'ready' => 'Mark Completed'];
            $next       = $nextStatus[$order['status']] ?? null;
            ?>
            <?php if ($next): ?>
                <form method="POST" action="<?= e(base_url('staff/update-status')) ?>" class="mb-2">
                    <?= csrf_field() ?>
                    <input type="hidden" name="order_id" value="<?= (int) $order['order_id'] ?>">
                    <input type="hidden" name="status" value="<?= e($next) ?>">
                    <button type="submit" class="btn btn-cc-primary w-100"><?= e($btnLabels[$order['status']]) ?></button>
                </form>
            <?php endif; ?>

            <?php if (in_array($order['status'], ['pending', 'preparing'], true)): ?>
                <button type="button" class="btn btn-outline-danger w-100"
                        data-bs-toggle="modal" data-bs-target="#staffCancelModal">
                    Cancel Order
                </button>
                <div class="modal fade" id="staffCancelModal" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Cancel Order</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST" action="<?= e(base_url('staff/cancel-order')) ?>">
                                <?= csrf_field() ?>
                                <div class="modal-body">
                                    <input type="hidden" name="order_id" value="<?= (int) $order['order_id'] ?>">
                                    <label class="form-label">Reason</label>
                                    <textarea name="cancellation_reason" class="form-control" rows="3" required></textarea>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Back</button>
                                    <button type="submit" class="btn btn-danger">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
