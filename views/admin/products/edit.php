<?php
$formErrors = $_SESSION['_form_errors'] ?? [];
unset($_SESSION['_form_errors']);

/**
 * views/admin/products/edit.php
 *
 * Variables: $product (with variants), $categories
 */
$pageTitle = 'Edit Product: ' . e($product['name']);
$extraCss  = ['public/assets/css/admin.css'];
require __DIR__ . '/../../layouts/admin_header.php';
?>
<?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
<?php if ($msg = flash('error')): ?><div class="alert alert-danger"><?= e($msg) ?></div><?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold mb-0">Edit: <?= e($product['name']) ?></h1>
    <a href="<?= e(base_url('admin/products')) ?>" class="btn btn-outline-secondary btn-sm">← Products</a>
</div>

<div class="row g-4">
    <!-- Product form -->
    <div class="col-lg-6">
        <div class="card cc-card mb-4">
            <div class="card-header fw-semibold">Product Details</div>
            <div class="card-body">
                <form method="POST" action="<?= e(base_url('admin/products/' . (int) $product['product_id'] . '/update')) ?>" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="product_id" value="<?= (int) $product['product_id'] ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category</label>
                        <select name="category_id" class="form-select<?= invalid_class($formErrors, 'category_id') ?>" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= (int) $cat['category_id'] ?>"
                                    <?= (int) $cat['category_id'] === (int) $product['category_id'] ? 'selected' : '' ?>>
                                    <?= e($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select><?= field_feedback($formErrors, 'category_id') ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Name</label>
                        <input type="text" name="name" class="form-control<?= invalid_class($formErrors, 'name') ?>" value="<?= e($product['name']) ?>" required><?= field_feedback($formErrors, 'name') ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control<?= invalid_class($formErrors, 'description') ?>" rows="3"><?= e($product['description'] ?? '') ?></textarea><?= field_feedback($formErrors, 'description') ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Image</label>
                        <?php if ($product['image_path']): ?>
                            <div class="mb-2">
                                <img src="<?= e(image_url($product['image_path'])) ?>" style="height:60px;border-radius:4px;" alt="">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="image" class="form-control<?= invalid_class($formErrors, 'image') ?>" accept="image/*"><?= field_feedback($formErrors, 'image') ?>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="is_available" class="form-check-input" id="isAvail"
                               <?= $product['is_available'] ? 'checked' : '' ?>>
                        <label class="form-check-label" for="isAvail">Available</label>
                    </div>
                    <button type="submit" class="btn btn-cc-primary">Save Product</button>
                </form>
            </div>
        </div>

    </div>

    <!-- Variants -->
    <div class="col-lg-6">
        <div class="card cc-card mb-4">
            <div class="card-header fw-semibold d-flex justify-content-between align-items-center">
                <span>Variants</span>
            </div>
            <div class="card-body p-0 table-responsive">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr><th>Size / Flavor</th><th>Pcs</th><th>Price</th><th>Avail</th><th></th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($product['variants'] as $v): ?>
                            <tr>
                                <?php $variantFormId = 'variant-' . (int) $v['variant_id']; ?>
                                <td><input form="<?= e($variantFormId) ?>" aria-label="Label" type="text" name="label" class="form-control form-control-sm" value="<?= e($v['label']) ?>"></td>
                                <td><input form="<?= e($variantFormId) ?>" aria-label="Pieces" type="number" name="piece_count" class="form-control form-control-sm" value="<?= (int) $v['piece_count'] ?>" style="width:60px;"></td>
                                <td><input form="<?= e($variantFormId) ?>" aria-label="Price" type="number" name="base_price" step="0.01" class="form-control form-control-sm" value="<?= (float) $v['base_price'] ?>" style="width:80px;"></td>
                                <td class="text-center"><input form="<?= e($variantFormId) ?>" aria-label="Available" type="checkbox" name="is_available" <?= $v['is_available'] ? 'checked' : '' ?>></td>
                                <td>
                                    <form id="<?= e($variantFormId) ?>" method="POST" action="<?= e(base_url('admin/variants/update')) ?>" class="d-inline">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="variant_id" value="<?= (int) $v['variant_id'] ?>">
                                        <input type="hidden" name="product_id" value="<?= (int) $product['product_id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-primary py-0">Save</button>
                                    </form>
                                        <form method="POST" action="<?= e(base_url('admin/variants/destroy')) ?>" class="d-inline">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="variant_id" value="<?= (int) $v['variant_id'] ?>">
                                            <input type="hidden" name="product_id" value="<?= (int) $product['product_id'] ?>">
                                            <button type="submit" class="btn btn-xs btn-sm btn-outline-danger py-0"
                                                    onclick="return confirm('Delete variant?')">Del</button>
                                        </form>
                                    </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <!-- Add variant form -->
            <div class="card-footer">
                <div class="fw-semibold mb-2 small">Add Variant</div>
                <form method="POST" action="<?= e(base_url('admin/variants/store')) ?>" class="row g-2">
                    <?= csrf_field() ?>
                    <input type="hidden" name="product_id" value="<?= (int) $product['product_id'] ?>">
                    <div class="col-4"><input type="text" name="label" class="form-control form-control-sm<?= invalid_class($formErrors, 'label') ?>" placeholder="Size / flavor" required><?= field_feedback($formErrors, 'label') ?></div>
                    <div class="col-2"><input type="number" name="piece_count" class="form-control form-control-sm<?= invalid_class($formErrors, 'piece_count') ?>" placeholder="Pcs" value="0"><?= field_feedback($formErrors, 'piece_count') ?></div>
                    <div class="col-3"><input type="number" name="base_price" step="0.01" class="form-control form-control-sm<?= invalid_class($formErrors, 'base_price') ?>" placeholder="Price" required><?= field_feedback($formErrors, 'base_price') ?></div>
                    <div class="col-1 d-flex align-items-center"><input type="checkbox" name="is_available" checked></div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-sm btn-cc-primary w-100">Add Variant</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../../layouts/admin_footer.php'; ?>
