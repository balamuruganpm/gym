<?php
$brandName = (string) company_info('brand_name', 'G7 Gym OS');
$brandShort = (string) company_info('brand_short', 'G7');
$logoPath = (string) company_info('logo_path', '');
$gymName = (string) company_info('gym_name', 'Gym Management');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? ($brandName . ' — Sign In')) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <?php $cssVer = @filemtime(dirname(__DIR__, 2) . '/public/assets/css/app.css') ?: time(); ?>
    <link href="<?= asset('css/app.css') ?>?v=<?= $cssVer ?>" rel="stylesheet">
</head>
<body class="gf-auth-body">
    <div class="gf-auth-wrapper">
        <!-- Left Dark Visual Panel (Payoneer-inspired minimalist hero) -->
        <div class="gf-auth-banner">
            <div class="text-center position-relative" style="z-index: 1;">
                <span class="text-uppercase fw-semibold" style="font-size: 11px; letter-spacing: 0.16em; color: rgba(255,255,255,0.5);">
                    <?= e($brandName) ?> &bull; <?= e($gymName) ?>
                </span>
            </div>

            <div class="text-center my-auto py-4 position-relative" style="z-index: 1;">
                <h1 class="fw-bold text-white mx-auto mb-4" style="font-size: clamp(2.2rem, 3.6vw, 3.35rem); line-height: 1.08; letter-spacing: -0.035em; max-width: 440px;">
                    Manage<br>your gym
                </h1>

                <!-- Sleek Mini App Preview Card -->
                <div class="gf-auth-phone-preview mx-auto">
                    <div class="gf-auth-phone-notch"></div>
                    <div class="p-3 text-start">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div>
                                <div style="font-size: 10px; color: #94a3b8; font-weight: 600;">THIS MONTH</div>
                                <div style="font-size: 20px; font-weight: 800; color: #0f172a; letter-spacing: -0.02em;">₹1,42,500</div>
                            </div>
                            <span class="badge rounded-pill" style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; font-size: 10px;">+15%</span>
                        </div>

                        <!-- Mini Bar Chart -->
                        <div class="d-flex align-items-end justify-content-between gap-2 mb-3 px-1" style="height: 56px;">
                            <div style="width: 12%; height: 42%; background: #fecaca; border-radius: 6px;"></div>
                            <div style="width: 12%; height: 65%; background: #fca5a5; border-radius: 6px;"></div>
                            <div style="width: 12%; height: 50%; background: #fecaca; border-radius: 6px;"></div>
                            <div style="width: 12%; height: 88%; background: linear-gradient(180deg, #ef4444, #f97316); border-radius: 6px;"></div>
                            <div style="width: 12%; height: 72%; background: #f87171; border-radius: 6px;"></div>
                            <div style="width: 12%; height: 100%; background: linear-gradient(180deg, #dc2626, #ec4899); border-radius: 6px;"></div>
                        </div>

                        <!-- Mini Feature Pills -->
                        <div class="d-flex flex-column gap-2">
                            <div class="d-flex align-items-center justify-content-between p-2 rounded-3" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                                <span class="small fw-semibold text-dark" style="font-size: 11px;"><i class="bi bi-qr-code-scan text-danger me-1"></i> QR &amp; Manual Check-In</span>
                                <span class="badge bg-success-subtle text-success" style="font-size: 10px;">Live</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between p-2 rounded-3" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                                <span class="small fw-semibold text-dark" style="font-size: 11px;"><i class="bi bi-buildings text-primary me-1"></i> Basic &amp; Advance Plans</span>
                                <span class="badge bg-primary-subtle text-primary" style="font-size: 10px;">Ready</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center position-relative" style="z-index: 1; color: rgba(255,255,255,0.42); font-size: 12px;">
                Single-Gym White-Label Platform
            </div>
        </div>

        <!-- Right Pure White Overlapping Panel -->
        <div class="gf-auth-form-side">
            <!-- Top Bar inside Right Panel -->
            <div class="gf-auth-top-bar">
                <div class="d-flex align-items-center gap-2">
                    <div class="gf-brand-icon fw-bold" style="width: 34px; height: 34px; border-radius: 10px; font-size: 13px; background: linear-gradient(135deg, #f97316, #dc2626, #ec4899); color: #fff;">
                        <?php if ($logoPath !== ''): ?>
                            <img src="<?= asset($logoPath) ?>" alt="<?= e($brandShort) ?>" style="width: 20px; height: 20px; object-fit: contain;">
                        <?php else: ?>
                            <?= e($brandShort) ?>
                        <?php endif; ?>
                    </div>
                    <span class="fw-bold text-dark" style="font-size: 17px; letter-spacing: -0.02em;"><?= e($brandName) ?></span>
                </div>

                <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background: #f8fafc; color: #475569; border: 1px solid #e2e8f0; font-size: 11.5px;">
                    <i class="bi bi-shield-check text-success me-1"></i> Secure Access
                </span>
            </div>

            <!-- Centered Minimal Sign-In Card -->
            <div class="gf-auth-card">
                <?= $content ?? '' ?>
            </div>

            <!-- Minimal Footer -->
            <div class="gf-auth-bottom-bar">
                <span>&copy; <?= date('Y') ?> <?= e($brandName) ?></span>
                <span>Owner &bull; Staff &bull; Trainer &bull; Member</span>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
