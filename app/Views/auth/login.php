<div class="text-center mb-4">
    <div class="d-inline-flex align-items-center justify-content-center mb-3 d-lg-none">
        <div class="gf-brand-icon fw-bold" style="font-size: 16px;"><?= e(company_info('brand_short', 'G7')) ?></div>
    </div>
    <div class="mb-2">
        <span class="badge rounded-pill bg-light text-dark border px-3 py-1 fw-semibold" style="font-size: 11px;">
            <i class="bi bi-shield-check text-success me-1"></i> Secure Portal Access
        </span>
    </div>
    <h2 class="fw-bold mb-1" style="letter-spacing: -0.02em;">Welcome Back</h2>
    <p class="text-muted small mb-0">Sign in to your <?= e(company_info('brand_name', 'G7 Gym OS')) ?> workspace</p>
</div>

<!-- Render Flash Alerts -->
<?= render_component('alert') ?>

<form action="<?= url('login') ?>" method="POST" id="gfLoginForm" novalidate>
    <?= csrf_field() ?>

    <div class="mb-3">
        <label for="email" class="form-label small fw-semibold text-dark">Email Address</label>
        <div class="position-relative">
            <i class="bi bi-envelope position-absolute top-50 translate-middle-y ms-3 text-muted"></i>
            <input 
                type="email" 
                name="email" 
                id="email" 
                class="gf-form-control ps-5" 
                placeholder="you@g7digitalxgym.com" 
                value="<?= e(old('email')) ?>" 
                autocomplete="email"
                required 
                autofocus
            >
        </div>
    </div>

    <div class="mb-3">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <label for="password" class="form-label small fw-semibold text-dark mb-0">Password</label>
            <button type="button" class="btn btn-link btn-sm p-0 text-primary text-decoration-none small" data-bs-toggle="collapse" data-bs-target="#forgotHelpBox" aria-expanded="false">
                Forgot password?
            </button>
        </div>
        <div class="position-relative">
            <i class="bi bi-lock position-absolute top-50 translate-middle-y ms-3 text-muted"></i>
            <input 
                type="password" 
                name="password" 
                id="password" 
                class="gf-form-control ps-5 pe-5" 
                placeholder="Enter your password" 
                autocomplete="current-password"
                required
            >
            <button 
                type="button" 
                class="btn border-0 position-absolute end-0 top-50 translate-middle-y me-2 text-muted" 
                data-toggle="password" 
                data-target="password"
                aria-label="Toggle password visibility"
            >
                <i class="bi bi-eye"></i>
            </button>
        </div>
        <div class="collapse mt-2" id="forgotHelpBox">
            <div class="p-2 px-3 rounded-3 bg-light border small text-muted">
                <i class="bi bi-info-circle text-primary me-1"></i>
                Please contact your gym owner or front-desk administrator to reset your portal password.
            </div>
        </div>
    </div>

    <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" name="remember" id="rememberMe">
        <label class="form-check-label small text-muted" for="rememberMe">
            Remember me on this browser
        </label>
    </div>

    <button type="submit" id="gfLoginSubmitBtn" class="gf-btn gf-btn-primary w-100 py-2 fs-6 mb-3 shadow-sm">
        <span>Sign In</span> <i class="bi bi-arrow-right ms-1"></i>
    </button>

    <div class="text-center mt-3 pt-1">
        <span class="small text-muted">
            <i class="bi bi-shield-lock me-1"></i> Role-Protected Access <span class="mx-1">•</span> Owner, Staff, Trainer &amp; Member
        </span>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('gfLoginForm');
    const btn = document.getElementById('gfLoginSubmitBtn');
    if (form && btn) {
        form.addEventListener('submit', function () {
            if (form.checkValidity()) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Signing in...';
            }
        });
    }
});
</script>
