# GymFlow — Product Scope Freeze & Screen Inventory (Stage B)

**Workspaces (4):** SupremeLeader Console · Owner & Staff Workspace · Trainer Workspace · Member Portal  
**Roles (5):** `supreme_leader`, `owner`, `staff`, `trainer`, `member`

---

## 1. Screen & Route Inventory

| # | Screen | Route(s) | Controller / View | Allowed Roles | Purpose |
| :-: | :--- | :--- | :--- | :--- | :--- |
| 1 | Login | `GET /login`, `POST /login`, `POST /logout` | `AuthController` / `auth/login.php` | Guest / All | Authenticate user with rate limiting & lockout |
| 2 | Owner Dashboard | `GET /dashboard` | `DashboardController` / `dashboard/index.php` | `owner`, `staff` | KPIs, collections chart, expiring soonest, recent payments |
| 3 | Members Directory | `GET /members` | `MemberController@index` / `members/index.php` | `owner`, `staff` | Search, filter, paginate, quick check-in/profile links |
| 4 | Member Onboarding | `GET /members/create`, `POST /members` | `MemberController@create,store` / `members/create.php` | `owner`, `staff` | Register member + optional plan assignment + photo |
| 5 | Member Profile 360° | `GET /members/{id}`, `GET/POST /members/{id}/edit`, `POST archive/restore/create-portal-account`, `GET photo` | `MemberController` / `members/show.php`, `members/edit.php` | `owner`, `staff` | Profile, membership history, payments, dues, portal provisioning |
| 6 | Membership Plans | `GET /plans`, `GET /plans/create`, `POST /plans`, `GET/POST /plans/{id}/edit`, `POST toggle` | `PlanController` / `plans/index.php`, `create.php`, `edit.php` | `owner`, `staff` (view) | Pricing, duration (days/months), active toggle |
| 7 | Payments & Receipts | `GET /payments`, `GET /payments/create`, `POST /payments`, `GET /payments/{id}/receipt`, `POST /payments/{id}/void` | `PaymentController`, `PaymentReversalController` / `payments/*` | `owner`, `staff` (void: `owner` only) | Record payments with `idempotency_key`, print receipt, void payment |
| 8 | Renewals | `GET /renewals`, `POST /renewals` | `RenewalController` / `renewals/index.php` | `owner`, `staff` | Expiring/expired memberships, WhatsApp reminders, smart renewal |
| 9 | Payment Requests | `GET /payment-requests`, `POST approve/reject` | `PaymentRequestController` / `payment_requests/index.php` | `owner`, `staff` | Review member-submitted offline payment proofs |
| 10 | Attendance & Closing | `GET /attendance`, `POST /attendance/check-in` | `AttendanceController` / `attendance/index.php` | `owner`, `staff` | Fast member check-in + daily collection closing summary |
| 11 | Trainers & Assignments | `GET /trainers`, `POST /trainers/assign`, `POST /trainers/unassign/{id}` | `TrainerAssignmentController` / `trainers/index.php` | `owner`, `staff` | Assign/unassign trainers to members |
| 12 | Reports | `GET /reports`, `GET /reports/export/collections`, `GET /reports/export/dues` | `ReportController` / `reports/index.php` | `owner`, `staff` | Date-range collections, outstanding dues, CSV exports |
| 13 | Import / Export | `GET /imports`, `GET /imports/template`, `POST /imports/preview`, `POST /imports/commit` | `ImportController` / `imports/index.php` | `owner` | Batch CSV member import |
| 14 | Staff & Permissions | `GET /staff`, `POST /staff`, `POST /staff/{id}/toggle`, `POST /staff/{id}/unlock` | `StaffController` / `staff/index.php` | `owner` | Create staff/trainers, toggle access, unlock locked accounts |
| 15 | Audit Logs | `GET /audit-logs` | `AuditLogController` / `audit_logs/index.php` | `owner` | Immutable security & financial audit trail |
| 16 | Gym Settings | `GET /settings`, `POST /settings` | `SettingsController` / `settings/index.php` | `owner` | Gym name, contact, currency, timezone |
| 17 | Trainer Workspace | `GET /trainer/dashboard`, `/trainer/members`, `/trainer/members/{id}`, `/trainer/availability`, `/trainer/sessions`, `/trainer/progress` | `TrainerController` / `trainer/*` | `trainer` | Assigned trainees, availability, conflict-free sessions, progress |
| 18 | Member Portal | `GET /portal/dashboard`, `POST /portal/payments/request`, `GET /portal/receipts/{id}`, `POST /portal/profile` | `MemberPortalController` / `portal/dashboard.php` | `member` | Plan status, dues, receipts, sessions, progress, offline requests |
| 19 | SupremeLeader Console | `GET /admin/system`, `/admin/provision-owner`, `/admin/logs`, `POST support/exit/toggle-owner` | `SupremeLeaderController` / `admin/*` | `supreme_leader` | Health diagnostics, logs, owner provisioning, read-only support mode |
| 20 | Error Screens | `404` / `403` | `errors/404.php` | All | Clean fallback & role-safe return link |

---

## 2. Scope Freeze Decisions (Duplicates & Gaps Identified)
- **No Duplicate Operational Pages:** `/portal/membership`, `/portal/payments`, `/portal/schedule`, `/portal/payment-request` redirect cleanly to anchored sections in `/portal/dashboard`.
- **No Unrelated Features Added:** Membership freeze, online payment gateway webhooks, and `.xlsx` PhpSpreadsheet (`ISS-14`) remain deferred past RC1.
- **Persistent Daily Closing:** Currently calculated on the fly from `payments`; noted in Stage A as a post-RC1 enhancement if signed end-of-day cash drawer locks are required.

