<?php
$pageTitle = 'Flavors'; $extraCss = ['public/assets/css/admin.css'];
require __DIR__ . '/../../layouts/header.php';
?>
<?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
<?php if ($msg = flash('error')): ?><div class="alert alert-danger"><?= e($msg) ?></div><?php endif; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold mb-0">Flavors</h1>
    <div class="d-flex gap-2">
        <a href="<?= e(base_url('admin')) ?>" class="btn btn-outline-secondary btn-sm">← Dashboard</a>
        <a href="<?= e(base_url('admin/flavors/create')) ?>" class="btn btn-cc-primary btn-sm">+ New Flavor</a>
    </div>
</div>
<div class="card cc-card">
    <div class="table-responsive">
        <table class="table table-cc mb-0">
            <thead><tr><th>Name</th><th>Premium?</th><th>Surcharge</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                <?php foreach ($flavors as $f): ?>
                    <tr>
                        <td class="fw-semibold <?= $f['is_premium'] ? 'text-warning' : '' ?>"><?= e($f['name']) ?></td>
                        <td><?= $f['is_premium'] ? '⭐ Yes' : 'No' ?></td>
                        <td class="cc-price"><?= (float) $f['surcharge_amount'] > 0 ? format_currency((float) $f['surcharge_amount']) . '/pc' : '—' ?></td>
                        <td><?= $f['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>' ?></td>
                        <td class="text-end">
                            <a href="<?= e(base_url('admin/flavors/' . (int) $f['flavor_id'] . '/edit')) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form method="POST" action="<?= e(base_url('admin/flavors/destroy')) ?>" class="d-inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="flavor_id" value="<?= (int) $f['flavor_id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Deactivate?')">Deactivate</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>
