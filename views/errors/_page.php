<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($errorCode . ' | ' . $errorTitle) ?> | Chingu Chikin</title>
    <link rel="stylesheet" href="<?= e(base_url('public/assets/css/storefront.css')) ?>">
    <link rel="stylesheet" href="<?= e(base_url('public/assets/css/errors.css')) ?>">
</head>
<body class="er-body">
    <main class="er-card">
        <div class="er-code" role="img" aria-label="<?= e($errorCode) ?>">
            <span aria-hidden="true"><?= e($errorCode[0]) ?></span>
            <span class="er-plate" aria-hidden="true">
                <?php if ($errorCode === '500'): ?>
                    <svg class="er-flame" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3c1 3 5 5 5 10a5 5 0 0 1-10 0c0-2 1-3 2-4 0 2 1 3 2 3 0-3-1-5 1-9z"/>
                    </svg>
                <?php else: ?>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="10" cy="10" r="5.5"/><path d="m14 14 5 5"/>
                    </svg>
                <?php endif; ?>
            </span>
            <span aria-hidden="true"><?= e($errorCode[2]) ?></span>
        </div>
        <h1 class="er-title"><span><?= e($errorTitle) ?></span></h1>
        <p class="er-text"><?= e($errorMessage) ?></p>
        <div class="er-actions">
            <a href="<?= e(base_url() . '#menu') ?>" class="er-btn">&larr; Back to menu</a>
        </div>
        <div class="er-brand">
            <img src="<?= e(base_url('public/assets/images/brand-mascots.png')) ?>" alt="" width="1942" height="809">
            <img src="<?= e(base_url('public/assets/images/brand-wordmark.png')) ?>" alt="Chingu Chikin" width="2105" height="747">
        </div>
    </main>
</body>
</html>
