<?php
/**
 * views/layouts/header.php
 *
 * Shared Bootstrap navbar header included at the top of every page.
 * Expects $pageTitle (optional) to be set in the calling view.
 */

$pageTitle  = $pageTitle ?? 'Chingu Chikin';
$user       = current_user();
$cartCount  = 0;
if ($user) {
    $cart = $_SESSION['cart'] ?? [];
    foreach ($cart as $item) {
        $cartCount += (int) $item['quantity'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | Chingu Chikin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= e(base_url('public/assets/css/main.css')) ?>">
    <?php if (!empty($extraCss)): ?>
        <?php foreach ((array) $extraCss as $css): ?>
            <link rel="stylesheet" href="<?= e(base_url($css)) ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body>

<nav class="navbar navbar-cc navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= e(base_url('menu')) ?>">
            🍗 Chingu Chikin
        </a>
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navMain"
                aria-controls="navMain" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="<?= e(base_url('menu')) ?>">Menu</a>
                </li>
                <?php if ($user): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= e(base_url('orders/history')) ?>">My Orders</a>
                    </li>
                <?php endif; ?>
            </ul>

            <ul class="navbar-nav mb-2 mb-lg-0 align-items-lg-center gap-1">
                <?php if ($user && $user['role'] === 'staff'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= e(base_url('staff')) ?>">Staff Panel</a>
                    </li>
                <?php endif; ?>
                <?php if ($user && $user['role'] === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= e(base_url('admin')) ?>">Admin Panel</a>
                    </li>
                <?php endif; ?>

                <?php if ($user): ?>
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="<?= e(base_url('cart')) ?>">
                            🛒 Cart
                            <?php if ($cartCount > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark">
                                    <?= $cartCount ?>
                                </span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button"
                           data-bs-toggle="dropdown" aria-expanded="false">
                            <?= e($user['name']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <?php if ($user['role'] === 'customer'): ?>
                                <li><a class="dropdown-item" href="<?= e(base_url('auth/profile')) ?>">Edit Profile</a></li>
                            <?php else: ?>
                                <li><a class="dropdown-item" href="<?= e(base_url('orders/history')) ?>">My Orders</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="<?= e(base_url('auth/logout')) ?>">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= e(base_url('auth/login')) ?>">Sign In</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-cc-outline btn-sm ms-1" href="<?= e(base_url('auth/register')) ?>">Register</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="py-4">
    <div class="container">
