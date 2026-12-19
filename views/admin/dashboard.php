<?php
$pageTitle = 'Dashboard';
$extraCss  = ['public/assets/css/admin.css'];
$extraJs   = ['public/assets/js/admin.js'];

$newOrderCount = count(array_filter($queue, static fn (array $order): bool => $order['status'] === 'pending'));
$pendingCount = $newOrderCount;

$hidden = array_values(array_filter($products, fn($p) => empty($p['is_available'])));

$next = [
    'pending'   => ['preparing', 'Start preparing'],
    'preparing' => ['ready',     'Mark ready'],
];

require __DIR__ . '/../layouts/admin_header.php';
?>

<?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
<?php if ($msg = flash('error')): ?><div class="alert alert-danger"><?= e($msg) ?></div><?php endif; ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <h1 class="page-title mb-0">Dashboard</h1>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= e(base_url('admin/products/create')) ?>" class="btn btn-cc-primary btn-sm"><i class="bi bi-plus-lg"></i> Add product</a>
        <a href="<?= e(base_url('admin/categories/create')) ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-plus-lg"></i> Add category</a>
        <a href="<?= e(base_url('admin/reports')) ?>" class="btn btn-outline-secondary btn-sm">View reports</a>
    </div>
</div>

<!-- Today at a glance -->
<section class="kpi-strip mb-4" aria-label="Today at a glance">
    <div class="kpi">
        <span class="kpi-icon i-orders"><i class="bi bi-bag"></i></span>
        <div><div class="kpi-value"><?= (int) ($summary['total_orders'] ?? 0) ?></div><div class="kpi-label">Orders today</div></div>
    </div>
    <div class="kpi">
        <span class="kpi-icon i-done"><i class="bi bi-check2-circle"></i></span>
        <div><div class="kpi-value"><?= (int) ($summary['completed_count'] ?? 0) ?></div><div class="kpi-label">Completed</div></div>
    </div>
    <div class="kpi">
        <span class="kpi-icon i-revenue"><i class="bi bi-cash-coin"></i></span>
        <div><div class="kpi-value"><?= format_currency((float) ($summary['total_revenue'] ?? 0)) ?></div><div class="kpi-label">Revenue today</div></div>
    </div>
    <div class="kpi">
        <span class="kpi-icon i-queue"><i class="bi bi-hourglass-split"></i></span>
        <div><div class="kpi-value"><?= count($queue) ?></div><div class="kpi-label">In the queue</div></div>
    </div>
</section>

<div class="row g-4">
    <div class="col-xl-8">

        <!-- Order queue -->
        <section class="card cc-card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Order queue</span>
                <a href="<?= e(base_url('admin/orders')) ?>" class="small fw-semibold text-decoration-none" style="color:var(--cc-red)">All orders</a>
            </div>

            <?php if (empty($queue)): ?>
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <strong>No orders waiting</strong>

                </div>
            <?php else: ?>
                <ul class="queue">
                    <?php foreach ($queue as $o):
                        $status  = $o['status'] ?? 'pending';
                    ?>
                        <li class="queue-row is-<?= e($status) ?>">
                            <div>
                                <a class="queue-ref" href="<?= e(base_url('admin/orders/' . (int) $o['order_id'])) ?>"><?= e($o['order_reference']) ?></a>
                                <div class="queue-meta">
                                    <?= e($o['customer_name']) ?>
                                    <?php if ($o['preferred_pickup_time']): ?>
                                        ? <?= e(format_datetime($o['preferred_pickup_time'])) ?>
                                    <?php else: ?>
                                        ? ASAP pickup
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="d-flex flex-column align-items-end gap-1">
                                <span class="st st-<?= e($status) ?>"><?= e(ucfirst($status)) ?></span>
                                <span class="queue-total"><?= format_currency((float) $o['total_amount']) ?></span>
                            </div>
                            <div class="queue-act">
                                <?php if (isset($next[$status])): ?>
                                    <form method="POST" action="<?= e(base_url('admin/orders/update-status')) ?>">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="order_id" value="<?= (int) $o['order_id'] ?>">
                                        <input type="hidden" name="return_to" value="dashboard">
                                        <input type="hidden" name="status" value="<?= e($next[$status][0]) ?>">
                                        <button type="submit" class="btn-advance"><?= e($next[$status][1]) ?></button>
                                    </form>
                                <?php else: ?>
                                    <!-- Ready orders go to the detail page: that is where cash payment is confirmed. -->
                                    <a class="btn-advance is-quiet" href="<?= e(base_url('admin/orders/detail')) ?>?id=<?= (int) $o['order_id'] ?>"><?= $o['payment_status'] === 'paid' ? 'Complete pickup' : 'Collect payment' ?></a>
                                <?php endif; ?>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <!-- Sales chart -->
        <section class="card cc-card">
            <div class="card-header">Revenue, last 7 days</div>
            <div class="card-body">
                <?php if (empty($weeklyTrend)): ?>
                    <div class="empty-state py-4">
                        <i class="bi bi-graph-up"></i>
                        <strong>No sales data yet</strong>
                        Daily revenue shows up here once orders are completed.
                    </div>
                <?php else: ?>
                    <canvas id="weeklyTrendChart" height="200" aria-label="Revenue for the last 7 days" role="img"></canvas>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <div class="col-xl-4">

        <!-- Needs attention -->
        <section class="card cc-card mb-4">
            <div class="card-header">Needs attention</div>
            <?php if ($pendingCount === 0 && count($hidden) === 0): ?>
                <div class="empty-state py-4"><i class="bi bi-emoji-smile"></i><strong>All clear</strong>Nothing needs your attention.</div>
            <?php else: ?>
                <?php if ($pendingCount > 0): ?>
                    <div class="alert-item">
                        <i class="bi bi-clock-history"></i>
                        <div><?= $pendingCount ?> order<?= $pendingCount === 1 ? '' : 's' ?> waiting to be started.
                            <a href="<?= e(base_url('admin/orders?status=pending')) ?>">Open</a></div>
                    </div>
                <?php endif; ?>
                <?php if (count($hidden) > 0): ?>
                    <div class="alert-item">
                        <i class="bi bi-eye-slash"></i>
                        <div><?= count($hidden) ?> of <?= count($products) ?> products are hidden from the menu.
                            <a href="<?= e(base_url('admin/products')) ?>">Review</a></div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </section>

        <!-- Top sellers -->
        <section class="card cc-card">
            <div class="card-header">Top sellers, last 7 days</div>
            <?php if (empty($topProducts)): ?>
                <div class="empty-state py-4"><i class="bi bi-trophy"></i><strong>No sales yet</strong>Best sellers appear after the first completed orders.</div>
            <?php else: ?>
                <div class="py-2">
                    <?php foreach ($topProducts as $p): ?>
                        <div class="seller">
                            <img src="<?= e(image_url(!empty($p['image_path']) ? $p['image_path'] : 'public/assets/images/placeholder.jpg')) ?>" alt="">
                            <div>
                                <div class="name"><?= e($p['product_name']) ?></div>
                                <?php if (isset($p['total_revenue'])): ?><div class="sub"><?= format_currency((float) $p['total_revenue']) ?></div><?php endif; ?>
                            </div>
                            <div class="qty"><?= (int) $p['total_qty'] ?> sold</div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</div>

<script>
var CC_WEEKLY_TREND = <?= json_encode($weeklyTrend, JSON_HEX_TAG | JSON_THROW_ON_ERROR) ?>;
</script>
<?php require __DIR__ . '/../layouts/admin_footer.php'; ?>
