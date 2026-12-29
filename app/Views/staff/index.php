<?php
$branches = $branches ?? [];
?>
<div class="mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h2 class="fw-bold mb-1">Staff &amp; Trainers</h2>
            <p class="text-muted small mb-0">Create branch-assigned trainers, toggle member registration access, and manage team accounts.</p>
        </div>
        <?php if (user_role() === 'owner'): ?>
            <button type="button" class="btn gf-btn-primary fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#addStaffModal">
                <i class="bi bi-person-plus me-1"></i> Add Trainer / Staff
            </button>
        <?php endif; ?>
    </div>
</div>

<div class="gf-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
                <tr>
                    <th class="ps-4">Team Member</th>
                    <th>Email</th>
                    <th>Branch</th>
                    <th>Role</th>
                    <th>Member Add</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($staffList as $staff): ?>
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                <?= avatar_html(!empty($staff['avatar_url']) ? $staff['avatar_url'] : null, (string) $staff['name'], 38) ?>
                                <div>
                                    <div class="fw-bold text-dark"><?= e($staff['name']) ?></div>
                                    <div class="text-muted" style="font-size: 11px;"><?= e($staff['phone'] ?? 'No phone') ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="small text-muted"><?= e($staff['email']) ?></td>
                        <td class="small"><?= e($staff['branch_name'] ?? 'Main Branch') ?></td>
                        <td>
                            <span class="badge <?= $staff['role'] === 'owner' ? 'bg-primary' : ($staff['role'] === 'trainer' ? 'bg-success' : 'bg-secondary') ?> text-capitalize px-2 py-1">
                                <?= e(str_replace('_', ' ', $staff['role'])) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($staff['role'] === 'trainer'): ?>
                                <?php if (!empty($staff['can_register_members'])): ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Enabled</span>
                                <?php else: ?>
                                    <span class="badge bg-light text-muted border">View Only</span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="text-muted small">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge <?= $staff['is_active'] ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' ?>">
                                <?= $staff['is_active'] ? 'Active' : 'Inactive' ?>
                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <?php if (user_role() === 'owner' && (int) $staff['user_id'] !== (int) $currentUserId): ?>
                                <?php if ($staff['role'] === 'trainer'): ?>
                                    <form action="<?= url("staff/{$staff['user_id']}/toggle-member-register") ?>" method="POST" class="d-inline me-1">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-primary py-1 px-2 fw-semibold">
                                            <?= !empty($staff['can_register_members']) ? 'Revoke Add' : 'Allow Add' ?>
                                        </button>
                                    </form>
                                <?php endif; ?>
                                <?php if (($staff['status'] ?? '') === 'locked'): ?>
                                    <form action="<?= url("staff/{$staff['user_id']}/unlock") ?>" method="POST" class="d-inline me-1">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-warning py-1 px-2 fw-semibold">Unlock</button>
                                    </form>
                                <?php endif; ?>
                                <form action="<?= url("staff/{$staff['user_id']}/toggle") ?>" method="POST" class="d-inline">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm <?= $staff['is_active'] ? 'btn-outline-danger' : 'btn-outline-success' ?> py-1 px-2 fw-semibold">
                                        <?= $staff['is_active'] ? 'Deactivate' : 'Activate' ?>
                                    </button>
                                </form>
                            <?php else: ?>
                                <span class="text-muted small fst-italic">Protected</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Staff / Trainer Modal -->
<div class="modal fade" id="addStaffModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content gf-modal-content border">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-person-plus text-primary me-2"></i> Add Trainer / Team Member
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= url('staff') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="gf-form-control w-100" placeholder="e.g. Coach Surya" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email Address <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="gf-form-control w-100" placeholder="trainer@yourgym.com" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Phone</label>
                            <input type="text" name="phone" class="gf-form-control w-100" placeholder="9876543210">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="gf-form-control w-100" minlength="6" required>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Role <span class="text-danger">*</span></label>
                            <select name="role" id="staffRoleSelect" class="gf-form-select w-100" required onchange="document.getElementById('trainerRegOpt').style.display = this.value === 'trainer' ? 'block' : 'none';">
                                <option value="trainer" selected>Trainer</option>
                                <option value="staff">Staff / Front Desk</option>
                                <option value="branch_manager">Branch Manager</option>
                                <option value="owner">Co-Owner</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Assigned Branch</label>
                            <select name="branch_id" class="gf-form-select w-100">
                                <?php foreach ($branches as $b): ?>
                                    <option value="<?= (int) $b['id'] ?>"><?= e($b['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div id="trainerRegOpt" class="p-3 rounded-3" style="background: #f8fafc; border: var(--gf-border);">
                        <div class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" role="switch" id="canRegSwitch" name="can_register_members" value="1">
                            <label class="form-check-label small fw-semibold" for="canRegSwitch">
                                Enable Member Registration Access
                            </label>
                        </div>
                        <div class="text-muted mt-1" style="font-size: 11.5px;">
                            If enabled, this trainer can register new members in their branch. Otherwise they have view-only trainer access.
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn gf-btn-outline" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn gf-btn-primary px-4">Create Account</button>
                </div>
            </form>
        </div>
    </div>
</div>
