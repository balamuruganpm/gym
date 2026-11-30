# GymFlow — Financial Invariants & Audit

> **Audited Files:** `app/Services/BillingService.php`, `app/Services/MembershipService.php`, `app/Services/PaymentRequestService.php`, `app/Controllers/PaymentController.php`, `app/Controllers/PaymentReversalController.php`, `app/Controllers/DashboardController.php`.

## 1. Core Financial Invariants

| Invariant | Target Rule | Current Status |
|---|---|---|
| **INV-01: Decimal Precision** | All monetary calculations must use `DECIMAL(12,2)` / integer paise / `bcmath`, never PHP `float`. | **Partial:** DB uses `DECIMAL(12,2)`, but `BillingService::recordPayment()` (`:24`), `MembershipService::assignPlan()` (`:27,35-37`), `PaymentRequestService::submitRequest()` (`:21`), and `PaymentController::store()` (`:132`) cast amounts to PHP `float`. |
| **INV-02: Balance Formula** | `balance = agreed_price - SUM(payments WHERE status = 'paid')` per membership. | **Verified** in `BillingService`, `PaymentRequestService`, and `MembershipService`, **but** `DashboardController.php:52-61` sums `agreed_price` and `paid_amount` across all memberships at once, allowing overpayment on one membership to mask dues on another. |
| **INV-03: Non-Destructive History** | Completed payments are never deleted; corrections use `payment_reversals` + `audit_logs`. | **Verified** (`BillingService::voidPayment()`). |
| **INV-04: Overpayment Prevention** | Direct payments should reject amounts exceeding remaining membership balance (unless explicitly allowed). | **Gap (`FIN-01`):** `PaymentRequestService` checks remaining balance (`:68`, `:180`), but `BillingService::recordPayment()` (`:22-106`) does **not** check if `amount > remaining_balance` and does **not** lock the `memberships` row (`FOR UPDATE`). |
| **INV-05: Concurrent & Duplicate Payment Safety** | Double-clicks or concurrent submissions must not create duplicate payments. | **Gap (`FIN-02`):** No idempotency key on payment forms; `BillingService::recordPayment()` does not use `FOR UPDATE` on the membership row. |
| **INV-06: Receipt Number Uniqueness** | Receipt numbers must be transaction-safe and collision-free per gym. | **Gap (`FIN-03`):** `BillingService::generateReceiptNumber()` (`:12-17`) returns `"REC-{$year}-" . rand(10000, 99999)` without checking `payments` or using a sequence, risking `uk_gym_receipt` unique constraint failures. |
| **INV-07: Atomic Offline Request Approval** | Request approval must lock request + membership rows and record payment + audit log atomically. | **Verified** in `PaymentRequestService::approveRequest()` (`:134-180` uses `FOR UPDATE` inside `Database::transaction()`). |
| **INV-08: Month-End Date Math** | Plan expiry calculation must handle month-end dates deterministically (e.g., Jan 31 + 1 month). | **Gap (`FIN-04`):** `MembershipService::calculateExpiry()` (`:15-22`) uses `strtotime("+{$durationValue} months")`, which overflows Jan 31 -> Mar 3. |
| **INV-09: Refund vs. Void Distinction** | Refunds (returning money later) and voids (correcting entry errors) should be distinct. | **Gap (`FIN-05`):** `payments.status` has `'refunded'`, but only `voidPayment()` is implemented. |
| **INV-10: Collections vs. Earned Revenue** | Dashboard should label cash received as "Collections", not "Revenue". | **Partial:** `DashboardController` uses `today_collections` / `month_collections`, while `ReportController.php:102` and `DashboardController.php:94` still refer to `total_revenue` / `Revenue Trend`. |

---

## 2. Recommended Corrections
1. Introduce a `Money` helper (integer minor units / `bcmath`) across `BillingService`, `MembershipService`, and `PaymentRequestService`.
2. Add `FOR UPDATE` locking on `memberships` + remaining-balance validation inside `BillingService::recordPayment()`.
3. Replace `rand(10000, 99999)` receipt generation with a transactional per-gym sequence or collision-checked generator.
4. Add an idempotency token to `payments/create` and `renewals` forms.
5. Fix `DashboardController::index()` (`:52-61`) to sum `GREATEST(0, agreed_price - paid)` per membership, and fix `expired_members` (`:34-37`) to only count members whose *latest* membership is expired.

