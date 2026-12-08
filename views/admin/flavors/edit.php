<?php
$formErrors = $_SESSION['_form_errors'] ?? [];
unset($_SESSION['_form_errors']);

$pageTitle = 'Edit Flavor'; $extraCss = ['public/assets/css/admin.css'];
require __DIR__ . '/../../layouts/header.php';
?>
<?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold mb-0">Edit Flavor: <?= e($flavor['name']) ?></h1>
    <a href="<?= e(base_url('admin/flavors')) ?>" class="btn btn-outline-secondary btn-sm">← Back</a>
</div>
<div class="card cc-card" style="max-width:500px;">
    <div class="card-body">
        <form method="POST" action="<?= e(base_url('admin/flavors/' . (int) $flavor['flavor_id'] . '/update')) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="flavor_id" value="<?= (int) $flavor['flavor_id'] ?>">
            <div class="mb-3"><label class="form-label fw-semibold">Name</label><input type="text" name="name" class="form-control<?= invalid_class($formErrors, 'name') ?>" value="<?= e($flavor['name']) ?>" required><?= field_feedback($formErrors, 'name') ?></div>
            <div class="mb-3 form-check"><input type="checkbox" name="is_premium" class="form-check-input" id="isPrem" <?= $flavor['is_premium'] ? 'checked' : '' ?>><label class="form-check-label" for="isPrem">Premium</label></div>
            <div class="mb-3"><label class="form-label fw-semibold">Surcharge (₱/pc)</label><input type="number" step="0.01" name="surcharge_amount" class="form-control<?= invalid_class($formErrors, 'surcharge_amount') ?>" value="<?= (float) $flavor['surcharge_amount'] ?>"><?= field_feedback($formErrors, 'surcharge_amount') ?></div>
            <div class="mb-3 form-check"><input type="checkbox" name="is_active" class="form-check-input" id="isAct" <?= $flavor['is_active'] ? 'checked' : '' ?>><label class="form-check-label" for="isAct">Active</label></div>
            <button type="submit" class="btn btn-cc-primary">Save Changes</button>
        </form>
    </div>
</div>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>
