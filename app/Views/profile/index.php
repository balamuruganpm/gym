<?php
$user = $user ?? [];
$role = $role ?? 'user';
$gym = current_gym();
?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1">My Profile</h2>
        <p class="text-muted small mb-0">Account details and password security for all roles.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="gf-card p-4 h-100">
            <div class="d-flex align-items-center gap-3 mb-4">
                <?= avatar_html(!empty($user['avatar_url']) ? $user['avatar_url'] : null, (string) ($user['name'] ?? 'User'), 56) ?>
                <div>
                    <h4 class="fw-bold mb-1"><?= e($user['name'] ?? 'User') ?></h4>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1">
                        <?= e(ucwords(str_replace('_', ' ', (string) $role))) ?>
                    </span>
                </div>
            </div>

            <div class="d-flex flex-column gap-3 small">
                <div class="d-flex justify-content-between p-3 rounded-3" style="background: #f8fafc; border: var(--gf-border);">
                    <span class="text-muted fw-semibold">Email</span>
                    <span class="fw-bold text-dark"><?= e($user['email'] ?? '-') ?></span>
                </div>
                <div class="d-flex justify-content-between p-3 rounded-3" style="background: #f8fafc; border: var(--gf-border);">
                    <span class="text-muted fw-semibold">Phone</span>
                    <span class="fw-bold text-dark"><?= e($user['phone'] ?? 'Not set') ?></span>
                </div>
                <?php if ($gym): ?>
                    <div class="d-flex justify-content-between p-3 rounded-3" style="background: #f8fafc; border: var(--gf-border);">
                        <span class="text-muted fw-semibold">Gym</span>
                        <span class="fw-bold text-dark"><?= e($gym['name'] ?? '-') ?></span>
                    </div>
                <?php endif; ?>
                <?php if (!empty($branchName)): ?>
                    <div class="d-flex justify-content-between p-3 rounded-3" style="background: #f8fafc; border: var(--gf-border);">
                        <span class="text-muted fw-semibold">Assigned Branch</span>
                        <span class="fw-bold text-dark"><?= e($branchName) ?></span>
                    </div>
                <?php endif; ?>
                <?php if ($role === 'trainer'): ?>
                    <div class="d-flex justify-content-between p-3 rounded-3" style="background: #f8fafc; border: var(--gf-border);">
                        <span class="text-muted fw-semibold">Member Registration Access</span>
                        <?php if (!empty($canRegisterMembers)): ?>
                            <span class="badge bg-success-subtle text-success border border-success-subtle">Enabled</span>
                        <?php else: ?>
                            <span class="badge bg-secondary-subtle text-secondary border">View Only</span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="gf-card p-4 h-100">
            <h5 class="fw-bold mb-1"><i class="bi bi-shield-lock text-primary me-1"></i> Change Password</h5>
            <p class="text-muted small mb-4">Use a strong password of at least 8 characters.</p>

            <form method="POST" action="<?= url('profile/password') ?>">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Current Password</label>
                    <input type="password" name="current_password" class="form-control" required autocomplete="current-password">
                </div>
                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" name="new_password" class="form-control" minlength="8" required autocomplete="new-password">
                </div>
                <div class="mb-4">
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" name="confirm_password" class="form-control" minlength="8" required autocomplete="new-password">
                </div>
                <button type="submit" class="btn gf-btn-primary w-100">
                    <i class="bi bi-check2-circle me-1"></i> Update Password
                </button>
            </form>
        </div>
    </div>
</div>
