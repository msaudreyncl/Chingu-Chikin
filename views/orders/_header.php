<?php
$asset = static fn (string $file): string => base_url('public/assets/' . $file);
$imageDir = __DIR__ . '/../../public/assets/images/';
$menuHref = base_url() . '#menu';
require __DIR__ . '/../menu/icons.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | Chingu Chikin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= e($asset('css/storefront.css')) ?>">
    <link rel="stylesheet" href="<?= e($asset('css/orders.css')) ?>">
    <?php if (!empty($usesCancelDialog)): ?>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <?php endif; ?>
</head>
<body class="od-page">
<?php if (!empty($publicTracking)): ?>
    <header class="od-topbar">
        <div class="wrap">
            <a class="brand" href="<?= e(base_url()) ?>">Chingu Chikin</a>
            <a class="back" href="<?= e($menuHref) ?>">Menu</a>
        </div>
    </header>
<?php else: ?>
    <?php $ordersCurrent = true; require __DIR__ . '/../menu/navbar.php'; ?>
<?php endif; ?>
<main class="od <?= !empty($publicTracking) ? 'od-track' : 'store-container' ?>">
