<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1">Branches</h2>
        <p class="text-muted small mb-0">
            Manage gym locations, capacity, and status (<?= count($branches) ?> / <?= (int) ($entitlements['max_branches'] ?? 2) ?> used).
        </p>
    </div>
    <?php if (is_owner() || is_supreme_leader()): ?>
        <button type="button" class="btn gf-btn-primary" data-bs-toggle="modal" data-bs-target="#addBranchModal">
            <i class="bi bi-building-add me-1"></i> Add Branch
        </button>
    <?php endif; ?>
</div>

<div class="row g-3 mb-4">
    <?php foreach ($branches as $b): ?>
        <div class="col-md-6 col-xl-4">
            <div class="gf-card p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <div class="gf-metric-icon blue" style="width: 40px; height: 40px; font-size: 18px;">
                                <i class="bi bi-building"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0"><?= e($b['name']) ?></h5>
                                <span class="badge bg-light text-dark border font-monospace" style="font-size: 11px;"><?= e($b['code']) ?></span>
                            </div>
                        </div>
                        <?php if ($b['status'] === 'active'): ?>
                            <span class="gf-badge active">Active</span>
                        <?php else: ?>
                            <span class="gf-badge expired">Inactive</span>
                        <?php endif; ?>
                    </div>

                    <div class="small text-muted mb-3">
                        <div class="mb-1"><i class="bi bi-geo-alt me-1"></i> <?= e($b['address'] ?: 'No address added') ?></div>
                        <div class="mb-1"><i class="bi bi-telephone me-1"></i> <?= e($b['phone'] ?: 'No phone') ?></div>
                        <div><i class="bi bi-envelope me-1"></i> <?= e($b['email'] ?: 'No email') ?></div>
                    </div>
                </div>

                <div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <div class="p-2 rounded-3 text-center" style="background: #f8fafc; border: var(--gf-border);">
                                <div class="fw-bold text-dark fs-5 tabular-nums"><?= (int) $b['member_count'] ?></div>
                                <div class="text-muted" style="font-size: 11px;">Members</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 rounded-3 text-center" style="background: #f8fafc; border: var(--gf-border);">
                                <div class="fw-bold text-dark fs-5 tabular-nums"><?= (int) $b['trainer_count'] ?></div>
                                <div class="text-muted" style="font-size: 11px;">Trainers</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="<?= url('dashboard?branch_id=' . (int) $b['id']) ?>" class="btn gf-btn-outline btn-sm flex-grow-1">
                            <i class="bi bi-speedometer2 me-1"></i> View Dashboard
                        </a>
                        <?php if (is_owner() || is_supreme_leader()): ?>
                            <button type="button" class="btn gf-btn-outline btn-sm" data-bs-toggle="modal" data-bs-target="#editBranchModal<?= (int) $b['id'] ?>">
                                <i class="bi bi-pencil"></i>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <?php if (is_owner() || is_supreme_leader()): ?>
            <div class="modal fade" id="editBranchModal<?= (int) $b['id'] ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content" style="border: var(--gf-border); border-radius: var(--gf-radius-lg);">
                        <form method="POST" action="<?= url('branches/' . (int) $b['id'] . '/update') ?>">
                            <?= csrf_field() ?>
                            <div class="modal-header border-0 pb-0">
                                <h5 class="modal-title fw-bold">Edit Branch</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label class="form-label">Branch Name</label>
                                    <input type="text" name="name" class="form-control" value="<?= e($b['name']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Phone</label>
                                    <input type="text" name="phone" class="form-control" value="<?= e($b['phone'] ?? '') ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" value="<?= e($b['email'] ?? '') ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Address</label>
                                    <textarea name="address" class="form-control" rows="2"><?= e($b['address'] ?? '') ?></textarea>
                                </div>
                                <?php if (empty($b['is_default'])): ?>
                                    <div class="mb-0">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-select">
                                            <option value="active" <?= $b['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                                            <option value="inactive" <?= $b['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                        </select>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="modal-footer border-0 pt-0">
                                <button type="button" class="btn gf-btn-outline" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn gf-btn-primary">Save Changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>

<?php if (is_owner() || is_supreme_leader()): ?>
    <div class="modal fade" id="addBranchModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border: var(--gf-border); border-radius: var(--gf-radius-lg);">
                <form method="POST" action="<?= url('branches/store') ?>">
                    <?= csrf_field() ?>
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold"><i class="bi bi-building-add text-primary me-1"></i> Add New Branch</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-8">
                                <label class="form-label">Branch Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" placeholder="e.g. RS Puram Branch" required>
                            </div>
                            <div class="col-4">
                                <label class="form-label">Code</label>
                                <input type="text" name="code" class="form-control text-uppercase" placeholder="RSP">
                            </div>
                            <div class="col-6">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" class="form-control" placeholder="+91 ...">
                            </div>
                            <div class="col-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="branch@gym.com">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Address</label>
                                <textarea name="address" class="form-control" rows="2" placeholder="Street, area, city"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn gf-btn-outline" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn gf-btn-primary">Create Branch</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

