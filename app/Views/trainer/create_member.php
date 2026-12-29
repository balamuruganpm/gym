<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1">Add New Member</h2>
        <p class="text-muted small mb-0">Register a member in your assigned branch.</p>
    </div>
    <a href="<?= url('trainer/members') ?>" class="btn gf-btn-outline">
        <i class="bi bi-arrow-left me-1"></i> Back to Members
    </a>
</div>

<div class="gf-card p-4" style="max-width: 680px;">
    <form method="POST" action="<?= url('trainer/members/store') ?>">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">First Name <span class="text-danger">*</span></label>
                <input type="text" name="first_name" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Last Name</label>
                <input type="text" name="last_name" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Phone <span class="text-danger">*</span></label>
                <input type="text" name="phone" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email (optional)</label>
                <input type="email" name="email" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-select">
                    <option value="">Select</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn gf-btn-primary">
                <i class="bi bi-person-plus me-1"></i> Register Member
            </button>
            <a href="<?= url('trainer/dashboard') ?>" class="btn gf-btn-outline">Cancel</a>
        </div>
    </form>
</div>
