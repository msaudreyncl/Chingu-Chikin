<div class="product-grid">
    <?php foreach ($products as $product): ?>
        <?php require __DIR__ . '/product-card.php'; ?>
    <?php endforeach; ?>
</div>
<p class="empty-menu" role="status" <?= $hasVisibleProducts ? 'hidden' : '' ?>>No products available in this category right now.</p>