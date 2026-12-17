<?php
$formErrors = $_SESSION['_form_errors'] ?? [];
unset($_SESSION['_form_errors']);

/**
 * views/admin/products/create.php
 */
$pageTitle = 'New Product';
$extraCss  = ['public/assets/css/admin.css'];
require __DIR__ . '/../../layouts/admin_header.php';
?>
<?php if ($msg = flash('error')): ?><div class="alert alert-danger"><?= e($msg) ?></div><?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold mb-0">New Product</h1>
    <a href="<?= e(base_url('admin/products')) ?>" class="btn btn-outline-secondary btn-sm">← Back</a>
</div>

<div class="card cc-card" style="max-width:600px;">
    <div class="card-body">
        <form method="POST" action="<?= e(base_url('admin/products/store')) ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                <select name="category_id" class="form-select<?= invalid_class($formErrors, 'category_id') ?>" required>
                    <option value="">— Select category —</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int) $cat['category_id'] ?>"><?= e($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select><?= field_feedback($formErrors, 'category_id') ?>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control<?= invalid_class($formErrors, 'name') ?>" required><?= field_feedback($formErrors, 'name') ?>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Description</label>
                <textarea name="description" class="form-control<?= invalid_class($formErrors, 'description') ?>" rows="3"></textarea><?= field_feedback($formErrors, 'description') ?>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Image</label>
                <input type="file" name="image" class="form-control<?= invalid_class($formErrors, 'image') ?>" accept="image/*"><?= field_feedback($formErrors, 'image') ?>
                <div class="form-text">JPEG, PNG, or WebP. Max 2 MB.</div>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" name="is_available" class="form-check-input" id="isAvail" checked>
                <label class="form-check-label" for="isAvail">Available</label>
            </div>
            <button type="submit" class="btn btn-cc-primary">Create Product</button>
        </form>
    </div>
</div>
<?php require __DIR__ . '/../../layouts/admin_footer.php'; ?>
