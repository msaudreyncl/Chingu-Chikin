<?php
/**
 * views/menu/product.php
 *
 * Product detail page. Variables supplied by MenuController::product():
 *   $product  — product row + variants array
 */

$pageTitle = e($product['name']);
$extraCss  = ['public/assets/css/menu.css'];
$extraJs   = ['public/assets/js/variant-picker.js'];

require __DIR__ . '/../layouts/header.php';

$user       = current_user();
$imageSrc   = !empty($product['image_path'])
    ? base_url($product['image_path'])
    : base_url('public/assets/images/placeholder.jpg');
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

                <!-- Selected variant summary -->
                <div class="mb-3">
                    <div class="p-3 bg-light rounded">
                        <div class="d-flex justify-content-between">
                            <span>Unit price:</span>
                            <strong class="cc-price" id="displayUnitPrice">
                                <?= format_currency((float) ($product['variants'][0]['base_price'] ?? 0)) ?>
                            </strong>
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

                <?php if (($user['role'] ?? null) === 'customer'): ?>
                    <button type="submit" id="addToCartBtn" class="btn btn-cc-primary btn-lg w-100">
                        🛒 Add to Cart
                    </button>
                <?php elseif (!$user): ?>
                    <a href="<?= e(base_url('auth/login')) ?>" class="btn btn-cc-primary btn-lg w-100">
                        Sign In to Order
                    </a>
                <?php endif; ?>
            </form>

        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
