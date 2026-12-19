<?php
/**
 * views/admin/products/index.php
 */
$pageTitle = 'Products';
$extraCss  = ['public/assets/css/admin.css'];
require __DIR__ . '/../../layouts/admin_header.php';
?>
<?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
<?php if ($msg = flash('error')): ?><div class="alert alert-danger"><?= e($msg) ?></div><?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold mb-0">Products</h1>
    <div class="d-flex gap-2">
        <a href="<?= e(base_url('admin')) ?>" class="btn btn-outline-secondary btn-sm">← Dashboard</a>
        <a href="<?= e(base_url('admin/products/create')) ?>" class="btn btn-cc-primary btn-sm">+ New Product</a>
    </div>
</div>

<div class="card cc-card">
    <div class="table-responsive">
        <table class="table table-cc mb-0">
            <thead><tr><th>Product</th><th>Category</th><th>Base Price</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="<?= e(image_url($p['image_path'] ?: 'public/assets/images/placeholder.jpg')) ?>"
                                     style="width:40px;height:40px;object-fit:cover;border-radius:4px;" alt="">
                                <div>
                                    <div class="fw-semibold"><?= e($p['name']) ?></div>
                                    <?php if ($p['description']): ?>
                                        <div class="text-muted small"><?= e(mb_strimwidth($p['description'], 0, 50, '…')) ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td class="text-muted small"><?= e($p['category_name']) ?></td>
                        <td class="cc-price"><?= $p['base_price'] !== null ? format_currency((float) $p['base_price']) : '—' ?></td>
                        <td><?= $p['is_available'] ? '<span class="badge bg-success">Available</span>' : '<span class="badge bg-secondary">Unavailable</span>' ?></td>
                        <td class="text-end">
                            <div class="d-flex align-items-center justify-content-end gap-2 text-nowrap">
                                <a href="<?= e(base_url('admin/products/' . (int) $p['product_id'] . '/edit')) ?>"
                                   class="btn btn-sm btn-outline-primary">Edit</a>
                                <?php if ($p['is_available']): ?>
                                    <form method="POST" action="<?= e(base_url('admin/products/deactivate')) ?>" class="m-0">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="product_id" value="<?= (int) $p['product_id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary"
                                                onclick="return confirm('Deactivate this product?')">Deactivate</button>
                                    </form>
                                <?php endif; ?>
                                <a href="<?= e(base_url('admin/products/' . (int) $p['product_id'] . '/delete')) ?>"
                                   class="btn btn-sm btn-outline-danger">Delete Product</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../../layouts/admin_footer.php'; ?>
