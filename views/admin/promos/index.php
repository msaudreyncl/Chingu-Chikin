<?php
$pageTitle = 'Promo Codes'; $extraCss = ['public/assets/css/admin.css'];
require __DIR__ . '/../../layouts/header.php';
?>
<?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
<?php if ($msg = flash('error')): ?><div class="alert alert-danger"><?= e($msg) ?></div><?php endif; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold mb-0">Promo Codes</h1>
    <div class="d-flex gap-2">
        <a href="<?= e(base_url('admin')) ?>" class="btn btn-outline-secondary btn-sm">← Dashboard</a>
        <a href="<?= e(base_url('admin/promos/create')) ?>" class="btn btn-cc-primary btn-sm">+ New Promo</a>
    </div>
</div>
<div class="card cc-card">
    <div class="table-responsive">
        <table class="table table-cc mb-0">
            <thead><tr><th>Code</th><th>Type</th><th>Value</th><th>Uses</th><th>Valid</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                <?php foreach ($promos as $p): ?>
                    <tr>
                        <td class="fw-bold"><?= e($p['code']) ?></td>
                        <td class="text-muted small"><?= e(ucfirst($p['discount_type'])) ?></td>
                        <td class="cc-price"><?= $p['discount_type'] === 'flat' ? format_currency((float) $p['discount_value']) : (float) $p['discount_value'] . '%' ?></td>
                        <td class="text-muted small"><?= (int) $p['times_used'] ?><?= $p['max_uses'] ? ' / ' . (int) $p['max_uses'] : '' ?></td>
                        <td class="text-muted small"><?= e($p['valid_from']) ?> → <?= e($p['valid_until']) ?></td>
                        <td><?= $p['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>' ?></td>
                        <td class="text-end">
                            <a href="<?= e(base_url('admin/promos/' . (int) $p['promo_code_id'] . '/edit')) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                            <?php if ($p['is_active']): ?>
                                <form method="POST" action="<?= e(base_url('admin/promos/deactivate')) ?>" class="d-inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="promo_code_id" value="<?= (int) $p['promo_code_id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Deactivate?')">Deactivate</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>
