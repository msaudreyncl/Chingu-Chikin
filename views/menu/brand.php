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
