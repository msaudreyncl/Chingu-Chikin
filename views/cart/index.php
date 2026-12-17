<?php
/**
 * views/cart/index.php
 */

$pageTitle = 'Your Cart';
$extraCss  = ['public/assets/css/cart.css'];

require __DIR__ . '/../layouts/header.php';

$cart     = $_SESSION['cart'] ?? [];
$promo    = $_SESSION['promo'] ?? null;
$subtotal = 0.0;
foreach ($cart as $item) {
    $subtotal += (float) $item['line_total'];
}
$discount = $promo ? (float) $promo['discount_amount'] : 0.0;
// Recalculate discount in case cart changed since promo was applied
if ($promo) {
    if ($promo['discount_type'] === 'flat') {
        $discount = min((float) $promo['discount_amount'], $subtotal);
    } else {
        $discount = round($subtotal * ((float) $promo['discount_value'] / 100), 2);
    }
}
$total = max(0.0, $subtotal - $discount);
?>

<?php if ($msg = flash('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= e($msg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<?php if ($msg = flash('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= e($msg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<h1 class="fw-bold mb-4">Your Cart</h1>

<?php if (empty($cart)): ?>
    <div class="text-center py-5">
        <div class="mb-3" style="font-size: 4rem;">🛒</div>
        <h4 class="text-muted">Your cart is empty</h4>
        <p class="text-muted">Add some delicious chicken to get started!</p>
        <a href="<?= e(base_url('menu')) ?>" class="btn btn-cc-primary mt-2">Browse Menu</a>
    </div>
<?php else: ?>
    <div class="row g-4">
        <!-- Cart items -->
        <div class="col-lg-8">
            <div class="card cc-card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-cc mb-0">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Unit Price</th>
                                    <th class="text-end">Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cart as $cartKey => $item): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold"><?= e($item['product_name']) ?></div>
                                            <div class="text-muted small"><?= e($item['variant_label']) ?></div>
                                            <?php if (!empty($item['flavors'])): ?>
                                                <div class="text-muted small mt-1">
                                                    <?php foreach ($item['flavors'] as $f): ?>
                                                        <span class="badge bg-light text-dark border me-1">
                                                            <?= e($f['flavor_name']) ?> × <?= (int) $f['pieces'] ?>pcs
                                                        </span>
                                                    <?php endforeach; ?>
                                                    <?php if ($item['item_surcharge'] > 0): ?>
                                                        <span class="text-warning small">(+<?= format_currency((float) $item['item_surcharge']) ?> surcharge)</span>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center align-middle">
                                            <div class="d-flex align-items-center justify-content-center gap-1">
                                                <form method="POST" action="<?= e(base_url('cart/update')) ?>">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="cart_key" value="<?= e($cartKey) ?>">
                                                    <input type="hidden" name="quantity" value="<?= max(1, (int) $item['quantity'] - 1) ?>">
                                                    <button type="submit" class="btn btn-outline-secondary btn-sm px-2 py-0"
                                                            <?= $item['quantity'] <= 1 ? 'disabled' : '' ?>>−</button>
                                                </form>
                                                <span class="fw-semibold px-1"><?= (int) $item['quantity'] ?></span>
                                                <form method="POST" action="<?= e(base_url('cart/update')) ?>">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="cart_key" value="<?= e($cartKey) ?>">
                                                    <input type="hidden" name="quantity" value="<?= (int) $item['quantity'] + 1 ?>">
                                                    <button type="submit" class="btn btn-outline-secondary btn-sm px-2 py-0">+</button>
                                                </form>
                                            </div>
                                        </td>
                                        <td class="text-end align-middle">
                                            <span class="cc-price"><?= format_currency((float) $item['unit_price'] + (float) $item['item_surcharge']) ?></span>
                                        </td>
                                        <td class="text-end align-middle">
                                            <span class="cc-price fw-bold"><?= format_currency((float) $item['line_total']) ?></span>
                                        </td>
                                        <td class="text-end align-middle">
                                            <form method="POST" action="<?= e(base_url('cart/remove')) ?>">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="cart_key" value="<?= e($cartKey) ?>">
                                                <button type="submit" class="btn btn-outline-danger btn-sm"
                                                        title="Remove">&times;</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="mt-3">
                <a href="<?= e(base_url('menu')) ?>" class="cc-link">← Continue Shopping</a>
            </div>
        </div>

        <!-- Order summary + promo -->
        <div class="col-lg-4">
            <!-- Promo code -->
            <div class="card cc-card mb-3">
                <div class="card-header fw-semibold">Promo Code</div>
                <div class="card-body">
                    <?php if ($promo): ?>
                        <div class="alert alert-success py-2 mb-2">
                            <strong><?= e($promo['code']) ?></strong> applied — saving <?= format_currency($discount) ?>
                        </div>
                        <form method="POST" action="<?= e(base_url('cart/remove-promo')) ?>">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-outline-danger w-100">Remove Promo</button>
                        </form>
                    <?php else: ?>
                        <form method="POST" action="<?= e(base_url('cart/apply-promo')) ?>">
                            <?= csrf_field() ?>
                            <div class="input-group">
                                <input type="text" name="promo_code" class="form-control"
                                       placeholder="Enter code" style="text-transform:uppercase;">
                                <button type="submit" class="btn btn-cc-primary">Apply</button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Totals -->
            <div class="card cc-card mb-3">
                <div class="card-header fw-semibold">Order Summary</div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span><?= format_currency($subtotal) ?></span>
                    </div>
                    <?php if ($discount > 0): ?>
                        <div class="d-flex justify-content-between mb-2 text-success">
                            <span>Discount (<?= e($promo['code']) ?>)</span>
                            <span>−<?= format_currency($discount) ?></span>
                        </div>
                    <?php endif; ?>
                    <hr>
                    <div class="d-flex justify-content-between fs-5 fw-bold">
                        <span>Total</span>
                        <span class="cc-price"><?= format_currency($total) ?></span>
                    </div>
                </div>
            </div>

            <a href="<?= e(base_url('checkout')) ?>" class="btn btn-cc-primary btn-lg w-100">
                Proceed to Checkout →
            </a>
        </div>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
