<?php
$asset = static fn (string $file): string => base_url('public/assets/' . $file);
$imageDir = __DIR__ . '/../../public/assets/images/';
$isHome = $storefrontHome;
$selectedCategory = (int) ($_GET['category'] ?? 0);
$storefrontUrl = base_url($isHome ? '' : 'menu');
require __DIR__ . '/icons.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $isHome ? 'Home' : 'Menu' ?> | Chingu Chikin</title>
    <link rel="stylesheet" href="<?= e($asset('css/storefront.css')) ?>">
    <script src="<?= e($asset('js/storefront.js')) ?>" defer></script>
</head>
<body>
<?php require __DIR__ . '/navbar.php'; ?>
<main>
    <?php require __DIR__ . '/hero.php'; ?>
    <div class="store-container">
        <?php require __DIR__ . '/category-bar.php'; ?>
        <?php foreach (['success', 'error'] as $type): ?>
            <?php if ($message = flash($type)): ?>
                <p class="notice" role="status"><?= e($message) ?></p>
            <?php endif; ?>
        <?php endforeach; ?>
        <section id="menu" aria-labelledby="menu-heading">
            <h2 id="menu-heading">Our Menu</h2>
            <img class="brush" src="<?= e($asset('images/brush-stroke.png')) ?>" alt="" width="95" height="12">
            <?php require __DIR__ . '/product-grid.php'; ?>
        </section>
    </div>
</main>
<footer class="site-footer">
    <div class="store-container site-footer-inner">
        <?php require __DIR__ . '/brand.php'; ?>
        <p>Every Chikin, <strong>Better with Chingu!</strong></p>
    </div>
</footer>
</body>
</html>
