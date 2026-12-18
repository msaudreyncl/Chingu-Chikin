<?php
$asset = static fn (string $file): string => base_url('public/assets/' . $file);
$imageDir = __DIR__ . '/../../public/assets/images/';
$menuHref = base_url() . '#menu';
$initial = mb_strtoupper(mb_substr(trim($name) ?: 'C', 0, 1));
require __DIR__ . '/../menu/icons.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Profile | Chingu Chikin</title>
    <link rel="stylesheet" href="<?= e($asset('css/storefront.css')) ?>">
    <link rel="stylesheet" href="<?= e($asset('css/auth.css')) ?>">
</head>
<body class="profile-page">
<?php require __DIR__ . '/../menu/navbar.php'; ?>
<main class="store-container">
    <div class="pf">
        <section class="pf-card">
            <div class="pf-top">
                <div class="pf-avatar" aria-hidden="true"><?= e($initial) ?></div>
                <div>
                    <h1 class="pf-title">Your profile</h1>
                    <p class="pf-sub">Update your name and contact number.</p>
                </div>
            </div>
            <form method="post" action="<?= e(base_url('auth/profile')) ?>">
                <?= csrf_field() ?>
                <div class="au-field">
                    <label for="profile-name" class="au-label">Full name</label>
                    <input id="profile-name" name="name" type="text" autocomplete="name" required maxlength="120"
                           class="form-control<?= isset($errors['name']) ? ' is-invalid' : '' ?>"
                           value="<?= e($name) ?>" <?= isset($errors['name']) ? 'aria-describedby="profile-name-error"' : '' ?>>
                    <?php if (isset($errors['name'])): ?>
                        <p id="profile-name-error" class="invalid-feedback"><?= e($errors['name']) ?></p>
                    <?php endif; ?>
                </div>
                <div class="au-field">
                    <label for="profile-phone" class="au-label">Phone number</label>
                    <input id="profile-phone" name="phone" type="tel" autocomplete="tel" maxlength="20"
                           class="form-control<?= isset($errors['phone']) ? ' is-invalid' : '' ?>"
                           value="<?= e($phone) ?>" <?= isset($errors['phone']) ? 'aria-describedby="profile-phone-error"' : '' ?>>
                    <?php if (isset($errors['phone'])): ?>
                        <p id="profile-phone-error" class="invalid-feedback"><?= e($errors['phone']) ?></p>
                    <?php endif; ?>
                </div>
                <div class="pf-actions">
                    <button type="submit" class="au-btn">Save changes</button>
                    <a href="<?= e($menuHref) ?>" class="au-btn-ghost">Cancel</a>
                </div>
            </form>

        </section>
    </div>
</main>
<?php require __DIR__ . '/../menu/footer.php'; ?>
</body>
</html>
