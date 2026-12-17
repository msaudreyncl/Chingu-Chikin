<?php
$steps = [
    'pending' => ['Pending', '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>', 'Your order has been received.'],
    'preparing' => ['Preparing', '<path d="M12 3c1 3 5 5 5 10a5 5 0 0 1-10 0c0-2 1-3 2-4 0 2 1 3 2 3 0-3-1-5 1-9z"/>', 'The kitchen is preparing your order.'],
    'ready' => ['Ready', '<path d="M5 8h14l-1 12H6L5 8z"/><path d="M9 8a3 3 0 0 1 6 0"/>', 'Your order is ready for pickup.'],
    'completed' => ['Completed', '<path d="M20 6 9 17l-5-5"/>', 'Your order has been picked up.'],
];
$current = array_search($progressStatus, array_keys($steps), true);
if ($current === false) {
    return;
}
?>
<div class="od-progress">
    <ol class="od-steps" aria-label="Order progress">
        <?php $index = 0; ?>
        <?php foreach ($steps as [$label, $icon]): ?>
            <?php $state = $index < $current ? 'is-done' : ($index === $current ? 'is-current' : ''); ?>
            <li class="od-step <?= $state ?>" <?= $index === $current ? 'aria-current="step"' : '' ?>>
                <span class="od-dot">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $icon ?></svg>
                </span>
                <?= e($label) ?>
            </li>
            <?php $index++; ?>
        <?php endforeach; ?>
    </ol>
    <p class="od-progress-msg"><?= e($steps[$progressStatus][2]) ?></p>
</div>
