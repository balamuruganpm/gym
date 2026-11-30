# GymFlow — Core User Workflows (Stage B)

1. **Member Onboarding & Assignment:** `Members -> New Member` -> fill profile + optional initial plan -> `MemberController@store` creates `members` (+ `memberships` if selected) -> redirect to Member 360° profile.
2. **Partial Payment, Receipt & Balance Clearance:** `Payments -> Record Payment` -> select member (auto-fills `membership_id` and remaining due) -> submit with `idempotency_key` -> `BillingService::recordPayment` (`FOR UPDATE` + overpayment guard) -> printable receipt `/payments/{id}/receipt` -> collect remaining balance in second payment.
3. **Member Check-In & Daily Closing:** `Attendance` -> select member -> `POST /attendance/check-in` (`member_attendances` unique per day) -> view Daily Collection Closing breakdown by method.
4. **Smart Renewal:** `Renewals` -> view expiring/expired members -> send WhatsApp reminder or click Renew -> `MembershipService::renewPlan` chains `expiry_date + 1 day` if still active, or `today` if expired.
5. **Offline Payment Request Lifecycle:** Member submits proof on `/portal/dashboard` (`pending`, balance unchanged) -> Owner/Staff reviews on `/payment-requests` -> `Approve` atomically locks request & membership, creates official `payments` row (`idempotency_key = 'mpr_' . $id`), updates balance; `Reject` records reason.
6. **Payment Reversal (Owner Only):** Owner voids payment on `/payments` with mandatory reason -> `BillingService::voidPayment` (`FOR UPDATE`) marks `status = 'voided'`, inserts `payment_reversals`, logs `audit_logs`, restores balance.
7. **Trainer Assignment, Scheduling & Progress:** Owner assigns trainer on `/trainers` -> Trainer sets availability on `/trainer/availability`, schedules conflict-free session on `/trainer/sessions`, records weight/body-fat/workout on `/trainer/progress` -> Member views on `/portal/dashboard`.
8. **Staff Management & Account Recovery:** Owner creates staff/trainer on `/staff`, toggles active status, or unlocks a `locked` account via `POST /staff/{id}/unlock`.

