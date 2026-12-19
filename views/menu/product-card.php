<?php
$productName = $product['name'];
$productUrl = base_url('menu/product') . '?id=' . (int) $product['product_id'];
$canOrder = $product['base_price'] !== null;
$imagePath = $product['image_path'] ?? '';
$imageUrl = $imagePath && $imagePath !== 'public/assets/images/placeholder.jpg' ? image_url($imagePath) : '';
$serving = $product['serving_label'] ?? '';
$serving = preg_match('/^(?:\d+\s*(?:pcs?\.?|pieces?)|for\s+\d.+)$/i', trim($serving)) ? $serving : '';
?>
<article class="product-card" data-category="<?= (int) $product['category_id'] ?>"
    <?= $selectedCategory && (int) $product['category_id'] !== $selectedCategory ? 'hidden' : '' ?>>
    <div class="product-media">
        <?php if ($imageUrl): ?>
            <img src="<?= e($imageUrl) ?>" alt="" width="640" height="360" loading="lazy">
        <?php endif; ?>
    </div>
    <div class="product-content">
        <h3 title="<?= e($productName) ?>"><?= e($productName) ?></h3>
        <p class="product-description"><?= e($product['description'] ?? '') ?></p>
        <div class="product-footer">
            <?php if ($canOrder): ?>
                <div class="product-pricing">
                    <strong><?= e(format_currency((float) $product['base_price'])) ?></strong>
                    <?php if ($serving): ?><span>(<?= e($serving) ?>)</span><?php endif; ?>
                </div>
                <a class="add-product" href="<?= e($productUrl) ?>" aria-label="<?= e('Add ' . $productName . ' to cart') ?>">
                    <?= storefront_icon('plus') ?>
                </a>
            <?php else: ?>
                <span>Unavailable</span>
                <button class="add-product" type="button" disabled aria-label="<?= e($productName . ' unavailable') ?>"><?= storefront_icon('plus') ?></button>
            <?php endif; ?>
        </div>
    </div>
</article>