# GymFlow — Product & Feature Inventory

| Feature | Classification | Evidence / Notes |
|---|---|---|
| **Authentication & Role Redirects** | **Complete** | `AuthController.php`, `RoleMiddleware.php`, 4 workspaces |
| **Public Registration Disabled** | **Complete** | `AuthController::showRegister()` / `register()` block public signups |
| **SupremeLeader System Console & Logs** | **Complete** | `SupremeLeaderController::system()`, `logs()` (minor `gym_id = 1` bug in `toggleOwnerStatus`) |
| **SupremeLeader Support Mode** | **Partially implemented** | Works, but grants full write access instead of read-only by default (`RoleMiddleware.php:35`) |
| **Owner/Staff Dashboard KPIs** | **Defective (minor)** | `DashboardController.php:34-37` & `:52-61` miscount `expired_members` and aggregate `outstanding_dues` across memberships |
| **Member CRUD, Search & Archive** | **Complete** | `MemberController.php`, `Member.php` |
| **Member Photo Upload** | **Partially implemented** | Works, but stores photos in public `public/uploads/members` instead of protected storage |
| **Duplicate Member Detection** | **Missing** | No phone/name duplicate warning on member creation |
| **Membership Plans & Smart Renewals** | **Partially implemented** | Works, but `MembershipService::calculateExpiry()` uses `strtotime` month-overflow and `renewPlan()` doesn't mark prior membership `'renewed'` |
| **WhatsApp Renewal Reminders** | **Complete** | `MembershipService::generateWhatsAppReminder()` click-to-chat URLs |
| **Payments, Partial Billing & Receipts** | **Partially implemented** | Works, but lacks overpayment guard, idempotency, and collision-safe receipt numbering |
| **Audited Payment Reversals** | **Complete** | `BillingService::voidPayment()`, `payment_reversals` |
| **Offline Payment Requests (Portal + Queue)** | **Complete** | `PaymentRequestService` with `FOR UPDATE` locking |
| **Trainer Assignments, Availability & Sessions** | **Complete** | `TrainerService`, `TrainerController`, `TrainerAssignmentController` |
| **Member Portal Progress History** | **Defective** | `MemberPortalController.php:118` queries `tpr.recorded_date` instead of `tpr.record_date`, silently returning `[]` |
| **Batch CSV/XLSX Import** | **Partially implemented** | CSV works (`ImportController`); `.xlsx` / PhpSpreadsheet is missing from `composer.json` |
| **Reports & CSV Export** | **Complete** | `ReportController` (Collections, Dues, Plan Distribution) |
| **Staff Management & Granular Permissions** | **Partially implemented** | Staff CRUD exists (`StaffController`), but lacks granular permission policies and audit logging |
| **Security Audit Trail** | **Complete** | `AuditLogController`, `audit_logs` |
| **Gym Settings** | **Complete** | `SettingsController`, `gyms` table |
| **Member Check-In / Attendance** | **Missing** | No table, controller, or UI |
| **Password Reset / Account Recovery** | **Missing** | No `password_reset_tokens` table or reset flow |
| **Login Rate Limiting / Lockout** | **Missing** | `users.failed_logins` is incremented (`AuthController.php:43`) but never checked |
| **Automated Backup & Restore** | **Missing** | No backup script or UI |
| **Daily Collection Closing / Reconciliation** | **Missing** | No end-of-day cash/UPI/bank reconciliation workflow |
| **Membership Freeze** | **Missing** | Not implemented (recommended Medium priority for Phase 13+) |

