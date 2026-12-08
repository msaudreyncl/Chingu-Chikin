<?php
/**
 * views/checkout/index.php
 */

$pageTitle = 'Checkout';
$extraCss  = [];
$extraJs   = ['public/assets/js/pickup-time.js'];

require __DIR__ . '/../layouts/header.php';

$cart     = $_SESSION['cart'] ?? [];
$promo    = $_SESSION['promo'] ?? null;
$subtotal = 0.0;
foreach ($cart as $item) {
    $subtotal += (float) $item['line_total'];
}
$discount = 0.0;
if ($promo) {
    if ($promo['discount_type'] === 'flat') {
        $discount = min((float) $promo['discount_amount'], $subtotal);
    } else {
        $discount = round($subtotal * ((float) $promo['discount_value'] / 100), 2);
    }
}
$total = max(0.0, $subtotal - $discount);
?>

<?php if ($msg = flash('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= e($msg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<h1 class="fw-bold mb-4">Checkout</h1>

<div class="row g-4">
    <!-- Pickup details form -->
    <div class="col-lg-7">
        <div class="card cc-card">
            <div class="card-header fw-semibold">Pickup Details</div>
            <div class="card-body">
                <form method="POST" action="<?= e(base_url('orders/place-order')) ?>">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pickup Name <span class="text-danger">*</span></label>
                        <input type="text" name="pickup_name" class="form-control<?= invalid_class($formErrors, 'pickup_name') ?>"
                               value="<?= e($old['pickup_name'] ?? $user['name']) ?>" required>
                        <?= field_feedback($formErrors, 'pickup_name') ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Contact Number <span class="text-danger">*</span></label>
                        <input type="text" name="pickup_contact" class="form-control<?= invalid_class($formErrors, 'pickup_contact') ?>"
                               value="<?= e($old['pickup_contact'] ?? '') ?>" placeholder="09XXXXXXXXX" required>
                        <?= field_feedback($formErrors, 'pickup_contact') ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pickup Type</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="pickup_type"
                                       id="pickupAsap" value="asap" <?= ($old['pickup_type'] ?? 'asap') !== 'scheduled' ? 'checked' : '' ?>>
                                <label class="form-check-label" for="pickupAsap">
                                    ASAP (as soon as ready)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="pickup_type"
                                       id="pickupScheduled" value="scheduled" <?= ($old['pickup_type'] ?? '') === 'scheduled' ? 'checked' : '' ?>>
                                <label class="form-check-label" for="pickupScheduled">
                                    Schedule pickup
                                </label>
                            </div>
                        </div>
                    </div>

                    <?= field_feedback($formErrors, 'pickup_type') ?>
                    <!-- Scheduled pickup date/time (shown by JS) -->
                    <div id="scheduledPickupSection" style="display:none;" class="mb-3">
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Pickup Date</label>
                                <select name="pickup_date" id="pickupDateSelect" data-previous="<?= e($old['pickup_date'] ?? '') ?>" class="form-select<?= invalid_class($formErrors, 'pickup_date') ?>">
                                    <option value="">— Select date —</option>
                                </select>
                                <?= field_feedback($formErrors, 'pickup_date') ?>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Pickup Time</label>
                                <select name="pickup_time" id="pickupTimeSelect" data-previous="<?= e($old['pickup_time'] ?? '') ?>" class="form-select<?= invalid_class($formErrors, 'pickup_time') ?>">
                                    <option value="">— Select time —</option>
                                </select>
                                <?= field_feedback($formErrors, 'pickup_time') ?>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Order Notes (optional)</label>
                        <textarea name="notes" class="form-control<?= invalid_class($formErrors, 'notes') ?>" rows="2"
                                  placeholder="Any special instructions…"><?= e($old['notes'] ?? '') ?></textarea>
                        <?= field_feedback($formErrors, 'notes') ?>
                    </div>

                    <button type="submit" class="btn btn-cc-primary btn-lg w-100">
                        Place Order — <?= format_currency($total) ?>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Order summary -->
    <div class="col-lg-5">
        <div class="card cc-card">
            <div class="card-header fw-semibold">Order Summary</div>
            <div class="card-body">
                <?php foreach ($cart as $item): ?>
                    <div class="d-flex justify-content-between mb-2">
                        <div>
                            <div class="fw-semibold small"><?= e($item['product_name']) ?></div>
                            <div class="text-muted small"><?= e($item['variant_label']) ?> × <?= (int) $item['quantity'] ?></div>
                            <?php if (!empty($item['flavors'])): ?>
                                <div class="text-muted" style="font-size:0.75rem;">
                                    <?php foreach ($item['flavors'] as $f): ?>
                                        <?= e($f['flavor_name']) ?> (<?= (int) $f['pieces'] ?>)
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <span class="cc-price"><?= format_currency((float) $item['line_total']) ?></span>
                    </div>
                <?php endforeach; ?>
                <hr>
                <div class="d-flex justify-content-between mb-1">
                    <span>Subtotal</span>
                    <span><?= format_currency($subtotal) ?></span>
                </div>
                <?php if ($discount > 0): ?>
                    <div class="d-flex justify-content-between mb-1 text-success">
                        <span>Discount (<?= e($promo['code']) ?>)</span>
                        <span>−<?= format_currency($discount) ?></span>
                    </div>
                <?php endif; ?>
                <hr>
                <div class="d-flex justify-content-between fs-5 fw-bold">
                    <span>Total</span>
                    <span class="cc-price"><?= format_currency($total) ?></span>
                </div>
                <p class="text-muted small mt-2 mb-0">Payment: Cash on Pickup</p>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
