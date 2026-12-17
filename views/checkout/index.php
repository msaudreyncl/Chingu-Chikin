<?php
$asset = static fn (string $file): string => base_url('public/assets/' . $file);
$imageDir = __DIR__ . '/../../public/assets/images/';
$menuHref = base_url() . '#menu';
require __DIR__ . '/../menu/icons.php';

$cart     = $_SESSION['cart'] ?? [];
$subtotal = 0.0;
$count    = 0;
foreach ($cart as $item) {
    $subtotal += (float) $item['line_total'];
    $count    += (int) $item['quantity'];
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checkout | Chingu Chikin</title>
    <link rel="stylesheet" href="<?= e($asset('css/storefront.css')) ?>">
    <link rel="stylesheet" href="<?= e($asset('css/checkout.css')) ?>">
    <script src="<?= e($asset('js/pickup-time.js')) ?>" defer></script>
</head>
<body class="checkout-page">
<?php require __DIR__ . '/../menu/navbar.php'; ?>
<main class="co store-container">

<?php if ($msg = flash('error')): ?>
    <div class="co-flash" role="alert">
        <span><?= e($msg) ?></span>
    </div>
<?php endif; ?>

<h1 class="co-title">Checkout</h1>

<div class="co-grid">
    <!-- Pickup details -->
    <div class="co-pickup">
        <form method="POST" action="<?= e(base_url('orders/place-order')) ?>" id="checkoutForm" class="co-form">
            <?= csrf_field() ?>

            <!-- Who -->
            <section class="co-section">
                <h2 class="co-h">Who’s picking up?</h2>
                <div class="co-fields">
                    <div>
                        <label class="co-label" for="pickupName">Name <span class="co-req" aria-hidden="true">*</span></label>
                        <input type="text" id="pickupName" name="pickup_name" autocomplete="name"
                               class="form-control<?= invalid_class($formErrors, 'pickup_name') ?>"
                               value="<?= e($old['pickup_name'] ?? $user['name']) ?>" required>
                        <?= field_feedback($formErrors, 'pickup_name') ?>
                    </div>
                    <div>
                        <label class="co-label" for="pickupContact">Contact number <span class="co-req" aria-hidden="true">*</span></label>
                        <input type="tel" id="pickupContact" name="pickup_contact" autocomplete="tel" inputmode="tel"
                               class="form-control<?= invalid_class($formErrors, 'pickup_contact') ?>"
                               value="<?= e($old['pickup_contact'] ?? '') ?>" placeholder="09XXXXXXXXX" required>
                        <?= field_feedback($formErrors, 'pickup_contact') ?>
                    </div>
                </div>
            </section>

            <!-- When -->
            <section class="co-section">
                <h2 class="co-h">When do you want it?</h2>
                <div class="co-choices" role="radiogroup" aria-label="Pickup type">
                    <div class="co-choice">
                        <input class="co-choice-radio" type="radio" name="pickup_type" id="pickupAsap" value="asap"
                               <?= ($old['pickup_type'] ?? 'asap') !== 'scheduled' ? 'checked' : '' ?>>
                        <label for="pickupAsap">
                            <span class="co-choice-title">As soon as ready</span>
                            <span class="co-choice-sub">Pick up once your order is ready</span>
                        </label>
                    </div>
                    <div class="co-choice">
                        <input class="co-choice-radio" type="radio" name="pickup_type" id="pickupScheduled" value="scheduled"
                               <?= ($old['pickup_type'] ?? '') === 'scheduled' ? 'checked' : '' ?>>
                        <label for="pickupScheduled">
                            <span class="co-choice-title">Schedule pickup</span>
                            <span class="co-choice-sub">Pick a date and time</span>
                        </label>
                    </div>
                </div>
                <?= field_feedback($formErrors, 'pickup_type') ?>

                <!-- Scheduled pickup date/time (shown by pickup-time.js) -->
                <div id="scheduledPickupSection" style="display:none;" class="co-schedule">
                    <div class="co-fields">
                        <div>
                            <label class="co-label" for="pickupDateSelect">Pickup date</label>
                            <select name="pickup_date" id="pickupDateSelect" data-previous="<?= e($old['pickup_date'] ?? '') ?>"
                                    class="form-select<?= invalid_class($formErrors, 'pickup_date') ?>">
                                <option value="">Select a date</option>
                            </select>
                            <?= field_feedback($formErrors, 'pickup_date') ?>
                        </div>
                        <div>
                            <label class="co-label" for="pickupTimeSelect">Pickup time</label>
                            <select name="pickup_time" id="pickupTimeSelect" data-previous="<?= e($old['pickup_time'] ?? '') ?>"
                                    class="form-select<?= invalid_class($formErrors, 'pickup_time') ?>">
                                <option value="">Select a time</option>
                            </select>
                            <?= field_feedback($formErrors, 'pickup_time') ?>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Notes -->
            <section class="co-section">
                <h2 class="co-h">Anything we should know?</h2>
                <label class="co-label" for="orderNotes">Order notes <span class="co-opt">(optional)</span></label>
                <textarea id="orderNotes" name="notes" rows="3"
                          class="form-control<?= invalid_class($formErrors, 'notes') ?>"
                          placeholder="Extra sauce, no spice, utensils…"><?= e($old['notes'] ?? '') ?></textarea>
                <?= field_feedback($formErrors, 'notes') ?>
            </section>

            <button type="submit" class="co-btn">Place order · <?= format_currency($subtotal) ?></button>
        </form>
    </div>

    <!-- Order summary -->
    <div class="co-summary-column">
        <aside class="co-summary" aria-label="Order summary">
            <div class="co-sum-head">
                <h2 class="co-sum-title">Your order</h2>
                <a href="<?= e(base_url('cart')) ?>" class="co-edit">Edit cart</a>
            </div>

            <ul class="co-items">
                <?php foreach ($cart as $item): ?>
                    <li>
                        <span class="co-qty-badge"><?= (int) $item['quantity'] ?>×</span>
                        <div class="co-item-info">
                            <div class="co-item-name"><?= e($item['product_name']) ?></div>
                            <div class="co-item-var"><?= e($item['variant_label']) ?></div>
                        </div>
                        <span class="cc-price co-item-price"><?= format_currency((float) $item['line_total']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="co-row"><span>Subtotal (<?= $count ?> item<?= $count === 1 ? '' : 's' ?>)</span><span><?= format_currency($subtotal) ?></span></div>
            <div class="co-row co-grand"><span>Total</span><strong class="cc-price"><?= format_currency($subtotal) ?></strong></div>

            <div class="co-pay">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01M18 12h.01"/></svg>
                <span><strong>Cash on pickup.</strong> You pay when you collect your order.</span>
            </div>
        </aside>
    </div>
</div>

</main>
<?php require __DIR__ . '/../menu/footer.php'; ?>
</body>
</html>