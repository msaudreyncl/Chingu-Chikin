<?php
$pageTitle = 'Delete Product';
$extraCss = ['public/assets/css/admin.css'];
require __DIR__ . '/../../layouts/admin_header.php';
?>

<h1 class="page-title mb-4">Delete Product</h1>
<?php if ($message = flash('error')): ?>
    <div class="alert alert-danger" role="alert"><?= e($message) ?></div>
<?php endif; ?>

<div class="card cc-card col-lg-7">
    <div class="card-body">
        <p>Permanently delete <strong><?= e($product['name']) ?></strong> and its variants.</p>
        <p>Products linked to orders can be marked unavailable from the Edit Product page.</p>
        <form method="POST" action="<?= e(base_url('admin/products/destroy')) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="product_id" value="<?= (int) $product['product_id'] ?>">
            <div class="mb-3">
                <label for="deletePassword" class="form-label">Current administrator password</label>
                <input type="password" id="deletePassword" name="password" class="form-control"
                       autocomplete="current-password" required>
            </div>
            <button type="submit" class="btn btn-danger">Delete Product</button>
            <a href="<?= e(base_url('admin/products')) ?>" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../../layouts/admin_footer.php'; ?>
