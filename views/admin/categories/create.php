<?php
$formErrors = $_SESSION['_form_errors'] ?? [];
unset($_SESSION['_form_errors']);

/**
 * views/admin/categories/create.php
 */
$pageTitle = 'New Category';
$extraCss  = ['public/assets/css/admin.css'];
require __DIR__ . '/../../layouts/admin_header.php';
?>
<?php if ($msg = flash('error')): ?><div class="alert alert-danger"><?= e($msg) ?></div><?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold mb-0">New Category</h1>
    <a href="<?= e(base_url('admin/categories')) ?>" class="btn btn-outline-secondary btn-sm">← Back</a>
</div>

<div class="card cc-card" style="max-width:600px;">
    <div class="card-body">
        <form method="POST" action="<?= e(base_url('admin/categories/store')) ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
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
            <div class="mb-3">
                <label class="form-label fw-semibold">Display Order</label>
                <input type="number" name="display_order" class="form-control<?= invalid_class($formErrors, 'display_order') ?>" value="0"><?= field_feedback($formErrors, 'display_order') ?>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" name="is_active" class="form-check-input" id="isActive" checked>
                <label class="form-check-label" for="isActive">Active</label>
            </div>
            <button type="submit" class="btn btn-cc-primary">Create Category</button>
        </form>
    </div>
</div>
<?php require __DIR__ . '/../../layouts/admin_footer.php'; ?>
