<?php
/**
 * views/orders/track.php
 *
 * Public order tracking — no login required.
 */

$pageTitle = 'Track Your Order';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | Chingu Chikin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= e(base_url('public/assets/css/main.css')) ?>">
</head>
<body>

<nav class="navbar navbar-cc navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= e(base_url('menu')) ?>">🍗 Chingu Chikin</a>
        <a href="<?= e(base_url('menu')) ?>" class="btn btn-cc-outline btn-sm ms-auto">Menu</a>
    </div>
</nav>

<main class="py-5">
    <div class="container" style="max-width: 600px;">
        <h1 class="fw-bold mb-4 text-center">Track Your Order</h1>

        <div class="card cc-card mb-4">
            <div class="card-body">
                <form method="POST" action="<?= e(base_url('orders/track')) ?>">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Order Reference</label>
                        <input type="text" name="order_reference" class="form-control"
                               placeholder="CC-20261217-A1B2C3D4"
                               value="<?= e($_POST['order_reference'] ?? '') ?>"
                               style="text-transform:uppercase;" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pickup Name</label>
                        <input type="text" name="pickup_name" class="form-control"
                               placeholder="Name on the order"
                               value="<?= e($_POST['pickup_name'] ?? '') ?>" required>
                    </div>
                    <button type="submit" class="btn btn-cc-primary w-100">Track Order</button>
                </form>
            </div>
        </div>

        <?php if ($searched && !$order): ?>
            <div class="alert alert-warning text-center">
                No order found matching that reference and name.
            </div>
        <?php endif; ?>

        <?php if ($order): ?>
            <?php
            $statusSteps = ['pending' => 1, 'preparing' => 2, 'ready' => 3, 'completed' => 4];
            $currentStep = $statusSteps[$order['status']] ?? 0;
            $isCancelled = $order['status'] === 'cancelled';
            ?>

            <div class="card cc-card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="fw-bold mb-0"><?= e($order['order_reference']) ?></h5>
                            <p class="text-muted small mb-0"><?= e(format_datetime($order['created_at'])) ?></p>
                        </div>
                        <?= status_badge($order['status']) ?>
                    </div>

                    <?php if ($isCancelled): ?>
                        <div class="alert alert-danger">
                            <strong>Order Cancelled</strong>
                            <?php if ($order['cancellation_reason']): ?>
                                <div class="text-muted small mt-1"><?= e($order['cancellation_reason']) ?></div>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <!-- Progress tracker -->
                        <div class="cc-progress-steps d-flex justify-content-between position-relative mb-4">
                            <?php
                            $steps = [
                                ['label' => 'Pending', 'icon' => '🕐'],
                                ['label' => 'Preparing', 'icon' => '👨‍🍳'],
                                ['label' => 'Ready', 'icon' => '✅'],
                                ['label' => 'Completed', 'icon' => '🎉'],
                            ];
                            ?>
                            <div class="position-absolute top-50 start-0 end-0 translate-middle-y"
                                 style="height: 3px; background: var(--cc-border); z-index: 0;"></div>
                            <?php foreach ($steps as $i => $step): ?>
                                <?php $stepNum = $i + 1; ?>
                                <div class="text-center flex-fill position-relative" style="z-index:1;">
                                    <div class="d-flex justify-content-center mb-1">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                                             style="width:40px; height:40px; font-size:1.2rem;
                                                    background: <?= $stepNum <= $currentStep ? 'var(--cc-red)' : '#e9ecef' ?>;
                                                    color: <?= $stepNum <= $currentStep ? '#fff' : '#adb5bd' ?>;">
                                            <?= $step['icon'] ?>
                                        </div>
                                    </div>
                                    <small class="<?= $stepNum === $currentStep ? 'fw-bold' : 'text-muted' ?>">
                                        <?= $step['label'] ?>
                                    </small>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Pickup Name</span>
                        <span><?= e($order['pickup_name']) ?></span>
                    </div>
                    <?php if ($order['preferred_pickup_time']): ?>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Scheduled</span>
                            <span><?= e(format_datetime($order['preferred_pickup_time'])) ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="d-flex justify-content-between fw-bold mt-2">
                        <span>Total</span>
                        <span class="cc-price"><?= format_currency((float) $order['total_amount']) ?></span>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<footer class="py-3 border-top bg-light text-center text-muted small">
    🍗 Chingu Chikin — Korean-inspired fried chicken.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
