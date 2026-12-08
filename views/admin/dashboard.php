<?php
/**
 * views/admin/dashboard.php
 */

$pageTitle = 'Admin Dashboard';
$extraCss  = ['public/assets/css/admin.css'];

require __DIR__ . '/../layouts/header.php';
?>

<h1 class="fw-bold mb-4">Admin Dashboard</h1>

<!-- Stat cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card cc-card text-center p-3">
            <div class="fs-1 mb-1">📦</div>
            <div class="fs-3 fw-bold cc-price"><?= (int) ($summary['total_orders'] ?? 0) ?></div>
            <div class="text-muted small">Orders Today</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card cc-card text-center p-3">
            <div class="fs-1 mb-1">✅</div>
            <div class="fs-3 fw-bold cc-price"><?= (int) ($summary['completed_count'] ?? 0) ?></div>
            <div class="text-muted small">Completed Today</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card cc-card text-center p-3">
            <div class="fs-1 mb-1">💰</div>
            <div class="fs-3 fw-bold cc-price"><?= format_currency((float) ($summary['total_revenue'] ?? 0)) ?></div>
            <div class="text-muted small">Revenue Today</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card cc-card text-center p-3">
            <div class="fs-1 mb-1">🍗</div>
            <div class="fs-3 fw-bold cc-price"><?= count($products) ?></div>
            <div class="text-muted small">Total Products</div>
        </div>
    </div>
</div>

<!-- Quick nav -->
<div class="row g-3 mb-4">
    <?php
    $navItems = [
        ['url' => 'admin/categories',  'icon' => '🗂️',  'label' => 'Categories'],
        ['url' => 'admin/products',    'icon' => '🍗',  'label' => 'Products'],
        ['url' => 'admin/flavors',     'icon' => '🌶️', 'label' => 'Flavors'],
        ['url' => 'admin/orders',      'icon' => '📋',  'label' => 'Orders'],
        ['url' => 'admin/users',       'icon' => '👥',  'label' => 'Users'],
        ['url' => 'admin/promos',      'icon' => '🏷️', 'label' => 'Promo Codes'],
        ['url' => 'admin/reports',     'icon' => '📊',  'label' => 'Reports'],
    ];
    foreach ($navItems as $item):
    ?>
        <div class="col-6 col-md-4 col-lg-3">
            <a href="<?= e(base_url($item['url'])) ?>" class="card cc-card p-3 text-center text-decoration-none d-block">
                <div class="fs-2 mb-1"><?= $item['icon'] ?></div>
                <div class="fw-semibold"><?= e($item['label']) ?></div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<!-- Active orders summary -->
<?php if (!empty($activeOrders) || !empty($preparingOrders)): ?>
    <h5 class="fw-semibold mb-3">Active Orders</h5>
    <div class="card cc-card mb-4">
        <div class="table-responsive">
            <table class="table table-cc mb-0">
                <thead>
                    <tr><th>Reference</th><th>Customer</th><th>Status</th><th class="text-end">Total</th><th></th></tr>
                </thead>
                <tbody>
                    <?php foreach (array_merge($activeOrders, $preparingOrders) as $order): ?>
                        <tr>
                            <td class="fw-semibold"><?= e($order['order_reference']) ?></td>
                            <td><?= e($order['customer_name']) ?></td>
                            <td><?= status_badge($order['status']) ?></td>
                            <td class="text-end cc-price"><?= format_currency((float) $order['total_amount']) ?></td>
                            <td><a href="<?= e(base_url('admin/orders/detail')) ?>?id=<?= (int) $order['order_id'] ?>" class="btn btn-sm btn-outline-secondary">View</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
