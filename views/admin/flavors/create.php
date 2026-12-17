<?php
$formErrors = $_SESSION['_form_errors'] ?? [];
unset($_SESSION['_form_errors']);

$pageTitle = 'New Flavor'; $extraCss = ['public/assets/css/admin.css'];
require __DIR__ . '/../../layouts/header.php';
?>
<?php if ($msg = flash('error')): ?><div class="alert alert-danger"><?= e($msg) ?></div><?php endif; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold mb-0">New Flavor</h1>
    <a href="<?= e(base_url('admin/flavors')) ?>" class="btn btn-outline-secondary btn-sm">← Back</a>
</div>
<div class="card cc-card" style="max-width:500px;">
    <div class="card-body">
        <form method="POST" action="<?= e(base_url('admin/flavors/store')) ?>">
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label fw-semibold">Name</label><input type="text" name="name" class="form-control<?= invalid_class($formErrors, 'name') ?>" required><?= field_feedback($formErrors, 'name') ?></div>
            <div class="mb-3 form-check"><input type="checkbox" name="is_premium" class="form-check-input" id="isPrem"><label class="form-check-label" for="isPrem">Premium Flavor</label></div>
            <div class="mb-3"><label class="form-label fw-semibold">Surcharge per Piece (₱)</label><input type="number" step="0.01" name="surcharge_amount" class="form-control<?= invalid_class($formErrors, 'surcharge_amount') ?>" value="0.00"><?= field_feedback($formErrors, 'surcharge_amount') ?></div>
            <div class="mb-3 form-check"><input type="checkbox" name="is_active" class="form-check-input" id="isAct" checked><label class="form-check-label" for="isAct">Active</label></div>
            <button type="submit" class="btn btn-cc-primary">Create Flavor</button>
        </form>
    </div>
</div>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>
