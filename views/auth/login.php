<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — Chingu Chikin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= e(base_url('public/assets/css/main.css')) ?>">
</head>
<body class="cc-auth-bg d-flex align-items-center justify-content-center min-vh-100">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-10 col-md-7 col-lg-5">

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
                    <h2 class="card-title h4 mb-4 text-center fw-bold">Sign In</h2>

                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show py-2" role="alert">
                            <?= e($error) ?>
                            <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php $success = flash('success'); if ($success): ?>
                        <div class="alert alert-success py-2" role="alert">
                            <?= e($success) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?= e(base_url('auth/login')) ?>" novalidate>
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email Address</label>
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

                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control<?= invalid_class($formErrors, 'password') ?>"
                                placeholder="••••••••"
                                required
                                autocomplete="current-password"
                            >
                            <?= field_feedback($formErrors, 'password') ?>
                        </div>

                        <button type="submit" class="btn btn-cc-primary w-100 py-2 fw-semibold">
                            Sign In
                        </button>

                    </form>

                    <hr class="my-4">

                    <p class="text-center text-muted small mb-0">
                        Don't have an account?
                        <a href="<?= e(base_url('auth/register')) ?>" class="cc-link fw-semibold">Create one</a>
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
