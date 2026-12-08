<?php
/**
 * views/errors/500.php
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 — Server Error | Chingu Chikin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= e(base_url('public/assets/css/main.css')) ?>">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 bg-light">
    <div class="text-center">
        <div class="mb-3" style="font-size: 5rem;">🔥</div>
        <h1 class="display-1 fw-bold" style="color: var(--cc-red);">500</h1>
        <h2 class="mb-3">Something Went Wrong</h2>
        <p class="text-muted mb-4">We're having trouble processing your request. Please try again later.</p>
        <a href="<?= e(base_url('menu')) ?>" class="btn btn-cc-primary">← Back to Menu</a>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
