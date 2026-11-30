# GymFlow — Phase 18 Stage A: Release Candidate 1 Verification

**Classification:** Release Candidate 1 (RC1) — Not yet cleared for production without resolving Stage A findings  
**Verification Date:** 2026-11-30  
**Target Databases:** `gym-premium` (operational), `gym-premium-test` (isolated test)

---

## 1. Migration Checksum Mismatch & Schema Consistency
- **Root Cause of Checksum Drift:** `MigrationRunner::discoverMigrations()` used raw `hash_file('sha256', $file)`. On Windows, editor/tooling line-ending normalization (`CRLF` <-> `LF`) changed the byte-level hash of both `2026_11_30_000001_phase_10b_integrity_and_financial_prep.php` (`8ac6ad58...` -> `1c6f015f...`) and `2026_11_30_000002_phase_13_member_attendances.php` (`6ae9d1d4...` -> `964fa8da...`) without any functional PHP changes.
- **Required Fix:** Normalize `\r\n`/`\r` to `\n` inside `MigrationRunner` before computing SHA-256 checksums, then re-sync `schema_migrations` once.
- **Schema Parity (`gym-premium` vs `gym-premium-test`):** Verified `18 / 18` tables, `0` column diffs, `0` index diffs, and `0` constraint diffs.

## 2. Backup & Restore Verification (RC1)
- Executed `php bin/backup.php` -> created `storage/backups/gym-premium-20261130_165335.sql` (`120,783` bytes).
- Restored into temporary database `gym_premium_rc1_verify`, compared against `gym-premium`, and dropped `gym_premium_rc1_verify`:
  - **Tables:** `18 / 18` matched (`0` row mismatches)
  - **Memberships `agreed_price`:** `489700.00` — **MATCH**
  - **Payments (`paid`):** `133400.00` — **MATCH**
  - **Payments (`voided`):** `84000.00` — **MATCH**

## 3. Security, Recovery, Photos & Route Audits
- **Password Recovery & Account Lockout:**
  - *Unresolved:* No self-service password reset / forgot-password flow exists.
  - *Unresolved:* `users.status = 'locked'` (triggered after 5 failed logins) has no timed auto-unlock and no Owner UI to unlock locked staff/trainer/member accounts.
- **Member Photographs (`ISS-10`):**
  - Backend route `GET /members/{id}/photo` and `storage/uploads/members/` storage are implemented (`0` files currently in `public/uploads/`).
  - *Unresolved:* `app/Views/members/index.php`, `show.php`, and `edit.php` still reference `url($m['photo_path'])` / `asset($member['photo_path'])` instead of `url("members/{$id}/photo")`.
- **Centralised Permissions (`ISS-13`):**
  - `Policy::allows()` is wired in `PaymentReversalController`, but `AuditLogController`, `SettingsController`, `StaffController`, `ReportController`, and `ImportController` still use inline role checks.
- **GET / HEAD Routes:** Verified all `GET` routes in `routes/web.php` are read-only, redirects, or file streams.

## 4. Financial & Daily Closing Verification
- **Financial Hardening (`ISS-05`, `ISS-06`):** Service-layer `Money` integer-cent math, `FOR UPDATE` locking, overpayment guard, collision-checked `REC-YYYY-<8-hex>` receipts, and `idempotency_key` deduplication are verified.
  - *Unresolved UI Gap:* `app/Views/payments/create.php` does not yet emit a hidden `idempotency_key` field to protect against browser double-submits.
- **Daily Collection Closing:** Currently a **calculated read-only report** (`AttendanceService::getDailyClosingSummary()`), not a persistent auditable `daily_closings` record.

## 5. ISS-01 through ISS-15 Status Matrix

| Issue | Status | Notes |
| :--- | :--- | :--- |
| `ISS-01` | **Verified Fixed** | `MemberPortalController` uses `tpr.record_date` |
| `ISS-02` | **Verified Fixed** | `RoleMiddleware` blocks non-GET/HEAD in `support_mode` |
| `ISS-03` | **Partially Fixed** | Lockout works; missing timed/owner unlock |
| `ISS-04` | **Partially Fixed** | Cross-tenant hijacking blocked; no invite/consent flow |
| `ISS-05` | **Verified Fixed** | `Money` integer-cent arithmetic |
| `ISS-06` | **Partially Fixed** | Backend complete; `payments/create.php` needs `idempotency_key` input |
| `ISS-07` | **Verified Fixed** | Dashboard KPIs & collectible dues fixed |
| `ISS-08` | **Verified Fixed** | Isolated `gym-premium-test` + fail-closed `tests/bootstrap.php` |
| `ISS-09` | **Unresolved** | Password reset workflow not implemented |
| `ISS-10` | **Partially Fixed** | Backend route ready; member views still use `asset($photo_path)` |
| `ISS-11` | **Verified Fixed** | Calendar-safe `DateTimeImmutable` month clamping |
| `ISS-12` | **Verified Fixed** | Dynamic `gym_id` in `toggleOwnerStatus` audit log |
| `ISS-13` | **Partially Fixed** | `Policy` created; only `PaymentReversalController` uses it |
| `ISS-14` | **Unresolved** | CSV import only (no `.xlsx` PhpSpreadsheet) |
| `ISS-15` | **Verified Fixed** | Single-sided borders removed from `app.css` (full redesign in Stage C/D) |

