<?php
/**
 * views/menu/product.php
 *
 * Product detail page. Variables supplied by MenuController::product():
 *   $product  — product row + variants array
 *   $flavors  — array of active flavors for this product
 */

$pageTitle = e($product['name']);
$extraCss  = ['public/assets/css/menu.css'];
$extraJs   = ['public/assets/js/flavor-picker.js'];

require __DIR__ . '/../layouts/header.php';

$user       = current_user();
$imageSrc   = !empty($product['image_path'])
    ? base_url($product['image_path'])
    : base_url('public/assets/images/placeholder.jpg');
$hasFlavors = !empty($flavors);
// Check if any variant supports flavor picking
$anyVariantHasFlavors = false;
foreach ($product['variants'] as $v) {
    if ((int) $v['max_flavors'] > 0) {
        $anyVariantHasFlavors = true;
        break;
    }
}
?>

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= e(base_url('menu')) ?>" class="cc-link">Menu</a></li>
        <li class="breadcrumb-item"><a href="<?= e(base_url('menu')) ?>?category=<?= (int) $product['category_id'] ?>" class="cc-link"><?= e($product['category_name']) ?></a></li>
        <li class="breadcrumb-item active"><?= e($product['name']) ?></li>
    </ol>
</nav>

<?php if ($msg = flash('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= e($msg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row g-4">
    <!-- Product image -->
    <div class="col-md-5">
        <img src="<?= e($imageSrc) ?>"
             alt="<?= e($product['name']) ?>"
             class="img-fluid rounded cc-product-detail-img w-100"
             onerror="this.src='<?= e(base_url('public/assets/images/placeholder.jpg')) ?>'">
    </div>

    <!-- Product info + order form -->
    <div class="col-md-7">
        <p class="text-muted small mb-1"><?= e($product['category_name']) ?></p>
        <h1 class="fw-bold mb-2"><?= e($product['name']) ?></h1>

        <?php if (!empty($product['description'])): ?>
            <p class="text-muted mb-3"><?= e($product['description']) ?></p>
        <?php endif; ?>

        <?php if (empty($product['variants'])): ?>
            <div class="alert alert-warning">This product is currently unavailable.</div>
        <?php else: ?>
            <form method="POST" action="<?= e(base_url('cart/add')) ?>" id="addToCartForm">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= (int) $product['product_id'] ?>">

                <!-- Variant selector -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Select Size / Variant</label>
                    <div class="d-flex flex-wrap gap-2" id="variantGroup">
                        <?php foreach ($product['variants'] as $i => $variant): ?>
                            <input type="radio" class="btn-check" name="variant_id"
                                   id="variant_<?= (int) $variant['variant_id'] ?>"
                                   value="<?= (int) $variant['variant_id'] ?>"
                                   data-piece-count="<?= (int) $variant['piece_count'] ?>"
                                   data-max-flavors="<?= (int) $variant['max_flavors'] ?>"
                                   data-price="<?= (float) $variant['base_price'] ?>"
                                   <?= $i === 0 ? 'checked' : '' ?>>
                            <label class="btn btn-outline-secondary"
                                   for="variant_<?= (int) $variant['variant_id'] ?>">
                                <strong><?= e($variant['label']) ?></strong>
                                <span class="cc-price ms-1"><?= format_currency((float) $variant['base_price']) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Quantity -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Quantity</label>
                    <div class="input-group" style="max-width: 140px;">
                        <button type="button" class="btn btn-outline-secondary" id="qtyMinus">−</button>
                        <input type="number" name="quantity" id="qtyInput"
                               value="1" min="1" max="20" class="form-control text-center">
                        <button type="button" class="btn btn-outline-secondary" id="qtyPlus">+</button>
                    </div>
                </div>

                <?php if ($hasFlavors && $anyVariantHasFlavors): ?>
                    <!-- Flavor picker (shown/hidden by JS based on selected variant) -->
                    <div id="flavorPickerSection" class="mb-3">
                        <label class="form-label fw-semibold">Choose Your Flavors</label>
                        <div id="flavorPickerInfo" class="text-muted small mb-2">
                            <!-- JS fills: "Select up to X flavors for Y pieces" -->
                        </div>
                        <div id="flavorPickerInfo2" class="text-muted small mb-2">
                            Remaining pieces: <strong id="remainingPieces">0</strong>
                            &nbsp;|&nbsp; Surcharge: <strong id="totalSurcharge">₱0.00</strong>
                        </div>
                        <div class="row g-2" id="flavorInputs">
                            <?php foreach ($flavors as $flavor): ?>
                                <div class="col-6 col-sm-4">
                                    <div class="p-2 border rounded flavor-item <?= $flavor['is_premium'] ? 'border-warning' : '' ?>">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="small fw-semibold"><?= e($flavor['name']) ?></span>
                                            <?php if ($flavor['is_premium']): ?>
                                                <span class="badge bg-warning text-dark" style="font-size:0.65rem;">
                                                    +<?= format_currency((float) $flavor['surcharge_amount']) ?>/pc
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <input type="number"
                                               class="form-control form-control-sm flavor-input"
                                               name="flavor_allocations[<?= (int) $flavor['flavor_id'] ?>]"
                                               data-flavor-id="<?= (int) $flavor['flavor_id'] ?>"
                                               data-surcharge="<?= (float) $flavor['surcharge_amount'] ?>"
                                               value="0" min="0" placeholder="0">
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div id="flavorError" class="text-danger small mt-2 d-none"></div>
                    </div>
                <?php endif; ?>

                <!-- Selected variant summary -->
                <div class="mb-3">
                    <div class="p-3 bg-light rounded">
                        <div class="d-flex justify-content-between">
                            <span>Unit price:</span>
                            <strong class="cc-price" id="displayUnitPrice">
                                <?= format_currency((float) ($product['variants'][0]['base_price'] ?? 0)) ?>
                            </strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Flavor surcharge:</span>
                            <strong class="cc-price" id="displaySurcharge">₱0.00</strong>
                        </div>
                        <hr class="my-1">
                        <div class="d-flex justify-content-between fs-5">
                            <span class="fw-bold">Total:</span>
                            <strong class="cc-price" id="displayTotal">
                                <?= format_currency((float) ($product['variants'][0]['base_price'] ?? 0)) ?>
                            </strong>
                        </div>
                    </div>
                </div>

                <?php if ($user): ?>
                    <button type="submit" id="addToCartBtn" class="btn btn-cc-primary btn-lg w-100">
                        🛒 Add to Cart
                    </button>
                <?php else: ?>
                    <a href="<?= e(base_url('auth/login')) ?>" class="btn btn-cc-primary btn-lg w-100">
                        Sign In to Order
                    </a>
                <?php endif; ?>
            </form>

            <!-- Pass flavor + variant data to JS -->
            <?php if ($hasFlavors && $anyVariantHasFlavors): ?>
                <script>
                const CC_VARIANTS = <?= json_encode(array_values($product['variants'])) ?>;
                const CC_FLAVORS  = <?= json_encode(array_values($flavors)) ?>;
                </script>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
