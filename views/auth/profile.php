<?php
$pageTitle = 'Edit Profile';
require __DIR__ . '/../layouts/header.php';
?>
<div class="mx-auto" style="max-width: 480px">
    <h1 class="h3 fw-bold mb-4">Edit Profile</h1>
    <form method="post" action="<?= e(base_url('auth/profile')) ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label for="profile-name" class="form-label">Full name</label>
            <input id="profile-name" name="name" type="text" autocomplete="name" required maxlength="120"
                   class="form-control<?= isset($errors['name']) ? ' is-invalid' : '' ?>"
                   value="<?= e($name) ?>" <?= isset($errors['name']) ? 'aria-describedby="profile-name-error"' : '' ?>>
            <?php if (isset($errors['name'])): ?>
                <p id="profile-name-error" class="invalid-feedback"><?= e($errors['name']) ?></p>
            <?php endif; ?>
        </div>
        <div class="mb-3">
            <label for="profile-phone" class="form-label">Phone number</label>
            <input id="profile-phone" name="phone" type="tel" autocomplete="tel" maxlength="20"
                   class="form-control<?= isset($errors['phone']) ? ' is-invalid' : '' ?>"
                   value="<?= e($phone) ?>" <?= isset($errors['phone']) ? 'aria-describedby="profile-phone-error"' : '' ?>>
            <?php if (isset($errors['phone'])): ?>
                <p id="profile-phone-error" class="invalid-feedback"><?= e($errors['phone']) ?></p>
            <?php endif; ?>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-cc-primary">Save Changes</button>
            <a href="<?= e(base_url('menu')) ?>" class="btn btn-cc-outline">Cancel</a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
