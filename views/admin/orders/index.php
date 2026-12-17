<?php
$pageTitle = 'Orders'; $extraCss = ['public/assets/css/admin.css'];
require __DIR__ . '/../../layouts/admin_header.php';
?>
<?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
<?php if ($msg = flash('error')): ?><div class="alert alert-danger"><?= e($msg) ?></div><?php endif; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold mb-0">Orders</h1>
    <a href="<?= e(base_url('admin')) ?>" class="btn btn-outline-secondary btn-sm">← Dashboard</a>
</div>
<!-- Filters -->
<form method="GET" action="<?= e(base_url('admin/orders')) ?>" class="row g-2 mb-4">
    <div class="col-sm-3">
        <select name="status" class="form-select form-select-sm">
            <option value="">All Statuses</option>
            <?php foreach (['pending','preparing','ready','completed','cancelled'] as $s): ?>
                <option value="<?= $s ?>" <?= ($_GET['status'] ?? '') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-sm-3"><input type="date" name="date_from" class="form-control form-control-sm" value="<?= e($_GET['date_from'] ?? '') ?>"></div>
    <div class="col-sm-3"><input type="date" name="date_to" class="form-control form-control-sm" value="<?= e($_GET['date_to'] ?? '') ?>"></div>
    <div class="col-sm-3"><button type="submit" class="btn btn-cc-primary btn-sm w-100">Filter</button></div>
</form>
<div class="card cc-card">
    <div class="table-responsive">
        <table class="table table-cc mb-0">
            <thead><tr><th>Reference</th><th>Customer</th><th>Date</th><th>Status</th><th class="text-end">Total</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($o['order_reference']) ?></td>
                        <td><?= e($o['customer_name']) ?></td>
                        <td class="text-muted small"><?= e(format_datetime($o['created_at'])) ?></td>
                        <td><?= status_badge($o['status']) ?></td>
                        <td class="text-end cc-price"><?= format_currency((float) $o['total_amount']) ?></td>
                        <td class="text-end">
                            <a href="<?= e(base_url('admin/orders/detail')) ?>?id=<?= (int) $o['order_id'] ?>" class="btn btn-sm btn-outline-primary">View</a>
                            <?php if (!in_array($o['status'], ['cancelled','completed'], true)): ?>
                                <button type="button" class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal" data-bs-target="#cancelModal<?= (int) $o['order_id'] ?>">Cancel</button>
                                <div class="modal fade" id="cancelModal<?= (int) $o['order_id'] ?>" tabindex="-1">
                                    <div class="modal-dialog"><div class="modal-content">
                                        <div class="modal-header"><h5 class="modal-title">Cancel Order</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                        <form method="POST" action="<?= e(base_url('admin/cancel-order')) ?>">
                                            <?= csrf_field() ?>
                                            <div class="modal-body">
                                                <input type="hidden" name="order_id" value="<?= (int) $o['order_id'] ?>">
                                                <textarea name="cancellation_reason" class="form-control" rows="3" placeholder="Reason" required></textarea>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Back</button>
                                                <button type="submit" class="btn btn-danger">Cancel</button>
                                            </div>
                                        </form>
                                    </div></div>
                                </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../../layouts/admin_footer.php'; ?>
