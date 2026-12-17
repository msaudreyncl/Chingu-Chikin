<?php
$user = current_user();
$accountLabel = $user['name'] ?? 'My Account';
$cartCount = array_sum(array_column($_SESSION['cart'] ?? [], 'quantity'));
?>
<header class="site-header">
    <a class="brand" href="<?= e(base_url('')) ?>">
        <?php if (is_file($imageDir . 'brand-mascots.png') && is_file($imageDir . 'brand-wordmark.png')): ?>
            <span class="brand-art brand-mascots">
                <img src="<?= e($asset('images/brand-mascots.png')) ?>" alt="" width="1942" height="809">
            </span>
            <span class="brand-art brand-wordmark">
                <img src="<?= e($asset('images/brand-wordmark.png')) ?>" alt="Chingu Chikin" width="2105" height="747">
            </span>
        <?php elseif (is_file($imageDir . 'logo.png')): ?>
            <img src="<?= e($asset('images/logo.png')) ?>" alt="Chingu Chikin">
        <?php else: ?>
            Chingu Chikin
        <?php endif; ?>
    </a>
    <nav aria-label="Main navigation" class="site-links">
        <a href="<?= e(base_url('')) ?>" <?= $isHome ? 'aria-current="page"' : '' ?>>Home</a>
        <a href="<?= e(base_url('menu')) ?>#menu" <?= !$isHome ? 'aria-current="page"' : '' ?>>Menu</a>
        <a href="<?= e(base_url('orders/history')) ?>">My Orders</a>
    </nav>
    <div class="site-tools">
        <span class="notification-icon" role="img" aria-label="Notifications"><?= storefront_icon('bell') ?></span>
        <a class="cart-link" href="<?= e(base_url('cart')) ?>" aria-label="Cart<?= $cartCount ? ', ' . $cartCount . ' items' : '' ?>">
            <?= storefront_icon('shopping-cart') ?>
            <?php if ($cartCount > 0): ?><span aria-hidden="true"><?= $cartCount ?></span><?php endif; ?>
        </a>
        <details class="account<?= $user ? ' account-signed-in' : '' ?>">
            <summary aria-label="<?= e($accountLabel) ?>"><?= storefront_icon('user-circle') ?><span><?= e($accountLabel) ?></span><?= storefront_icon('chevron-down') ?></summary>
            <div class="account-links">
                <?php if ($user): ?>
                    <?php if ($user['role'] === 'customer'): ?>
                        <a href="<?= e(base_url('auth/profile')) ?>">Edit Profile</a>
                    <?php elseif (in_array($user['role'], ['admin', 'staff'], true)): ?>
                        <a href="<?= e(base_url($user['role'])) ?>"><?= e(ucfirst($user['role'])) ?> Panel</a>
                    <?php endif; ?>
                    <form method="post" action="<?= e(base_url('auth/logout')) ?>">
                        <?= csrf_field() ?>
                        <button type="submit">Logout</button>
                    </form>
                <?php else: ?>
                    <a href="<?= e(base_url('auth/login')) ?>">Sign In</a>
                    <a href="<?= e(base_url('auth/register')) ?>">Register</a>
                <?php endif; ?>
            </div>
        </details>
    </div>
</header>
