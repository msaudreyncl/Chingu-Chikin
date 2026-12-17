<?php
$user = current_user();
$accountLabel = $user['name'] ?? 'My Account';
$cartCount = array_sum(array_column($_SESSION['cart'] ?? [], 'quantity'));
?>
<header class="site-header">
    <?php require __DIR__ . '/brand.php'; ?>
    <nav aria-label="Main navigation" class="site-links">
        <a href="<?= e($menuHref ?? '#menu') ?>" <?= empty($ordersCurrent) ? 'aria-current="page"' : '' ?>>Menu</a>
        <a href="<?= e(base_url('orders/history')) ?>" <?= !empty($ordersCurrent) ? 'aria-current="page"' : '' ?>>My Orders</a>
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
                    <?php elseif ($user['role'] === 'admin'): ?>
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
