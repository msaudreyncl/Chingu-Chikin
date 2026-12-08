<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account — Chingu Chikin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= e(base_url('public/assets/css/main.css')) ?>">
</head>
<body class="cc-auth-bg d-flex align-items-center justify-content-center min-vh-100 py-5">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-10 col-md-8 col-lg-6">

            <!-- Brand -->
            <div class="text-center mb-4">
                <a href="<?= e(base_url('menu')) ?>" class="text-decoration-none">
                    <h1 class="cc-brand-logo">🍗 Chingu Chikin</h1>
                    <p class="cc-brand-tagline">Every Chikin, Better with Chingu!</p>
                </a>
            </div>

            <!-- Card -->
            <div class="card cc-auth-card shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <h2 class="card-title h4 mb-4 text-center fw-bold">Create an Account</h2>

                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show py-2" role="alert">
                            <?= e($error) ?>
                            <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?= e(base_url('auth/register')) ?>" novalidate>
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-control<?= invalid_class($formErrors, 'name') ?>"
                                value="<?= e($old['name'] ?? '') ?>"
                                placeholder="Your name"
                                required
                                maxlength="120"
                                autocomplete="name"
                            >
                            <?= field_feedback($formErrors, 'name') ?>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control<?= invalid_class($formErrors, 'email') ?>"
                                value="<?= e($old['email'] ?? '') ?>"
                                placeholder="you@example.com"
                                required
                                autocomplete="email"
                            >
                            <?= field_feedback($formErrors, 'email') ?>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label fw-semibold">Phone Number <span class="text-muted small">(optional)</span></label>
                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                class="form-control<?= invalid_class($formErrors, 'phone') ?>"
                                value="<?= e($old['phone'] ?? '') ?>"
                                placeholder="09xxxxxxxxx"
                                maxlength="20"
                                autocomplete="tel"
                            >
                            <?= field_feedback($formErrors, 'phone') ?>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control<?= invalid_class($formErrors, 'password') ?>"
                                placeholder="Min. 8 characters"
                                required
                                minlength="8"
                                autocomplete="new-password"
                            >
                            <?= field_feedback($formErrors, 'password') ?>
                            <div class="form-text">At least 8 characters.</div>
                        </div>

                        <div class="mb-4">
                            <label for="password_confirm" class="form-label fw-semibold">Confirm Password <span class="text-danger">*</span></label>
                            <input
                                type="password"
                                id="password_confirm"
                                name="password_confirm"
                                class="form-control<?= invalid_class($formErrors, 'password_confirm') ?>"
                                placeholder="Repeat your password"
                                required
                                autocomplete="new-password"
                            >
                            <?= field_feedback($formErrors, 'password_confirm') ?>
                        </div>

                        <button type="submit" class="btn btn-cc-primary w-100 py-2 fw-semibold">
                            Create Account
                        </button>

                    </form>

                    <hr class="my-4">

                    <p class="text-center text-muted small mb-0">
                        Already have an account?
                        <a href="<?= e(base_url('auth/login')) ?>" class="cc-link fw-semibold">Sign in</a>
                    </p>
                </div>
            </div>

            <p class="text-center text-muted small mt-3">
                <a href="<?= e(base_url('menu')) ?>" class="cc-link">← Browse the menu</a>
            </p>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
