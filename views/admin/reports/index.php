<?php
$pageTitle = 'Sales Reports'; $extraCss = ['public/assets/css/admin.css']; $extraJs = ['public/assets/js/admin.js'];
require __DIR__ . '/../../layouts/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold mb-0">Sales Reports</h1>
    <a href="<?= e(base_url('admin')) ?>" class="btn btn-outline-secondary btn-sm">← Dashboard</a>
</div>

<!-- Date range filter -->
<form method="GET" action="<?= e(base_url('admin/reports')) ?>" class="row g-2 mb-4 align-items-end">
    <div class="col-sm-auto"><label class="form-label fw-semibold">From</label><input type="date" name="date_from" class="form-control" value="<?= e($dateFrom) ?>"></div>
    <div class="col-sm-auto"><label class="form-label fw-semibold">To</label><input type="date" name="date_to" class="form-control" value="<?= e($dateTo) ?>"></div>
    <div class="col-sm-auto"><label class="form-label">&nbsp;</label><div><button type="submit" class="btn btn-cc-primary">Apply</button></div></div>
</form>

<!-- Summary stats -->
<div class="row g-3 mb-4">
    <?php
    $stats = [
        ['label' => 'Total Orders',    'value' => (int) ($summary['total_orders'] ?? 0),    'fmt' => false],
        ['label' => 'Completed',        'value' => (int) ($summary['completed_count'] ?? 0), 'fmt' => false],
        ['label' => 'Total Revenue',    'value' => (float) ($summary['total_revenue'] ?? 0), 'fmt' => true],
        ['label' => 'Avg Order Value',  'value' => (float) ($summary['avg_order_value'] ?? 0),'fmt' => true],
    ];
    foreach ($stats as $s):
    ?>
        <div class="col-sm-6 col-lg-3">
            <div class="card cc-card text-center p-3">
                <div class="fs-3 fw-bold cc-price"><?= $s['fmt'] ? format_currency($s['value']) : $s['value'] ?></div>
                <div class="text-muted small"><?= e($s['label']) ?></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-4 mb-4">
    <!-- Top products -->
    <div class="col-lg-6">
        <div class="card cc-card">
            <div class="card-header fw-semibold">Top Products</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead class="table-light"><tr><th>Product</th><th class="text-center">Qty Sold</th><th class="text-end">Revenue</th></tr></thead>
                    <tbody>
                        <?php foreach ($topProducts as $p): ?>
                            <tr>
                                <td><?= e($p['product_name']) ?></td>
                                <td class="text-center"><?= (int) $p['total_qty'] ?></td>
                                <td class="text-end cc-price"><?= format_currency((float) $p['total_revenue']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($topProducts)): ?><tr><td colspan="3" class="text-muted text-center py-3">No data</td></tr><?php endif; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Category revenue -->
    <div class="col-lg-6">
        <div class="card cc-card">
            <div class="card-header fw-semibold">Revenue by Category</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead class="table-light"><tr><th>Category</th><th class="text-end">Revenue</th></tr></thead>
                    <tbody>
                        <?php foreach ($categoryRevenue as $c): ?>
                            <tr><td><?= e($c['category_name']) ?></td><td class="text-end cc-price"><?= format_currency((float) $c['total_revenue']) ?></td></tr>
                        <?php endforeach; ?>
                        <?php if (empty($categoryRevenue)): ?><tr><td colspan="2" class="text-muted text-center py-3">No data</td></tr><?php endif; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card cc-card">
            <div class="card-header fw-semibold">Weekly Revenue Trend</div>
            <div class="card-body"><canvas id="weeklyTrendChart" height="200"></canvas></div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card cc-card">
            <div class="card-header fw-semibold">Top Products (Qty)</div>
            <div class="card-body"><canvas id="topProductsChart" height="200"></canvas></div>
        </div>
    </div>
</div>

<!-- Promo usage + popular flavors -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card cc-card">
            <div class="card-header fw-semibold">Promo Code Usage</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead class="table-light"><tr><th>Code</th><th>Redemptions</th><th class="text-end">Total Discount</th></tr></thead>
                    <tbody>
                        <?php foreach ($promoUsage as $pu): ?>
                            <tr><td><?= e($pu['code']) ?></td><td><?= (int) $pu['redemptions'] ?></td><td class="text-end cc-price"><?= format_currency((float) ($pu['total_discount'] ?? 0)) ?></td></tr>
                        <?php endforeach; ?>
                        <?php if (empty($promoUsage)): ?><tr><td colspan="3" class="text-muted text-center py-3">No data</td></tr><?php endif; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card cc-card">
            <div class="card-header fw-semibold">Popular Flavors</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead class="table-light"><tr><th>Flavor</th><th class="text-end">Pieces Sold</th></tr></thead>
                    <tbody>
                        <?php foreach ($popularFlavors as $fl): ?>
                            <tr><td><?= e($fl['name']) ?></td><td class="text-end"><?= (int) $fl['total_pieces'] ?></td></tr>
                        <?php endforeach; ?>
                        <?php if (empty($popularFlavors)): ?><tr><td colspan="2" class="text-muted text-center py-3">No data</td></tr><?php endif; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Inline chart data for admin.js -->
<script>
var CC_WEEKLY_TREND   = <?= json_encode(array_values($weeklyTrend), JSON_HEX_TAG | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR) ?>;
var CC_TOP_PRODUCTS   = <?= json_encode(array_values($topProducts), JSON_HEX_TAG | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR) ?>;
</script>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>
