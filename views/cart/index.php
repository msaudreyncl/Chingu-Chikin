<?php
$asset = static fn (string $file): string => base_url('public/assets/' . $file);
$imageDir = __DIR__ . '/../../public/assets/images/';
$menuHref = base_url() . '#menu';
require __DIR__ . '/../menu/icons.php';

$cart     = $_SESSION['cart'] ?? [];
$subtotal = 0.0;
$count    = 0;
foreach ($cart as $item) {
    $subtotal += (float) $item['line_total'];
    $count    += (int) $item['quantity'];
}
$placeholder = base_url('public/assets/images/placeholder.jpg');
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Your Cart | Chingu Chikin</title>
    <link rel="stylesheet" href="<?= e($asset('css/storefront.css')) ?>">
    <link rel="stylesheet" href="<?= e($asset('css/cart-redesign.css')) ?>">
</head>
<body class="cart-page">
<?php require __DIR__ . '/../menu/navbar.php'; ?>
<main class="ct store-container">

<?php if ($msg = flash('success')): ?>
    <div class="ct-flash ct-flash-ok" role="status">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
        <span><?= e($msg) ?></span>
    </div>
<?php endif; ?>
<?php if ($msg = flash('error')): ?>
    <div class="ct-flash ct-flash-err" role="alert">
        <span><?= e($msg) ?></span>
    </div>
<?php endif; ?>

<div class="ct-head">
    <h1 class="ct-title">Your cart</h1>
    <?php if (!empty($cart)): ?>
        <span class="ct-count"><?= $count ?> item<?= $count === 1 ? '' : 's' ?></span>
    <?php endif; ?>
</div>

<?php if (empty($cart)): ?>
    <div class="ct-empty">
        <?= storefront_icon('shopping-cart') ?>
        <h2>Your cart is empty</h2>
        <a href="<?= e($menuHref) ?>" class="ct-btn">Browse the menu</a>
    </div>
<?php else: ?>
    <div class="ct-grid">
        <!-- Items -->
        <div class="ct-items">
            <ul class="ct-list">
                <?php foreach ($cart as $cartKey => $item):
                    $qty = (int) $item['quantity'];
                    $img = !empty($item['image_path']) ? image_url($item['image_path']) : null;
                ?>
                    <li class="ct-item">
                        <div class="ct-thumb">
                            <?php if ($img): ?>
                                <img src="<?= e($img) ?>" alt="" onerror="this.src='<?= e($placeholder) ?>'">
                            <?php else: ?>
                                <span aria-hidden="true"><?= e(mb_strtoupper(mb_substr($item['product_name'], 0, 1))) ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="ct-info">
                            <div class="ct-name"><?= e($item['product_name']) ?></div>
                            <div class="ct-variant"><?= e($item['variant_label']) ?></div>
                            <div class="ct-unit"><?= format_currency((float) $item['unit_price']) ?> each</div>
                        </div>

                        <div class="ct-qty" role="group" aria-label="Quantity for <?= e($item['product_name']) ?>">
                            <form method="POST" action="<?= e(base_url('cart/update')) ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="cart_key" value="<?= e($cartKey) ?>">
                                <input type="hidden" name="quantity" value="<?= max(1, $qty - 1) ?>">
                                <button type="submit" aria-label="Decrease quantity" <?= $qty <= 1 ? 'disabled' : '' ?>>−</button>
                            </form>
                            <span class="ct-qty-n" aria-live="polite"><?= $qty ?></span>
                            <form method="POST" action="<?= e(base_url('cart/update')) ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="cart_key" value="<?= e($cartKey) ?>">
                                <input type="hidden" name="quantity" value="<?= $qty + 1 ?>">
                                <button type="submit" aria-label="Increase quantity" <?= $qty >= CartController::MAX_QUANTITY ? 'disabled' : '' ?>>+</button>
                            </form>
                        </div>

                        <div class="ct-line">
                            <div class="ct-line-total cc-price"><?= format_currency((float) $item['line_total']) ?></div>
                            <form method="POST" action="<?= e(base_url('cart/remove')) ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="cart_key" value="<?= e($cartKey) ?>">
                                <button type="submit" class="ct-remove">Remove</button>
                            </form>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>

            <a href="<?= e($menuHref) ?>" class="ct-back">← Add more from the menu</a>
        </div>

        <!-- Summary -->
        <aside class="ct-summary" aria-label="Order summary">
            <h2 class="ct-sum-title">Order summary</h2>
            <div class="ct-row"><span>Subtotal (<?= $count ?> item<?= $count === 1 ? '' : 's' ?>)</span><span><?= format_currency($subtotal) ?></span></div>
            <div class="ct-row ct-grand"><span>Total</span><strong class="cc-price"><?= format_currency($subtotal) ?></strong></div>
            <a href="<?= e(base_url('checkout')) ?>" class="ct-btn ct-btn-block">Go to checkout</a>
            <p class="ct-fine">Choose a pickup time at checkout. Pay in cash when you collect your order.</p>
        </aside>
    </div>
<?php endif; ?>

</main>
<?php require __DIR__ . '/../menu/footer.php'; ?>
</body>
</html>
