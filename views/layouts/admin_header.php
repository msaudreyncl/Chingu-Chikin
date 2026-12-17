<?php
$pageTitle = $pageTitle ?? 'Admin';
$extraCss  = $extraCss ?? [];

$adminName = current_user()['name'] ?? 'Admin';
$initial   = mb_strtoupper(mb_substr($adminName, 0, 1));


$path = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
$isActive = function (string $key) use ($path): bool {
    if ($key === '') {
        return preg_match('#(^|/)admin(?:/dashboard)?$#', $path) === 1;
    }
    return preg_match('#(^|/)admin/' . $key . '(?:/|$)#', $path) === 1;
};

$navMain = [
    ['',           'bi-speedometer2',   'Dashboard'],
    ['orders',     'bi-receipt',        'Orders'],
];
$navMenu = [
    ['products',   'bi-basket3',        'Products'],
    ['categories', 'bi-grid',           'Categories'],
];
$navBiz = [
    ['reports',    'bi-bar-chart-line', 'Reports'],
];
$renderNav = function (array $items) use ($isActive) {
    echo '<ul class="admin-nav">';
    foreach ($items as [$key, $icon, $label]) {
        $href = $key === '' ? base_url('admin') : base_url('admin/' . $key);
        $cls  = $isActive($key) ? ' class="is-active" aria-current="page"' : '';
        echo '<li><a href="' . e($href) . '"' . $cls . '><i class="bi ' . $icon . '"></i>' . e($label) . '</a></li>';
    }
    echo '</ul>';
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(html_entity_decode($pageTitle)) ?> · Chingu Chikin Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(base_url('public/assets/css/main.css')) ?>" rel="stylesheet">
    <?php foreach ($extraCss as $css): ?>
        <link href="<?= e(base_url($css)) ?>" rel="stylesheet">
    <?php endforeach; ?>
    <link href="<?= e(base_url('public/assets/css/admin-shell.css')) ?>" rel="stylesheet">
</head>
<body class="admin-body">
<div class="admin-shell d-lg-flex">

    <aside class="admin-sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="adminNav" aria-label="Admin navigation">
        <div class="offcanvas-header d-lg-none">
            <span class="fw-bold">Menu</span>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#adminNav" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <a class="admin-brand" href="<?= e(base_url('admin')) ?>">
                <span class="admin-brand-mascots">
                    <img src="<?= e(base_url('public/assets/images/brand-mascots.png')) ?>" alt="" width="1942" height="809">
                </span>
                <span class="admin-brand-wordmark">
                    <img src="<?= e(base_url('public/assets/images/brand-wordmark.png')) ?>" alt="Chingu Chikin" width="2105" height="747">
                </span>
            </a>

            <nav aria-label="Admin navigation">
                <?php $renderNav($navMain); $renderNav($navMenu); $renderNav($navBiz); ?>
            </nav>

            <div class="admin-sidebar-foot">
                <a href="<?= e(base_url('')) ?>" target="_blank" rel="noopener">
                    View storefront <i class="bi bi-box-arrow-up-right"></i>
                </a>
            </div>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <button class="icon-btn d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminNav" aria-controls="adminNav" aria-label="Open menu">
                <i class="bi bi-list fs-5"></i>
            </button>
            <div>
                <div class="greet">Chingu Chikin Admin</div>
                <div class="date"><?= e(date('l, F j')) ?></div>
            </div>
            <div class="spacer"></div>

            <a class="icon-btn" href="<?= e(base_url('admin/orders?status=pending')) ?>" aria-label="Pending orders">
                <i class="bi bi-bell"></i>
                <?php if (!empty($newOrderCount)): ?><span class="dot"><?= (int) $newOrderCount ?></span><?php endif; ?>
            </a>

            <div class="dropdown">
                <button class="account-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="avatar"><?= e($initial) ?></span><span class="d-none d-sm-inline"><?= e($adminName) ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <form method="post" action="<?= e(base_url('auth/logout')) ?>">
                            <?= csrf_field() ?>
                            <button class="dropdown-item" type="submit">Log out</button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        <main class="admin-content">
