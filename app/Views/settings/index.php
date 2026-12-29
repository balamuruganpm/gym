<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2">
            <h2 class="fw-bold mb-0">Settings</h2>
            <span class="badge rounded-pill <?= is_advance_plan() ? 'bg-primary-subtle text-primary border border-primary-subtle' : 'bg-light text-dark border' ?>">
                <?= is_advance_plan() ? 'ADVANCED' : 'BASIC' ?>
            </span>
        </div>
        <p class="text-muted small mb-0">Configure your gym profile, plans, payments, attendance, and security.</p>
    </div>
</div>

<!-- Settings Category Quick-Jump Cards (Matches Reference Design) -->
<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <a href="<?= url('plans') ?>" class="gf-card p-3 d-flex align-items-center gap-3 text-decoration-none text-dark h-100">
            <div class="gf-metric-icon purple" style="width: 40px; height: 40px; font-size: 17px;"><i class="bi bi-layers"></i></div>
            <div><div class="fw-bold small">Membership Plans</div><div class="text-muted" style="font-size: 11px;">Create &amp; manage plans</div></div>
        </a>
    </div>
    <div class="col-md-6 col-xl-3">
        <a href="<?= url('staff') ?>" class="gf-card p-3 d-flex align-items-center gap-3 text-decoration-none text-dark h-100">
            <div class="gf-metric-icon amber" style="width: 40px; height: 40px; font-size: 17px;"><i class="bi bi-people"></i></div>
            <div><div class="fw-bold small">Staff &amp; Trainers</div><div class="text-muted" style="font-size: 11px;">Roles &amp; trainer add access</div></div>
        </a>
    </div>
    <div class="col-md-6 col-xl-3">
        <a href="<?= url('profile') ?>" class="gf-card p-3 d-flex align-items-center gap-3 text-decoration-none text-dark h-100">
            <div class="gf-metric-icon blue" style="width: 40px; height: 40px; font-size: 17px;"><i class="bi bi-shield-lock"></i></div>
            <div><div class="fw-bold small">Security &amp; Password</div><div class="text-muted" style="font-size: 11px;">Change login password</div></div>
        </a>
    </div>
    <?php if (is_advance_plan()): ?>
        <div class="col-md-6 col-xl-3">
            <a href="<?= url('branches') ?>" class="gf-card p-3 d-flex align-items-center gap-3 text-decoration-none text-dark h-100">
                <div class="gf-metric-icon green" style="width: 40px; height: 40px; font-size: 17px;"><i class="bi bi-buildings"></i></div>
                <div><div class="fw-bold small">Multi-Branch</div><div class="text-muted" style="font-size: 11px;">Manage branches &amp; managers</div></div>
            </a>
        </div>
    <?php endif; ?>
</div>

<!-- Flash Alerts -->
<?= render_component('alert') ?>

<div class="row g-4">
    <!-- Left Column: Settings Form -->
    <div class="col-lg-8">
        <div class="gf-card p-4">
            <h5 class="fw-bold mb-4 d-flex align-items-center gap-2">
                <i class="bi bi-building text-primary"></i> Gym Profile
            </h5>

            <form action="<?= url('settings') ?>" method="POST" novalidate>
                <?= csrf_field() ?>

                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Gym Name <span class="text-danger">*</span></label>
                        <input 
                            type="text" 
                            name="name" 
                            class="gf-form-control fw-bold" 
                            value="<?= e(old('name', $gym['name'])) ?>" 
                            required
                        >
                    </div>

                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Phone Number <span class="text-danger">*</span></label>
                        <input 
                            type="text" 
                            name="phone" 
                            class="gf-form-control" 
                            value="<?= e(old('phone', $gym['phone'] ?? '')) ?>" 
                            required
                        >
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Official Email</label>
                        <input 
                            type="email" 
                            name="email" 
                            class="gf-form-control" 
                            value="<?= e(old('email', $gym['email'] ?? '')) ?>"
                        >
                    </div>

                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Timezone</label>
                        <select name="timezone" class="gf-form-select">
                            <option value="Asia/Kolkata" <?= ($gym['timezone'] ?? '') === 'Asia/Kolkata' ? 'selected' : '' ?>>Asia/Kolkata (IST +5:30)</option>
                            <option value="UTC" <?= ($gym['timezone'] ?? '') === 'UTC' ? 'selected' : '' ?>>UTC</option>
                            <option value="America/New_York" <?= ($gym['timezone'] ?? '') === 'America/New_York' ? 'selected' : '' ?>>America/New_York (EST)</option>
                            <option value="Europe/London" <?= ($gym['timezone'] ?? '') === 'Europe/London' ? 'selected' : '' ?>>Europe/London (GMT)</option>
                            <option value="Asia/Dubai" <?= ($gym['timezone'] ?? '') === 'Asia/Dubai' ? 'selected' : '' ?>>Asia/Dubai (GST)</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Gym Address</label>
                    <textarea 
                        name="address" 
                        class="gf-form-control" 
                        rows="2" 
                        placeholder="Plot #, Street, City, Pincode"
                    ><?= e(old('address', $gym['address'] ?? '')) ?></textarea>
                </div>

                <hr class="my-4">

                <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                    <i class="bi bi-currency-exchange text-success"></i> Financial & Currency Configuration
                </h5>

                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Currency Symbol</label>
                        <input 
                            type="text" 
                            name="currency_symbol" 
                            class="gf-form-control font-monospace fw-bold fs-5" 
                            value="<?= e(old('currency_symbol', $gym['currency_symbol'] ?? '₹')) ?>" 
                            maxlength="10"
                        >
                        <span class="text-muted" style="font-size: 11px;">Symbol displayed across receipts and invoices (e.g. ₹, $, €).</span>
                    </div>

                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Currency ISO Code</label>
                        <input 
                            type="text" 
                            name="currency_code" 
                            class="gf-form-control font-monospace text-uppercase fw-semibold" 
                            value="<?= e(old('currency_code', $gym['currency_code'] ?? 'INR')) ?>" 
                            maxlength="10"
                        >
                        <span class="text-muted" style="font-size: 11px;">Standard 3-letter currency code (e.g. INR, USD, EUR).</span>
                    </div>
                </div>

                <div class="row g-3 mb-4 pt-3">
                    <div class="col-12">
                        <h6 class="fw-bold mb-1 d-flex align-items-center gap-2">
                            <i class="bi bi-credit-card-2-back text-primary"></i> Razorpay Online Payment Gateway (Test / Live)
                        </h6>
                        <p class="text-muted small mb-2">Enable online payments and receipts via Razorpay. Your Key Secret is stored server-side and never exposed to browsers.</p>
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="razorpay_enabled" id="rzpEnabled" value="1" <?= !empty($razorpay['enabled']) ? 'checked' : '' ?>>
                            <label class="form-check-label small fw-semibold" for="rzpEnabled">Enable Razorpay Online Pay &amp; Receive</label>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Razorpay Key ID</label>
                        <input type="text" name="razorpay_key_id" class="gf-form-control font-monospace" value="<?= e((string) ($razorpay['key_id'] ?? '')) ?>" placeholder="rzp_test_xxxxxxxxxxxxx">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Razorpay Key Secret</label>
                        <input type="password" name="razorpay_key_secret" class="gf-form-control font-monospace" value="" autocomplete="new-password" placeholder="<?= !empty($razorpay['has_secret']) ? 'Configured (enter to rotate)' : 'Enter Key Secret' ?>">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Gym UPI ID (for Front-Desk QR)</label>
                        <input type="text" name="gym_upi_id" class="gf-form-control font-monospace" value="<?= e((string) ($gymUpiId ?? '')) ?>" placeholder="e.g. a2dgym@upi">
                    </div>
                    <?php if (is_advance_plan()): ?>
                        <div class="col-sm-6 d-flex align-items-end">
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="auto_reminders_enabled" id="autoReminders" value="1" <?= !empty($autoRemindersEnabled) ? 'checked' : '' ?>>
                                <label class="form-check-label small fw-semibold" for="autoReminders">
                                    Auto Reminders (Email &amp; WhatsApp) &bull; <a href="<?= url('automation') ?>">Configure</a>
                                </label>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <hr class="my-4">

                <!-- WhatsApp Configuration -->
                <?php $wa = $whatsappConfig ?? []; ?>
                <div class="row g-3 mb-4">
                    <div class="col-12">
                        <h6 class="fw-bold mb-1 d-flex align-items-center gap-2">
                            <i class="bi bi-whatsapp text-success"></i> WhatsApp Configuration
                        </h6>
                        <p class="text-muted small mb-2">Configure Click-to-Chat (<code>wa.me</code>) or Meta WhatsApp Cloud API credentials.</p>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">WhatsApp Mode</label>
                        <select name="whatsapp_mode" class="gf-form-select">
                            <option value="click_to_chat" <?= ($wa['mode'] ?? 'click_to_chat') === 'click_to_chat' ? 'selected' : '' ?>>Click-to-Chat (wa.me — Zero API Cost)</option>
                            <option value="cloud_api" <?= ($wa['mode'] ?? '') === 'cloud_api' ? 'selected' : '' ?>>WhatsApp Business Cloud API (Meta)</option>
                        </select>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Business WhatsApp Number</label>
                        <input type="text" name="whatsapp_business_phone" class="gf-form-control" value="<?= e((string) ($wa['business_phone'] ?? '')) ?>" placeholder="+91 98400 12345">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Cloud API Phone Number ID</label>
                        <input type="text" name="whatsapp_phone_number_id" class="gf-form-control font-monospace" value="<?= e((string) ($wa['phone_number_id'] ?? '')) ?>" placeholder="Optional (for Cloud API)">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Cloud API Access Token</label>
                        <input type="password" name="whatsapp_api_token" class="gf-form-control font-monospace" value="" autocomplete="new-password" placeholder="<?= !empty($wa['has_token']) ? 'Configured (enter to rotate)' : 'Optional (Bearer token)' ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Default WhatsApp Reminder Template</label>
                        <textarea name="whatsapp_reminder_template" class="gf-form-control" rows="2"><?= e((string) ($wa['template'] ?? '')) ?></textarea>
                        <span class="text-muted" style="font-size: 11px;">Placeholders: <code>{name}</code>, <code>{gym_name}</code>, <code>{expiry_date}</code></span>
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn gf-btn-primary fw-semibold px-4 py-2 shadow-sm">
                        <i class="bi bi-check2-circle me-1"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Right Column: System Meta -->
    <div class="col-lg-4">
        <div class="gf-card p-4 mb-4">
            <h6 class="fw-bold mb-3 text-muted text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">
                Tenant Identification
            </h6>

            <div class="d-flex justify-content-between py-2 border-bottom">
                <span class="text-muted small">Gym Tenant ID</span>
                <span class="font-monospace fw-bold small">#<?= e($gym['id']) ?></span>
            </div>
            <div class="d-flex justify-content-between py-2 border-bottom">
                <span class="text-muted small">Unique Slug</span>
                <span class="font-monospace small"><?= e($gym['slug']) ?></span>
            </div>
            <div class="d-flex justify-content-between py-2 border-bottom">
                <span class="text-muted small">Account Status</span>
                <span class="badge bg-success-subtle text-success border border-success-subtle text-capitalize">
                    <?= e($gym['status']) ?>
                </span>
            </div>
            <div class="d-flex justify-content-between py-2">
                <span class="text-muted small">Registered Since</span>
                <span class="small"><?= date('d M Y', strtotime($gym['created_at'])) ?></span>
            </div>
        </div>

        <div class="gf-card p-4">
            <h6 class="fw-bold mb-3 text-muted text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">
                WhatsApp Click-to-Chat
            </h6>
            <div class="small text-muted mb-2">
                GymFlow integrates with the official WhatsApp Web and Mobile Click-to-Chat protocol (wa.me) requiring zero API subscription costs.
            </div>
            <div class="badge bg-light text-success border p-2 w-100 text-start">
                <i class="bi bi-check-circle me-1"></i> Pre-configured & ready to send 1-click reminders.
            </div>
        </div>
    </div>
</div>
