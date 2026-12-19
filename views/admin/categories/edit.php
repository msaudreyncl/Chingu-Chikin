<?php
$formErrors = $_SESSION['_form_errors'] ?? [];
unset($_SESSION['_form_errors']);

/**
 * views/admin/categories/edit.php
 */
$pageTitle = 'Edit Category';
$extraCss  = ['public/assets/css/admin.css'];
require __DIR__ . '/../../layouts/admin_header.php';
?>
<?php if ($msg = flash('error')): ?><div class="alert alert-danger"><?= e($msg) ?></div><?php endif; ?>
<?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold mb-0">Edit Category</h1>
    <a href="<?= e(base_url('admin/categories')) ?>" class="btn btn-outline-secondary btn-sm">← Back</a>
</div>

<div class="card cc-card" style="max-width:600px;">
    <div class="card-body">
        <form method="POST" action="<?= e(base_url('admin/categories/' . (int) $category['category_id'] . '/update')) ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="category_id" value="<?= (int) $category['category_id'] ?>">
            <div class="mb-3">
                <label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control<?= invalid_class($formErrors, 'name') ?>" value="<?= e($category['name']) ?>" required><?= field_feedback($formErrors, 'name') ?>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Description</label>
                <textarea name="description" class="form-control<?= invalid_class($formErrors, 'description') ?>" rows="3"><?= e($category['description'] ?? '') ?></textarea><?= field_feedback($formErrors, 'description') ?>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Image</label>
                <?php if ($category['image_path']): ?>
                    <div class="mb-2">
                        <img src="<?= e(image_url($category['image_path'])) ?>" alt="" style="height:60px; border-radius:4px;">
                    </div>
                <?php endif; ?>
                <input type="file" name="image" class="form-control<?= invalid_class($formErrors, 'image') ?>" accept="image/*"><?= field_feedback($formErrors, 'image') ?>
                <div class="form-text">Leave empty to keep current image. Max 2 MB.</div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Display Order</label>
                <input type="number" name="display_order" class="form-control<?= invalid_class($formErrors, 'display_order') ?>" value="<?= (int) $category['display_order'] ?>"><?= field_feedback($formErrors, 'display_order') ?>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" name="is_active" class="form-check-input" id="isActive"
                       <?= $category['is_active'] ? 'checked' : '' ?>>
                <label class="form-check-label" for="isActive">Active</label>
            </div>
            <button type="submit" class="btn btn-cc-primary">Save Changes</button>
        </form>
    </div>
</div>
<?php require __DIR__ . '/../../layouts/admin_footer.php'; ?>
