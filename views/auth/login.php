<?php
$pageTitle = 'Sign In';
require __DIR__ . '/_header.php';
?>
<div class="au">
    <?php require __DIR__ . '/_art.php'; ?>
    <main class="au-side">
        <div class="au-box">
            <a href="<?= e(base_url() . '#menu') ?>" class="au-back">&larr; Browse the menu</a>
            <h1 class="au-title">Welcome back,<br><span class="au-hl">Chingu.</span></h1>
            <p class="au-sub">Sign in to track your orders and check out faster.</p>
            <?php if ($error): ?>
                <div class="au-alert au-alert-error" role="alert"><?= e($error) ?></div>
            <?php endif; ?>
            <?php if ($success = flash('success')): ?>
                <div class="au-alert au-alert-success" role="status"><?= e($success) ?></div>
            <?php endif; ?>
            <form method="POST" action="<?= e(base_url('auth/login')) ?>" novalidate>
                <?= csrf_field() ?>
                <div class="au-field">
                    <label for="email" class="au-label">Email address</label>
                    <input type="email" id="email" name="email" class="form-control<?= invalid_class($formErrors, 'email') ?>"
                           value="<?= e($old['email'] ?? '') ?>" placeholder="you@example.com" required autocomplete="email">
                    <?= field_feedback($formErrors, 'email') ?>
                </div>
                <div class="au-field">
                    <label for="password" class="au-label">Password</label>
                    <div class="au-pass">
                        <input type="password" id="password" name="password" class="form-control<?= invalid_class($formErrors, 'password') ?>"
                               placeholder="Your password" required autocomplete="current-password">
                        <button type="button" class="au-toggle" data-toggle-pass="password" aria-pressed="false" aria-label="Show password" hidden>Show</button>
                    </div>
                    <p class="au-caps" data-caps-hint="password" hidden>Caps Lock is on</p>
                    <?= field_feedback($formErrors, 'password') ?>
                </div>
                <button type="submit" class="au-btn">Sign in <span aria-hidden="true">&rarr;</span></button>
            </form>
            <div class="au-or"><span>New to Chingu Chikin?</span></div>
            <a href="<?= e(base_url('auth/register')) ?>" class="au-btn-ghost">Create an account</a>
        </div>
    </main>
</div>
<?php require __DIR__ . '/_footer.php'; ?>
