<?php
$formErrors = $_SESSION['_form_errors'] ?? [];
unset($_SESSION['_form_errors']);

$pageTitle = 'New Promo Code'; $extraCss = ['public/assets/css/admin.css'];
require __DIR__ . '/../../layouts/header.php';
?>
<?php if ($msg = flash('error')): ?><div class="alert alert-danger"><?= e($msg) ?></div><?php endif; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold mb-0">New Promo Code</h1>
    <a href="<?= e(base_url('admin/promos')) ?>" class="btn btn-outline-secondary btn-sm">← Back</a>
</div>
<div class="card cc-card" style="max-width:600px;">
    <div class="card-body">
        <form method="POST" action="<?= e(base_url('admin/promos/store')) ?>">
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label fw-semibold">Code</label><input type="text" name="code" class="form-control<?= invalid_class($formErrors, 'code') ?>" style="text-transform:uppercase;" required><?= field_feedback($formErrors, 'code') ?></div>
            <div class="mb-3"><label class="form-label fw-semibold">Description</label><textarea name="description" class="form-control<?= invalid_class($formErrors, 'description') ?>" rows="2"></textarea><?= field_feedback($formErrors, 'description') ?></div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Discount Type</label>
                <select name="discount_type" class="form-select<?= invalid_class($formErrors, 'discount_type') ?>" required>
                    <option value="flat">Flat (₱)</option>
                    <option value="percentage">Percentage (%)</option>
                </select><?= field_feedback($formErrors, 'discount_type') ?>
            </div>
            <div class="mb-3"><label class="form-label fw-semibold">Discount Value</label><input type="number" step="0.01" name="discount_value" class="form-control<?= invalid_class($formErrors, 'discount_value') ?>" required><?= field_feedback($formErrors, 'discount_value') ?></div>
            <div class="mb-3"><label class="form-label fw-semibold">Min Order Amount (₱)</label><input type="number" step="0.01" name="min_order_amount" class="form-control<?= invalid_class($formErrors, 'min_order_amount') ?>" value="0"><?= field_feedback($formErrors, 'min_order_amount') ?></div>
            <div class="mb-3"><label class="form-label fw-semibold">Max Uses (blank = unlimited)</label><input type="number" name="max_uses" class="form-control<?= invalid_class($formErrors, 'max_uses') ?>"><?= field_feedback($formErrors, 'max_uses') ?></div>
            <div class="mb-3"><label class="form-label fw-semibold">Per User Limit (blank = unlimited)</label><input type="number" name="per_user_limit" class="form-control<?= invalid_class($formErrors, 'per_user_limit') ?>"><?= field_feedback($formErrors, 'per_user_limit') ?></div>
            <div class="row g-2 mb-3">
                <div class="col"><label class="form-label fw-semibold">Valid From</label><input type="date" name="valid_from" class="form-control<?= invalid_class($formErrors, 'valid_from') ?>" required><?= field_feedback($formErrors, 'valid_from') ?></div>
                <div class="col"><label class="form-label fw-semibold">Valid Until</label><input type="date" name="valid_until" class="form-control<?= invalid_class($formErrors, 'valid_until') ?>" required><?= field_feedback($formErrors, 'valid_until') ?></div>
            </div>
            <div class="mb-3 form-check"><input type="checkbox" name="is_active" class="form-check-input" id="isAct" checked><label class="form-check-label" for="isAct">Active</label></div>
            <button type="submit" class="btn btn-cc-primary">Create Promo</button>
        </form>
    </div>
</div>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>
