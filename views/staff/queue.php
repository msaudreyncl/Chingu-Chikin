<?php
/**
 * views/staff/queue.php
 */

$pageTitle = 'Staff Queue';
$extraCss  = ['public/assets/css/staff.css'];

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
    <h1 class="fw-bold mb-0">🧑‍🍳 Order Queue</h1>
    <span class="text-muted small">Today: <?= e(date('M j, Y')) ?></span>
</div>

<!-- Status tabs -->
<ul class="nav nav-tabs mb-4" id="queueTabs" role="tablist">
    <?php foreach (['pending' => '🕐 Pending', 'preparing' => '👨‍🍳 Preparing', 'ready' => '✅ Ready'] as $tab => $label): ?>
        <li class="nav-item" role="presentation">
            <button class="nav-link <?= $tab === 'pending' ? 'active' : '' ?>"
                    id="tab-<?= $tab ?>"
                    data-bs-toggle="tab"
                    data-bs-target="#pane-<?= $tab ?>"
                    type="button" role="tab">
                <?= $label ?>
                <span class="badge bg-secondary ms-1"><?= count($grouped[$tab]) ?></span>
            </button>
        </li>
    <?php endforeach; ?>
</ul>

<div class="tab-content">
    <?php foreach (['pending', 'preparing', 'ready'] as $status): ?>
        <div class="tab-pane fade <?= $status === 'pending' ? 'show active' : '' ?>"
             id="pane-<?= $status ?>" role="tabpanel">

            <?php if (empty($grouped[$status])): ?>
                <div class="text-center py-5 text-muted">
                    <div style="font-size:2.5rem;" class="mb-2">📭</div>
                    <p>No <?= $status ?> orders right now.</p>
                </div>
            <?php else: ?>
                <div class="row g-3">
                    <?php foreach ($grouped[$status] as $order): ?>
                        <div class="col-md-6 col-xl-4">
                            <div class="card cc-card h-100">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <strong class="text-danger"><?= e($order['order_reference']) ?></strong>
                                    <?= status_badge($order['status']) ?>
                                </div>
                                <div class="card-body">
                                    <p class="mb-1"><strong><?= e($order['customer_name']) ?></strong></p>
                                    <p class="text-muted small mb-1">
                                        <?= e(ucfirst($order['pickup_type'])) ?>
                                        <?php if ($order['preferred_pickup_time']): ?>
                                            — <?= e(format_datetime($order['preferred_pickup_time'])) ?>
                                        <?php endif; ?>
                                    </p>
                                    <p class="text-muted small mb-2"><?= e(format_datetime($order['created_at'])) ?></p>
                                    <div class="d-flex justify-content-between fw-bold">
                                        <span>Total</span>
                                        <span class="cc-price"><?= format_currency((float) $order['total_amount']) ?></span>
                                    </div>
                                </div>
                                <div class="card-footer d-flex flex-wrap gap-2">
                                    <a href="<?= e(base_url('staff/order-detail')) ?>?id=<?= (int) $order['order_id'] ?>"
                                       class="btn btn-sm btn-outline-secondary">Details</a>

                                    <?php if ($status === 'pending'): ?>
                                        <form method="POST" action="<?= e(base_url('staff/update-status')) ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="order_id" value="<?= (int) $order['order_id'] ?>">
                                            <input type="hidden" name="status" value="preparing">
                                            <button type="submit" class="btn btn-sm btn-primary">Mark Preparing</button>
                                        </form>
                                    <?php elseif ($status === 'preparing'): ?>
                                        <form method="POST" action="<?= e(base_url('staff/update-status')) ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="order_id" value="<?= (int) $order['order_id'] ?>">
                                            <input type="hidden" name="status" value="ready">
                                            <button type="submit" class="btn btn-sm btn-success">Mark Ready</button>
                                        </form>
                                    <?php elseif ($status === 'ready'): ?>
                                        <form method="POST" action="<?= e(base_url('staff/update-status')) ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="order_id" value="<?= (int) $order['order_id'] ?>">
                                            <input type="hidden" name="status" value="completed">
                                            <button type="submit" class="btn btn-sm btn-secondary">Mark Completed</button>
                                        </form>
                                    <?php endif; ?>

                                    <?php if (in_array($status, ['pending', 'preparing'], true)): ?>
                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                                data-bs-toggle="modal"
                                                data-bs-target="#cancelModal<?= (int) $order['order_id'] ?>">
                                            Cancel
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

<!-- Cancel modals -->
<?php foreach (['pending', 'preparing'] as $status): ?>
    <?php foreach ($grouped[$status] as $order): ?>
        <div class="modal fade" id="cancelModal<?= (int) $order['order_id'] ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Cancel <?= e($order['order_reference']) ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form method="POST" action="<?= e(base_url('staff/cancel-order')) ?>">
                        <?= csrf_field() ?>
                        <div class="modal-body">
                            <input type="hidden" name="order_id" value="<?= (int) $order['order_id'] ?>">
                            <div class="mb-3">
                                <label class="form-label">Reason</label>
                                <textarea name="cancellation_reason" class="form-control" rows="3" required></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Back</button>
                            <button type="submit" class="btn btn-danger">Cancel Order</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endforeach; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
