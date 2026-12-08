<?php
/**
 * views/menu/index.php
 */

$pageTitle = 'Menu';
$extraCss  = ['public/assets/css/menu.css'];

require __DIR__ . '/../layouts/header.php';

$activeCatId = isset($_GET['category']) ? (int) $_GET['category'] : null;
?>

<!-- Flash messages -->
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

<!-- Page heading -->
<div class="mb-4">
    <h1 class="fw-bold mb-1">Our Menu</h1>
    <p class="text-muted">Korean-inspired fried chicken — crispy, saucy, and made fresh.</p>
</div>

<!-- Category filter tabs -->
<div class="mb-4">
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= e(base_url('menu')) ?>"
           class="btn btn-sm <?= $activeCatId === null ? 'btn-cc-primary' : 'btn-outline-secondary' ?>">
            All
        </a>
        <?php foreach ($categories as $cat): ?>
            <a href="<?= e(base_url('menu')) ?>?category=<?= (int) $cat['category_id'] ?>"
               class="btn btn-sm <?= $activeCatId === (int) $cat['category_id'] ? 'btn-cc-primary' : 'btn-outline-secondary' ?>">
                <?= e($cat['name']) ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<!-- Product grid -->
<?php if (empty($products)): ?>
    <div class="text-center py-5 text-muted">
        <p class="fs-5">No products available in this category right now.</p>
        <a href="<?= e(base_url('menu')) ?>" class="cc-link">View all menu items</a>
    </div>
<?php else: ?>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-4 g-4">
        <?php foreach ($products as $product): ?>
            <?php
            $imageSrc   = !empty($product['image_path'])
                ? base_url($product['image_path'])
                : base_url('public/assets/images/placeholder.jpg');
            $basePrice  = $product['base_price'] !== null ? (float) $product['base_price'] : 0.0;
            $productUrl = base_url('menu/product') . '?id=' . (int) $product['product_id'];
            ?>
            <div class="col">
                <div class="cc-card card h-100">
                    <a href="<?= e($productUrl) ?>">
                        <img src="<?= e($imageSrc) ?>"
                             alt="<?= e($product['name']) ?>"
                             class="card-img-top menu-product-img"
                             loading="lazy"
                             onerror="this.src='<?= e(base_url('public/assets/images/placeholder.jpg')) ?>'">
                    </a>
                    <div class="card-body d-flex flex-column">
                        <p class="text-muted small mb-1"><?= e($product['category_name']) ?></p>
                        <h5 class="card-title mb-1">
                            <a href="<?= e($productUrl) ?>" class="text-decoration-none text-dark">
                                <?= e($product['name']) ?>
                            </a>
                        </h5>
                        <?php if (!empty($product['description'])): ?>
                            <p class="card-text text-muted small flex-grow-1">
                                <?= e(mb_strimwidth($product['description'], 0, 90, '…')) ?>
                            </p>
                        <?php endif; ?>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="cc-price fs-6">
                                starts at <?= format_currency($basePrice) ?>
                            </span>
                            <a href="<?= e($productUrl) ?>" class="btn btn-cc-primary btn-sm">
                                Order Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
