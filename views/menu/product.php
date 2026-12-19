<?php
$asset = static fn (string $file): string => base_url('public/assets/' . $file);
$imageDir = __DIR__ . '/../../public/assets/images/';
$menuHref = base_url() . '#menu';
require __DIR__ . '/icons.php';

$imageSrc   = !empty($product['image_path'])
    ? image_url($product['image_path'])
    : base_url('public/assets/images/placeholder.jpg');

$variants = $product['is_available'] ? $product['variants'] : [];

// ---- Split "6 pcs / Original" into size + flavor ---------------------------
$split   = true;
$combinations = [];
$sizes   = [];   // size label => piece_count (for ordering)
$flavors = [];   // flavor labels in order of first appearance
$parts   = [];   // variant_id => [size, flavor]

foreach ($variants as $v) {
    $bits = array_map('trim', explode(' / ', (string) $v['label'], 2));
    if (count($bits) !== 2 || $bits[0] === '' || $bits[1] === '') {
        $split = false;
        break;
    }
    [$size, $flavor] = $bits;
    if (isset($combinations[$size][$flavor])) {
        $split = false;
        break;
    }
    $combinations[$size][$flavor] = true;
    $parts[(int) $v['variant_id']] = [$size, $flavor];
    if (!isset($sizes[$size])) { $sizes[$size] = (int) ($v['piece_count'] ?? 0); }
    if (!in_array($flavor, $flavors, true)) { $flavors[] = $flavor; }
}
if ($split) {
    asort($sizes);                 // smallest piece count first
    $sizeNames = array_keys($sizes);
}

// Cheapest price per size, used for the "from ₱149" hint on the size cards
$fromPrice = [];
if ($split) {
    foreach ($variants as $v) {
        $s = $parts[(int) $v['variant_id']][0];
        $p = (float) $v['base_price'];
        $fromPrice[$s] = isset($fromPrice[$s]) ? min($fromPrice[$s], $p) : $p;
    }
}

$first = $variants[0] ?? null;
$firstPrice = (float) ($first['base_price'] ?? 0);
$firstLabel = $first['label'] ?? '';
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($product['name']) ?> | Chingu Chikin</title>
    <link rel="stylesheet" href="<?= e($asset('css/storefront.css')) ?>">
    <link rel="stylesheet" href="<?= e($asset('css/product-detail.css')) ?>">
    <script src="<?= e($asset('js/variant-picker.js')) ?>" defer></script>
    <script src="<?= e($asset('js/size-flavor-picker.js')) ?>" defer></script>
</head>
<body>
<?php require __DIR__ . '/navbar.php'; ?>
<main class="pd store-container">

<nav aria-label="Breadcrumb" class="pd-breadcrumb">
    <a href="<?= e($menuHref) ?>">Menu</a>
    <span aria-hidden="true">/</span>
    <a href="<?= e(base_url('menu')) ?>?category=<?= (int) $product['category_id'] ?>#menu"><?= e($product['category_name']) ?></a>
</nav>

<?php if ($msg = flash('error')): ?>
    <p class="notice" role="alert"><?= e($msg) ?></p>
<?php endif; ?>

<div class="pd-grid">
    <!-- Product image -->
    <div class="pd-photo">
        <div class="pd-media">
            <img src="<?= e($imageSrc) ?>"
                 alt="<?= e($product['name']) ?>"
                 class="pd-img"
                 onerror="this.src='<?= e(base_url('public/assets/images/placeholder.jpg')) ?>'">
        </div>
    </div>

    <!-- Product info + order form -->
    <div class="pd-details">
        <h1 class="pd-title"><?= e($product['name']) ?></h1>

        <?php if (!empty($product['description'])): ?>
            <p class="pd-desc"><?= e($product['description']) ?></p>
        <?php endif; ?>

        <?php if (empty($variants)): ?>
            <div class="notice">This product is currently unavailable.</div>
        <?php else: ?>
            <form method="POST" action="<?= e(base_url('cart/add')) ?>" id="addToCartForm">
                <?= csrf_field() ?>

                <!-- Real radios: always present, drive the cart + price script -->
                <fieldset class="pd-field" id="variantGroup">
                    <legend class="pd-label">Size or variant</legend>
                    <div class="pd-flat">
                        <?php foreach ($variants as $i => $variant):
                            $vid = (int) $variant['variant_id']; ?>
                            <input type="radio" class="pd-variant" name="variant_id"
                                   id="variant_<?= $vid ?>"
                                   value="<?= $vid ?>"
                                   data-label="<?= e($variant['label']) ?>"
                                   data-price="<?= (float) $variant['base_price'] ?>"
                                   <?php if ($split): ?>
                                   data-size="<?= e($parts[$vid][0]) ?>"
                                   data-flavor="<?= e($parts[$vid][1]) ?>"
                                   <?php endif; ?>
                                   <?= $i === 0 ? 'checked' : '' ?>>
                            <label class="pd-size" for="variant_<?= $vid ?>">
                                <strong><?= e($variant['label']) ?></strong>
                                <span class="pd-size-from"><?= format_currency((float) $variant['base_price']) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>

                <?php if ($split): ?>
                    <div id="sizeFlavorPicker" hidden>
                        <!-- Size -->
                        <fieldset class="pd-field">
                            <legend class="pd-label">Size</legend>
                            <div class="pd-sizes">
                                <?php foreach ($sizeNames as $sn): ?>
                                    <button type="button" class="pd-size" aria-pressed="false" data-size="<?= e($sn) ?>">
                                        <span class="pd-size-name"><?= e($sn) ?></span>
                                        <span class="pd-size-from">from <?= e(format_currency($fromPrice[$sn])) ?></span>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </fieldset>

                        <!-- Flavor -->
                        <fieldset class="pd-field">
                            <legend class="pd-label">Flavor</legend>
                            <div class="pd-flavors">
                                <?php foreach ($flavors as $fl): ?>
                                    <button type="button" class="pd-flavor" aria-pressed="false" data-flavor="<?= e($fl) ?>">
                                        <span class="pd-flavor-name"><?= e($fl) ?></span>
                                        <span class="pd-flavor-add"></span>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </fieldset>
                    </div>
                <?php endif; ?>

                <!-- Quantity -->
                <div class="pd-field">
                    <label class="pd-label" for="qtyInput">Quantity</label>
                    <div class="pd-qty">
                        <button type="button" id="qtyMinus" aria-label="Decrease quantity">−</button>
                        <input type="number" name="quantity" id="qtyInput" value="1" min="1" max="20" inputmode="numeric">
                        <button type="button" id="qtyPlus" aria-label="Increase quantity">+</button>
                    </div>
                </div>

                <!-- Summary + action (sticks to the bottom of the screen on phones) -->
                <div class="pd-buy<?= ($user['role'] ?? null) !== 'admin' ? ' pd-buy-sticky' : '' ?>">
                    <div class="pd-summary">
                        <div class="pd-selected">
                            <span class="pd-selected-label">Your pick</span>
                            <span id="pdSelected"><?= e($firstLabel) ?></span>
                        </div>
                        <div class="pd-lines">
                            <span>Unit price <strong class="cc-price" id="displayUnitPrice"><?= format_currency($firstPrice) ?></strong></span>
                        </div>
                        <div class="pd-total">
                            <span>Total</span>
                            <strong class="cc-price" id="displayTotal" aria-live="polite"><?= format_currency($firstPrice) ?></strong>
                        </div>
                    </div>

                    <?php if (($user['role'] ?? null) === 'customer'): ?>
                        <button type="submit" id="addToCartBtn" class="pd-cta">
                            <?= storefront_icon('shopping-cart') ?>
                            Add to cart
                        </button>
                    <?php elseif (!$user): ?>
                        <a href="<?= e(base_url('auth/login')) ?>" class="pd-cta">Sign in to order</a>
                    <?php else: ?>
                        <p class="pd-note">You're signed in as an administrator. Sign in with a customer account to order.</p>
                    <?php endif; ?>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>

</main>
<?php require __DIR__ . '/footer.php'; ?>
</body>
</html>