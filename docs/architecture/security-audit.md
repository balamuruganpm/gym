# GymFlow — Security Audit

> **Audited Files:** `AuthController.php`, `RoleMiddleware.php`, `CsrfMiddleware.php`, `Session.php`, `TenantContext.php`, `Logger.php`, `StaffController.php`, `MemberController.php`, `SupremeLeaderController.php`, `routes/web.php`.

## 1. Verified Security Controls (Working)
- **PDO Prepared Statements:** `PDO::ATTR_EMULATE_PREPARES => false` in `config/database.php:13`; all inspected queries use bound parameters.
- **CSRF Protection:** `Router.php:53-55` automatically attaches `CsrfMiddleware` to every non-`GET` route.
- **Session Hardening:** `Session.php:21-35` enforces `session.use_strict_mode=1`, `cookie_httponly=1`, `samesite=Lax`, `secure` on HTTPS, and `session_regenerate_id(true)` on login (`AuthController.php:60,106`).
- **Password Hashing:** `password_hash($pwd, PASSWORD_DEFAULT)` and `password_verify()` used consistently.
- **Log Redaction & Traversal Defense:** `Logger.php` redacts `password`, `token`, `secret`, `card`, `authorization` and sanitizes CRLF; `Logger::readLog()` uses `basename()`.
- **Tenant Isolation:** `TenantContext::getGymId()` reads `gym_id` strictly from `Session` (never from `$_GET`/`$_POST`), and Trainer isolation checks `TrainerService::isMemberAssigned()`.

---

## 2. Security Vulnerabilities & Gaps

| ID | Severity | Location | Finding & Risk | Recommended Fix |
|---|---|---|---|---|
| **SEC-01** | **High** | `app/Middleware/RoleMiddleware.php:34-38` | SupremeLeader in Support Mode (`support_mode === true`) is authorized on all `['owner', 'staff']` routes including `POST` mutations (recording/approving payments, editing members/plans). | Restrict Support Mode to `GET` (read-only) by default; require explicit step-up or block `POST` in `RoleMiddleware`. |
| **SEC-02** | **High** | `app/Controllers/AuthController.php:36-48` | **No login rate limiting or lockout:** `failed_logins` is incremented on failed password (`:43`), but never checked to block brute-force attempts. | Lock account / throttle IP after 5 failed attempts (`status = 'locked'` or time-windowed cooldown). |
| **SEC-03** | **High** | `app/Controllers/StaffController.php:70-82` | **Cross-tenant user linking without consent:** `StaffController::store()` looks up any global `users` row by email and links it to the caller's `gym_id` in `gym_users` without verifying ownership or invitation acceptance. | Scope user creation or require an invitation/confirmation flow for existing emails. |
| **SEC-04** | **Medium** | `app/Controllers/MemberController.php:359` | **Publicly accessible member photos:** Uploaded photos are saved under `public/uploads/members/`, making member PII photos directly URL-guessable without auth. | Store uploads in `storage/uploads/members/` and serve via an authenticated, tenant-checked controller endpoint. |
| **SEC-05** | **Medium** | `app/Controllers/AuthController.php` (Missing) | **No password reset flow:** Users locked out or forgetting passwords have no self-service recovery (`password_reset_tokens` missing). | Add `password_reset_tokens` table and token-based reset flow (or admin-triggered reset). |
| **SEC-06** | **Medium** | `app/Controllers/StaffController.php:108,139` & `SettingsController.php:78` | **Missing audit logs:** Staff creation, staff access toggling, and gym settings updates do not write to `audit_logs`. | Emit `audit_logs` records for all staff, role, and settings mutations. |
| **SEC-07** | **Low** | `app/Controllers/SupremeLeaderController.php:329` | `toggleOwnerStatus()` hardcodes `gym_id = 1` in `audit_logs`, which fails if Gym 1 is absent or misattributes the audit event. | Resolve the target owner's actual `gym_id` from `gym_users` (or allow nullable `gym_id` on platform-level `audit_logs`). |
| **SEC-08** | **Low** | `app/Controllers/PaymentReversalController.php:22` | Checks `['owner', 'manager']`; `'manager'` is a dead role not present in `gym_users.role`. | Align with centralized permission policy (`owner` only by default). |

