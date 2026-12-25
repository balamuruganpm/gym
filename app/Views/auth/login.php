<div class="mb-4">
    <h2 class="fw-bold mb-1" style="font-size: 2rem; letter-spacing: -0.03em; color: #0f172a;">Sign In</h2>
    <p class="text-muted small mb-0">Enter your credentials to access <?= e(company_info('gym_name', 'your gym workspace')) ?>.</p>
</div>

<?= render_component('alert') ?>

<form action="<?= url('login') ?>" method="POST" id="gfLoginForm" novalidate>
    <?= csrf_field() ?>

    <div class="mb-3">
        <div class="position-relative">
            <input
                type="email"
                name="email"
                id="email"
                class="gf-auth-input w-100"
                placeholder="Email address"
                value="<?= e(old('email')) ?>"
                autocomplete="email"
                required
                autofocus
            >
        </div>
    </div>

    <div class="mb-2">
        <div class="position-relative">
            <input
                type="password"
                name="password"
                id="password"
                class="gf-auth-input w-100 pe-5"
                placeholder="Password"
                autocomplete="current-password"
                required
            >
            <button
                type="button"
                class="btn border-0 position-absolute end-0 top-50 translate-middle-y me-2 text-muted p-1"
                data-toggle="password"
                data-target="password"
                aria-label="Toggle password visibility"
            >
                <i class="bi bi-eye"></i>
            </button>
        </div>
        <div id="capsLockHint" class="small text-warning fw-semibold mt-1 d-none">
            <i class="bi bi-capslock-fill me-1"></i> Caps Lock is on
        </div>
    </div>

    <div class="d-flex align-items-center justify-content-between mb-4 mt-2">
        <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold" style="color: #ea580c; font-size: 13px;" data-bs-toggle="collapse" data-bs-target="#forgotHelpBox" aria-expanded="false">
            Forgot password?
        </button>
        <div class="form-check m-0">
            <input class="form-check-input" type="checkbox" name="remember" id="rememberMe">
            <label class="form-check-label small text-muted" for="rememberMe" style="font-size: 12.5px;">
                Remember me
            </label>
        </div>
    </div>

    <div class="collapse mb-3" id="forgotHelpBox">
        <div class="p-2 px-3 rounded-3 small text-muted" style="background: #f8fafc; border: 1px solid #e2e8f0;">
            <i class="bi bi-info-circle text-primary me-1"></i>
            Contact your gym owner or system administrator to reset your portal password.
        </div>
    </div>

    <button type="submit" id="gfLoginSubmitBtn" class="gf-auth-submit w-100">
        <i class="bi bi-box-arrow-in-right me-2"></i><span>Sign In</span>
    </button>
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('gfLoginForm');
    const btn = document.getElementById('gfLoginSubmitBtn');
    const pwd = document.getElementById('password');
    const caps = document.getElementById('capsLockHint');

    if (pwd && caps) {
        pwd.addEventListener('keyup', function (e) {
            if (typeof e.getModifierState === 'function') {
                caps.classList.toggle('d-none', !e.getModifierState('CapsLock'));
            }
        });
    }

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
