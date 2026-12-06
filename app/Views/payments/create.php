<div class="mb-4">
    <a href="<?= url('payments') ?>" class="text-muted small text-decoration-none">
        <i class="bi bi-arrow-left"></i> Back to Payments
    </a>
    <h2 class="fw-bold mt-2 mb-1">Record Payment</h2>
    <p class="text-muted small">Process fee collection and issue verified receipt.</p>
</div>

<!-- Flash Alerts -->
<?= render_component('alert') ?>

<div class="row">
    <div class="col-lg-8">
        <div class="gf-card p-4">
            <form action="<?= url('payments') ?>" method="POST" novalidate id="paymentForm">
                <?= csrf_field() ?>
                <input type="hidden" name="idempotency_key" value="<?= e(bin2hex(random_bytes(16))) ?>">

                <!-- Member Selection -->
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Select Member <span class="text-danger">*</span></label>
                    <select name="member_select" class="gf-form-select" id="memberSelect" required>
                        <option value="">-- Choose Member --</option>
                        <?php foreach ($members as $m): ?>
                            <?php $selected = ($preselectedMemberId && $preselectedMemberId === (int)$m['id']) ? 'selected' : ''; ?>
                            <option 
                                value="<?= $m['id'] ?>" 
                                data-membership-id="<?= $m['membership_id'] ?>"
                                data-plan="<?= e($m['plan_name_snapshot']) ?>"
                                data-agreed="<?= $m['agreed_price'] ?>"
                                data-due="<?= $m['balance_due'] ?>"
                                <?= $selected ?>
                            >
                                <?= e($m['first_name'] . ' ' . ($m['last_name'] ?? '')) ?> (<?= e($m['member_number']) ?>) - Due: <?= format_currency((float) $m['balance_due']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <input type="hidden" name="member_id" id="hiddenMemberId" value="">
                <input type="hidden" name="membership_id" id="hiddenMembershipId" value="">

                <!-- Active Plan Info Card (Dynamically Updated) -->
                <div id="planInfoCard" class="p-3 bg-light rounded border mb-4" style="display: none;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small text-uppercase fw-semibold" style="font-size: 11px;">Active Subscription</span>
                            <div class="fw-bold fs-5 text-dark" id="displayPlanName">-</div>
                        </div>
                        <div class="text-end">
                            <span class="text-muted small text-uppercase fw-semibold" style="font-size: 11px;">Pending Due</span>
                            <div class="fw-bold fs-4 text-danger" id="displayDueAmount">₹ 0.00</div>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <!-- Receipt Number -->
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Receipt Number</label>
                        <input 
                            type="text" 
                            name="receipt_number" 
                            class="gf-form-control font-monospace fw-bold" 
                            value="<?= e($receiptNumber) ?>" 
                            required
                        >
                    </div>

                    <!-- Payment Date -->
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Payment Date</label>
                        <input 
                            type="date" 
                            name="payment_date" 
                            class="gf-form-control" 
                            value="<?= date('Y-m-d') ?>" 
                            required
                        >
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <!-- Amount -->
                    <div class="col-sm-6">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label small fw-semibold mb-0">Amount (₹) <span class="text-danger">*</span></label>
                            <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none small" id="payFullBtn" style="font-size: 11px;">
                                Pay Full Due
                            </button>
                        </div>
                        <div class="position-relative">
                            <span class="position-absolute top-50 start-0 translate-middle-y ms-3 text-muted fw-bold">₹</span>
                            <input 
                                type="number" 
                                name="amount" 
                                id="amountInput"
                                step="0.01" 
                                min="1" 
                                class="gf-form-control ps-5 fw-bold fs-5 text-success" 
                                placeholder="0.00" 
                                required
                            >
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Payment Method <span class="text-danger">*</span></label>
                        <select name="payment_method" class="gf-form-select" required>
                            <option value="cash">Cash</option>
                            <option value="upi">UPI / GPay / PhonePe / Paytm</option>
                            <option value="card">Debit / Credit Card (POS)</option>
                            <option value="bank_transfer">Bank Transfer (IMPS/NEFT)</option>
                        </select>
                    </div>
                </div>

                <!-- Reference / Transaction ID -->
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Reference / UTR / Cheque # (Optional)</label>
                    <input 
                        type="text" 
                        name="reference_number" 
                        class="gf-form-control" 
                        placeholder="e.g. UPI-UTR-2938472918"
                    >
                </div>

                <!-- Notes -->
                <div class="mb-4">
                    <label class="form-label small fw-semibold">Internal Remarks (Optional)</label>
                    <textarea 
                        name="notes" 
                        class="gf-form-control" 
                        rows="2" 
                        placeholder="Additional transaction comments..."
                    ></textarea>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn gf-btn-primary fw-semibold px-4 py-2 shadow-sm">
                        <i class="bi bi-check2-circle me-1"></i> Record Offline &amp; Generate Receipt
                    </button>
                    <?php if (!empty($razorpay['enabled']) || !empty($gymUpiId)): ?>
                        <button type="button" id="rzpReceiveBtn" class="btn btn-success fw-semibold px-4 py-2 shadow-sm">
                            <i class="bi bi-qr-code-scan me-1"></i> Receive Online (QR / Razorpay)
                        </button>
                    <?php else: ?>
                        <a href="<?= url('settings') ?>" class="btn btn-outline-secondary px-3 py-2" title="Configure Razorpay or Gym UPI ID in Settings">
                            <i class="bi bi-credit-card-2-back me-1"></i> Setup Online Pay
                        </a>
                    <?php endif; ?>
                    <a href="<?= url('payments') ?>" class="btn btn-light border px-4 py-2 text-muted">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Front-Desk Online QR & Razorpay Checkout Modal -->
<div class="modal fade" id="onlineQrModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border shadow-lg">
            <div class="modal-header px-4 py-3">
                <div>
                    <h5 class="modal-title fw-bold mb-0"><i class="bi bi-qr-code-scan text-success me-2"></i>Receive Online Payment</h5>
                    <small class="text-muted" id="qrModalMemberMeta">Scan UPI QR or launch Razorpay Checkout</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="p-3 rounded-4 bg-light border mb-3">
                    <div class="text-muted small text-uppercase fw-semibold">Amount to Collect</div>
                    <div class="fw-bold fs-2 text-success" id="qrModalAmountDisplay">₹ 0.00</div>
                </div>

                <?php if (!empty($gymUpiId)): ?>
                    <div class="mb-3">
                        <div class="d-inline-block p-3 bg-white rounded-4 border shadow-sm">
                            <canvas id="deskUpiQrCanvas" width="210" height="210"></canvas>
                        </div>
                        <div class="mt-2 small text-muted">
                            UPI ID: <span class="fw-semibold text-dark font-monospace"><?= e($gymUpiId) ?></span>
                        </div>
                        <div class="small text-muted">Ask member to scan with GPay, PhonePe, Paytm, or BHIM.</div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-light border small text-start mb-3">
                        <i class="bi bi-info-circle me-1 text-primary"></i>
                        Set your <strong>Gym UPI ID</strong> in <a href="<?= url('settings') ?>">Settings</a> to display a scannable UPI QR code here.
                    </div>
                <?php endif; ?>

                <div class="d-grid gap-2">
                    <?php if (!empty($razorpay['enabled'])): ?>
                        <button type="button" id="launchRazorpayCheckoutBtn" class="btn btn-success fw-semibold py-2 rounded-3">
                            <i class="bi bi-lightning-charge-fill me-1"></i> Open Razorpay Checkout (Card / NetBanking / UPI)
                        </button>
                    <?php endif; ?>
                    <button type="button" class="btn btn-outline-secondary py-2 rounded-3" data-bs-dismiss="modal">
                        Close &amp; Record Offline UTR Instead
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const memberSelect = document.getElementById('memberSelect');
    const planInfoCard = document.getElementById('planInfoCard');
    const displayPlanName = document.getElementById('displayPlanName');
    const displayDueAmount = document.getElementById('displayDueAmount');
    const amountInput = document.getElementById('amountInput');
    const payFullBtn = document.getElementById('payFullBtn');
    const hiddenMemberId = document.getElementById('hiddenMemberId');
    const hiddenMembershipId = document.getElementById('hiddenMembershipId');

    function updateSelection() {
        const selected = memberSelect.options[memberSelect.selectedIndex];
        if (selected && selected.value) {
            hiddenMemberId.value = selected.value;
            hiddenMembershipId.value = selected.getAttribute('data-membership-id');
            displayPlanName.textContent = selected.getAttribute('data-plan');
            const due = parseFloat(selected.getAttribute('data-due') || '0');
            displayDueAmount.textContent = '₹ ' + due.toLocaleString('en-IN', {minimumFractionDigits: 2});
            planInfoCard.style.display = 'block';

            if (!amountInput.value || parseFloat(amountInput.value) === 0) {
                amountInput.value = due > 0 ? due : '';
            }
        } else {
            hiddenMemberId.value = '';
            hiddenMembershipId.value = '';
            planInfoCard.style.display = 'none';
        }
    }

    memberSelect.addEventListener('change', updateSelection);

    payFullBtn.addEventListener('click', function () {
        const selected = memberSelect.options[memberSelect.selectedIndex];
        if (selected && selected.getAttribute('data-due')) {
            amountInput.value = selected.getAttribute('data-due');
        }
    });

    if (memberSelect.value) {
        updateSelection();
    }

    const rzpBtn = document.getElementById('rzpReceiveBtn');
    const qrModalEl = document.getElementById('onlineQrModal');
    const launchRzpBtn = document.getElementById('launchRazorpayCheckoutBtn');
    const gymUpiId = <?= json_encode($gymUpiId ?? '') ?>;
    const gymName = <?= json_encode($gymName ?? 'GymFlow') ?>;

    if (rzpBtn && qrModalEl) {
        rzpBtn.addEventListener('click', function () {
            const memberId = hiddenMemberId.value;
            const membershipId = hiddenMembershipId.value;
            if (!memberId || !membershipId) {
                alert('Please select a member first.');
                return;
            }
            const selected = memberSelect.options[memberSelect.selectedIndex];
            const due = parseFloat(selected?.getAttribute('data-due') || '0');
            const amt = parseFloat(amountInput.value || '0') || due;
            if (amt <= 0) {
                alert('Please enter an amount greater than ₹0.00.');
                return;
            }

            document.getElementById('qrModalMemberMeta').textContent = (selected?.text || '').trim();
            document.getElementById('qrModalAmountDisplay').textContent = '₹ ' + amt.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

            const canvas = document.getElementById('deskUpiQrCanvas');
            if (canvas && gymUpiId && typeof QRCode !== 'undefined') {
                const upiUri = 'upi://pay?pa=' + encodeURIComponent(gymUpiId)
                    + '&pn=' + encodeURIComponent(gymName)
                    + '&am=' + amt.toFixed(2)
                    + '&cu=INR'
                    + '&tn=' + encodeURIComponent('Gym Membership Fee');
                QRCode.toCanvas(canvas, upiUri, { width: 210, margin: 1 });
            }

            const modal = bootstrap.Modal.getOrCreateInstance(qrModalEl);
            modal.show();
        });
    }

    if (launchRzpBtn) {
        launchRzpBtn.addEventListener('click', async function () {
            const memberId = hiddenMemberId.value;
            const membershipId = hiddenMembershipId.value;
            const amount = amountInput.value;
            const csrf = document.querySelector('#paymentForm input[name="csrf_token"]')?.value || '';
            if (!memberId || !membershipId) {
                alert('Please select a member first.');
                return;
            }
            launchRzpBtn.disabled = true;
            try {
                const f = new FormData();
                f.append('csrf_token', csrf);
                f.append('member_id', memberId);
                f.append('membership_id', membershipId);
                if (amount) f.append('amount', amount);

                const res = await fetch(<?= json_encode(url('payments/razorpay/create-order')) ?>, { method: 'POST', body: f });
                const data = await res.json();
                if (!res.ok || !data.order) {
                    throw new Error(data.error || 'Unable to start Razorpay checkout.');
                }
                const ord = data.order;
                const rzp = new Razorpay({
                    key: ord.key_id,
                    amount: ord.amount_paise,
                    currency: ord.currency,
                    name: ord.name,
                    description: ord.description,
                    order_id: ord.order_id,
                    prefill: ord.prefill || {},
                    theme: { color: '#dc2626' },
                    handler: async function (resp) {
                        const vf = new FormData();
                        vf.append('csrf_token', csrf);
                        vf.append('member_id', memberId);
                        vf.append('razorpay_order_id', resp.razorpay_order_id);
                        vf.append('razorpay_payment_id', resp.razorpay_payment_id);
                        vf.append('razorpay_signature', resp.razorpay_signature);
                        const vRes = await fetch(<?= json_encode(url('payments/razorpay/verify')) ?>, { method: 'POST', body: vf });
                        const vData = await vRes.json();
                        if (vRes.ok && vData.redirect) {
                            window.location.href = vData.redirect;
                        } else {
                            alert(vData.error || 'Payment verification failed.');
                            launchRzpBtn.disabled = false;
                        }
                    },
                    modal: { ondismiss: () => { launchRzpBtn.disabled = false; } }
                });
                rzp.open();
            } catch (err) {
                alert(err.message);
                launchRzpBtn.disabled = false;
            }
        });
    }
});
</script>
<?php if (!empty($razorpay['enabled'])): ?>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<?php endif; ?>
