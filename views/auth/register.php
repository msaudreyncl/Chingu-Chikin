<?php
$pageTitle = 'Create Account';
require __DIR__ . '/_header.php';
?>
<div class="au">
    <?php require __DIR__ . '/_art.php'; ?>

    <main class="au-side">
        <div class="au-box">
            <a href="<?= e(base_url() . '#menu') ?>" class="au-back">← Browse the menu</a>

            <h1 class="au-title">Join the<br><span class="au-hl">Chingu club.</span></h1>
            <p class="au-sub">“Chingu” means friend in Korean. Make an account and order in a few taps.</p>

            <?php if ($error): ?>
                <div class="au-alert au-alert-error" role="alert">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= e(base_url('auth/register')) ?>" novalidate>
                <?= csrf_field() ?>

                <div class="au-field">
                    <label for="name" class="au-label">Full name <span class="au-req" aria-hidden="true">*</span></label>
                    <input type="text" id="name" name="name"
                           class="form-control<?= invalid_class($formErrors, 'name') ?>"
                           value="<?= e($old['name'] ?? '') ?>"
                           placeholder="Your name" required maxlength="120" autocomplete="name">
                    <?= field_feedback($formErrors, 'name') ?>
                </div>

                <div class="au-row">
                    <div class="au-field">
                        <label for="email" class="au-label">Email address <span class="au-req" aria-hidden="true">*</span></label>
                        <input type="email" id="email" name="email"
                               class="form-control<?= invalid_class($formErrors, 'email') ?>"
                               value="<?= e($old['email'] ?? '') ?>"
                               placeholder="you@example.com" required autocomplete="email">
                        <?= field_feedback($formErrors, 'email') ?>
                    </div>
                    <div class="au-field">
                        <label for="phone" class="au-label">Phone <span class="au-opt">(optional)</span></label>
                        <input type="tel" id="phone" name="phone"
                               class="form-control<?= invalid_class($formErrors, 'phone') ?>"
                               value="<?= e($old['phone'] ?? '') ?>"
                               placeholder="09xxxxxxxxx" maxlength="20" autocomplete="tel">
                        <?= field_feedback($formErrors, 'phone') ?>
                    </div>
                </div>

                <div class="au-field">
                    <label for="password" class="au-label">Password <span class="au-req" aria-hidden="true">*</span></label>
                    <div class="au-pass">
                        <input type="password" id="password" name="password"
                               class="form-control<?= invalid_class($formErrors, 'password') ?>"
                               placeholder="At least 8 characters" required minlength="8" autocomplete="new-password">
                        <button type="button" class="au-toggle" data-toggle-pass="password" aria-pressed="false" aria-label="Show password" hidden>Show</button>
                    </div>
                    <div class="au-meter" data-level="0" aria-hidden="true" hidden><i></i><i></i><i></i><i></i></div>
                    <p class="au-hint" id="pwLabel" aria-live="polite"></p>
                    <p class="au-caps" data-caps-hint="password" hidden>Caps Lock is on</p>
                    <?= field_feedback($formErrors, 'password') ?>
                </div>

                <div class="au-field">
                    <label for="password_confirm" class="au-label">Confirm password <span class="au-req" aria-hidden="true">*</span></label>
                    <div class="au-pass">
                        <input type="password" id="password_confirm" name="password_confirm"
                               class="form-control<?= invalid_class($formErrors, 'password_confirm') ?>"
                               placeholder="Repeat your password" required autocomplete="new-password">
                        <button type="button" class="au-toggle" data-toggle-pass="password_confirm" aria-pressed="false" aria-label="Show confirmation password" hidden>Show</button>
                    </div>
                    <p class="au-hint" id="pwMatch" aria-live="polite"></p>
                    <?= field_feedback($formErrors, 'password_confirm') ?>
                </div>

                <button type="submit" class="au-btn">Create account <span aria-hidden="true">→</span></button>
            </form>

            <div class="au-or"><span>Already a Chingu?</span></div>

            <a href="<?= e(base_url('auth/login')) ?>" class="au-btn-ghost">Sign in</a>
        </div>
    </main>
</div>
<?php require __DIR__ . '/_footer.php'; ?>
