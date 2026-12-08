<?php
/**
 * views/orders/history.php
 */

$pageTitle = 'My Orders';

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

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold mb-0">My Orders</h1>
    <a href="<?= e(base_url('menu')) ?>" class="btn btn-cc-primary btn-sm">Order More 🍗</a>
</div>

<?php if (empty($orders)): ?>
    <div class="text-center py-5 text-muted">
        <div style="font-size:3rem;" class="mb-3">📋</div>
        <h4>No orders yet</h4>
        <p>Start your first order now!</p>
        <a href="<?= e(base_url('menu')) ?>" class="btn btn-cc-primary">Browse Menu</a>
    </div>
<?php else: ?>
    <div class="card cc-card">
        <div class="table-responsive">
            <table class="table table-cc mb-0">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th class="text-end">Total</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>
                                <a href="<?= e(base_url('orders/detail')) ?>?id=<?= (int) $order['order_id'] ?>"
                                   class="cc-link fw-semibold">
                                    <?= e($order['order_reference']) ?>
                                </a>
                            </td>
                            <td class="text-muted small"><?= e(format_datetime($order['created_at'])) ?></td>
                            <td><?= status_badge($order['status']) ?></td>
                            <td class="text-end cc-price fw-bold"><?= format_currency((float) $order['total_amount']) ?></td>
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center">
                                    <a href="<?= e(base_url('orders/detail')) ?>?id=<?= (int) $order['order_id'] ?>"
                                       class="btn btn-sm btn-outline-secondary">View</a>
                                    <?php if ($order['status'] === 'pending'): ?>
                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                                data-bs-toggle="modal"
                                                data-bs-target="#cancelModal<?= (int) $order['order_id'] ?>">
                                            Cancel
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Cancel modals -->
    <?php foreach ($orders as $order): ?>
        <?php if ($order['status'] === 'pending'): ?>
            <div class="modal fade" id="cancelModal<?= (int) $order['order_id'] ?>" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Cancel Order <?= e($order['order_reference']) ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form method="POST" action="<?= e(base_url('orders/cancel-order')) ?>">
                            <?= csrf_field() ?>
                            <div class="modal-body">
                                <input type="hidden" name="order_id" value="<?= (int) $order['order_id'] ?>">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Reason for Cancellation</label>
                                    <textarea name="cancellation_reason" class="form-control" rows="3"
                                              placeholder="Please tell us why you're cancelling…" required></textarea>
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
    <?php endforeach; ?>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
