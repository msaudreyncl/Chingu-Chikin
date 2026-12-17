<?php
$pageTitle = 'Users'; $extraCss = ['public/assets/css/admin.css'];
require __DIR__ . '/../../layouts/header.php';
?>
<?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold mb-0">Users</h1>
    <a href="<?= e(base_url('admin')) ?>" class="btn btn-outline-secondary btn-sm">← Dashboard</a>
</div>
<div class="card cc-card">
    <div class="table-responsive">
        <table class="table table-cc mb-0">
            <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Joined</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($u['name']) ?></td>
                        <td class="text-muted small"><?= e($u['email']) ?></td>
                        <td>
                            <form method="POST" action="<?= e(base_url('admin/update-user-role')) ?>" class="d-flex gap-1">
                                <?= csrf_field() ?>
                                <input type="hidden" name="user_id" value="<?= (int) $u['user_id'] ?>">
                                <select name="role" class="form-select form-select-sm" style="width:110px;">
                                    <?php foreach (['customer','staff','admin'] as $r): ?>
                                        <option value="<?= $r ?>" <?= $u['role'] === $r ? 'selected' : '' ?>><?= ucfirst($r) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn btn-sm btn-outline-primary">Save</button>
                            </form>
                        </td>
                        <td><?= $u['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>' ?></td>
                        <td class="text-muted small"><?= e(format_date($u['created_at'])) ?></td>
                        <td class="text-end">
                            <form method="POST" action="<?= e(base_url('admin/toggle-user-active')) ?>" class="d-inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="user_id" value="<?= (int) $u['user_id'] ?>">
                                <button type="submit" class="btn btn-sm <?= $u['is_active'] ? 'btn-outline-warning' : 'btn-outline-success' ?>">
                                    <?= $u['is_active'] ? 'Disable' : 'Enable' ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>
