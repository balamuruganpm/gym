<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'G7DigitalXGym - Digital Gym Management') ?></title>
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- G7DigitalXGym Custom Design Tokens (cache-busted) -->
    <?php $cssVer = @filemtime(dirname(__DIR__, 2) . '/public/assets/css/app.css') ?: time(); ?>
    <link href="<?= asset('css/app.css') ?>?v=<?= $cssVer ?>" rel="stylesheet">
</head>
<body>
    <div class="gf-auth-wrapper">
        <!-- Left Hero Banner -->
        <div class="gf-auth-banner">
            <div class="position-relative" style="z-index: 1;">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="gf-brand-icon fw-bold" style="font-size: 16px; letter-spacing: -0.03em;">
                        G7
                    </div>
                    <div>
                        <h2 class="gf-brand-name text-white m-0">G7DigitalXGym</h2>
                        <span class="gf-brand-subtitle text-white-50">Digital Gym Management</span>
                    </div>
                </div>

                <div class="my-5 py-3">
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3 gf-auth-pill">
                        <span class="rounded-circle bg-success" style="width: 7px; height: 7px;"></span>
                        <span class="small fw-semibold text-white-50">Smart Operations Platform</span>
                    </div>

                    <h1 class="display-6 fw-bold text-white mb-3" style="line-height: 1.18; letter-spacing: -0.025em;">
                        Manage Your Gym<br><span style="color: #f87171;">Smarter &amp; Easier</span>
                    </h1>
                    <p class="text-white-50 fs-6 mb-4" style="max-width: 440px; line-height: 1.6;">
                        Track members, memberships, Razorpay &amp; UPI billing, automated reminders, and trainer schedules - all in one real-time workspace.
                    </p>

                    <div class="row g-3 mt-2 gf-auth-features">
                        <div class="col-sm-6">
                            <div class="gf-auth-feature-tile">
                                <i class="bi bi-lightning-charge-fill text-danger fs-5 mb-2 d-inline-block"></i>
                                <div class="text-white fw-semibold small">Minimal Workspace</div>
                                <div class="text-white-50" style="font-size: 12px;">Fast front-desk &amp; member workflows</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="gf-auth-feature-tile">
                                <i class="bi bi-qr-code-scan text-danger fs-5 mb-2 d-inline-block"></i>
                                <div class="text-white fw-semibold small">Razorpay &amp; UPI QR</div>
                                <div class="text-white-50" style="font-size: 12px;">Online checkout &amp; verified offline</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="gf-auth-feature-tile">
                                <i class="bi bi-bell-fill text-danger fs-5 mb-2 d-inline-block"></i>
                                <div class="text-white fw-semibold small">Auto Reminders</div>
                                <div class="text-white-50" style="font-size: 12px;">Email &amp; WhatsApp expiry alerts</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="gf-auth-feature-tile">
                                <i class="bi bi-shield-lock-fill text-danger fs-5 mb-2 d-inline-block"></i>
                                <div class="text-white fw-semibold small">Role-Based Security</div>
                                <div class="text-white-50" style="font-size: 12px;">Owner, Staff, Trainer &amp; Member</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-4 d-flex align-items-center justify-content-between text-white-50 fs-7 position-relative" style="z-index: 1;">
                <span>© <?= date('Y') ?> G7DigitalXGym Platform.</span>
                <span>Version 1.0</span>
            </div>
        </div>

        <!-- Right Form Container -->
        <div class="gf-auth-form-side">
            <div class="gf-auth-card">
                <?= $content ?? '' ?>
            </div>
        </div>
    </div>

    <!-- Core Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
