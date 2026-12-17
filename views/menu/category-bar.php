<?php
$categoryIcons = require __DIR__ . '/../../config/storefront-categories.php';
$categoryLinks = array_merge([['category_id' => 0, 'name' => 'All']], $categories);
?>
<nav class="category-bar" aria-label="Menu categories">
    <?php foreach ($categoryLinks as $category): ?>
        <?php
        $id = (int) $category['category_id'];
        $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($category['name'])), '-');
        $filterUrl = $storefrontUrl . ($id ? '?category=' . $id : '');
        ?>
        <a class="category-link" href="<?= e($filterUrl) ?>" data-filter="<?= $id ?>" <?= $id === $selectedCategory ? 'aria-current="true"' : '' ?>>
            <?= storefront_icon($categoryIcons[$slug] ?? 'category') ?>
            <?= e($category['name']) ?>
        </a>
    <?php endforeach; ?>
</nav>