<?php
/**
 * views/admin/categories/index.php
 */
$pageTitle = 'Categories';
$extraCss  = ['public/assets/css/admin.css'];
require __DIR__ . '/../../layouts/admin_header.php';
?>
<?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
<?php if ($msg = flash('error')): ?><div class="alert alert-danger"><?= e($msg) ?></div><?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold mb-0">Categories</h1>
    <div class="d-flex gap-2">
        <a href="<?= e(base_url('admin')) ?>" class="btn btn-outline-secondary btn-sm">← Dashboard</a>
        <a href="<?= e(base_url('admin/categories/create')) ?>" class="btn btn-cc-primary btn-sm">+ New Category</a>
    </div>
</div>

<div class="card cc-card">
    <div class="table-responsive">
        <table class="table table-cc mb-0">
            <thead><tr><th>Name</th><th>Order</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                <?php foreach ($categories as $cat): ?>
                    <tr>
                        <td>
                            <div class="fw-semibold"><?= e($cat['name']) ?></div>
                            <?php if ($cat['description']): ?>
                                <div class="text-muted small"><?= e(mb_strimwidth($cat['description'], 0, 60, '…')) ?></div>
                            <?php endif; ?>
                        </td>
                        <td><?= (int) $cat['display_order'] ?></td>
                        <td><?= $cat['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>' ?></td>
                        <td class="text-end">
                            <a href="<?= e(base_url('admin/categories/' . (int) $cat['category_id'] . '/edit')) ?>"
                               class="btn btn-sm btn-outline-primary">Edit</a>
                            <form method="POST" action="<?= e(base_url('admin/categories/destroy')) ?>" class="d-inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="category_id" value="<?= (int) $cat['category_id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Deactivate this category?')">Deactivate</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../../layouts/admin_footer.php'; ?>
