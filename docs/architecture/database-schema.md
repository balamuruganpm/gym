# GymFlow — Database Schema (`gym-premium`)

> **Verified Live Environment:** MySQL `8.4.3` | Engine: `InnoDB` | Charset/Collation: `utf8mb4` / `utf8mb4_unicode_ci` | **16 Tables** inspected via `INFORMATION_SCHEMA`.

## 1. Entity Relationship Diagram

```mermaid
erDiagram
    gyms ||--o{ gym_settings : "configures"
    gyms ||--o{ gym_users : "employs"
    gyms ||--o{ members : "enrolls"
    gyms ||--o{ membership_plans : "offers"
    gyms ||--o{ memberships : "owns"
    gyms ||--o{ payments : "collects"
    gyms ||--o{ payment_reversals : "audits"
    gyms ||--o{ member_payment_requests : "receives"
    gyms ||--o{ trainer_member_assignments : "manages"
    gyms ||--o{ trainer_availabilities : "schedules"
    gyms ||--o{ training_sessions : "hosts"
    gyms ||--o{ training_progress_records : "tracks"
    gyms ||--o{ audit_logs : "logs"
    gyms ||--o{ import_jobs : "imports"

    users ||--o{ gym_users : "assigned_role"
    users ||--o| members : "portal_account"
    users ||--o{ payments : "recorded_by"
    users ||--o{ payment_reversals : "authorized_by"
    users ||--o{ member_payment_requests : "reviewed_by"
    users ||--o{ trainer_member_assignments : "trainer_or_assigner"
    users ||--o{ trainer_availabilities : "trainer"
    users ||--o{ training_sessions : "trainer_or_creator"
    users ||--o{ training_progress_records : "trainer"

    members ||--o{ memberships : "subscribes"
    members ||--o{ payments : "pays"
    members ||--o{ member_payment_requests : "submits"
    members ||--o{ trainer_member_assignments : "assigned_to"
    members ||--o{ training_sessions : "attends"
    members ||--o{ training_progress_records : "measured_in"

    membership_plans ||--o{ memberships : "template_for"
    memberships ||--o| memberships : "renewal_of"
    memberships ||--o{ payments : "billed_by"
    memberships ||--o{ member_payment_requests : "requested_for"
    payments ||--o| payment_reversals : "voided_by"
    payments ||--o| member_payment_requests : "fulfilled_from"
    training_sessions ||--o{ training_progress_records : "recorded_during"
```

---

## 2. Table Inventory & Live Row Counts (Read-Only Snapshot)

| # | Table | Engine | Collation | Live Rows | Purpose |
|---|---|---|---|---|---|
| 1 | `gyms` | InnoDB | `utf8mb4_unicode_ci` | 3 | Tenant gym profiles & regional settings |
| 2 | `gym_settings` | InnoDB | `utf8mb4_unicode_ci` | 8 | Key-value per-gym configuration |
| 3 | `users` | InnoDB | `utf8mb4_unicode_ci` | 14 | Global authentication accounts (`is_supreme_leader` flag) |
| 4 | `gym_users` | InnoDB | `utf8mb4_unicode_ci` | 13 | Tenant-to-user role mapping (`owner`, `staff`, `trainer`, `member`) |
| 5 | `members` | InnoDB | `utf8mb4_unicode_ci` | 110 | Enrolled gym members + optional `user_id` portal link |
| 6 | `membership_plans` | InnoDB | `utf8mb4_unicode_ci` | 56 | Reusable plan templates (`days` / `months`, `price`) |
| 7 | `memberships` | InnoDB | `utf8mb4_unicode_ci` | 96 | Permanent subscription history with price snapshots |
| 8 | `payments` | InnoDB | `utf8mb4_unicode_ci` | 75 | Financial transactions (`paid`, `voided`, `refunded`) |
| 9 | `payment_reversals` | InnoDB | `utf8mb4_unicode_ci` | 29 | Immutable reversal records (1:1 with voided payment) |
| 10 | `member_payment_requests` | InnoDB | `utf8mb4_unicode_ci` | 3 | Offline member payment submissions awaiting owner review |
| 11 | `trainer_member_assignments` | InnoDB | `utf8mb4_unicode_ci` | 6 | Active/inactive trainer-to-member pairings |
| 12 | `trainer_availabilities` | InnoDB | `utf8mb4_unicode_ci` | 7 | Recurring weekly slots & date-specific exceptions |
| 13 | `training_sessions` | InnoDB | `utf8mb4_unicode_ci` | 4 | Scheduled 1:1 sessions with status tracking |
| 14 | `training_progress_records` | InnoDB | `utf8mb4_unicode_ci` | 2 | Workout summaries, feedback, weight & body fat % |
| 15 | `audit_logs` | InnoDB | `utf8mb4_unicode_ci` | 153 | Security & operational JSON audit trail |
| 16 | `import_jobs` | InnoDB | `utf8mb4_unicode_ci` | 0 | CSV/XLSX batch import tracking |

---

## 3. Schema Integrity Findings
1. **Cascade Delete Risk on Financial/Tenant Tables (`DB-01`):** `members`, `memberships`, `payments`, and `payment_reversals` all use `ON DELETE CASCADE` from `gyms` and `members`. While the UI uses soft-archiving (`is_archived = 1`), an accidental SQL `DELETE` on `gyms` or `members` would cascade-wipe financial history. By contrast, `member_payment_requests` uses `ON DELETE RESTRICT`.
2. **Missing `schema_migrations` Table (`DB-02`):** `database/migrate.php` and `database/migrations/phase_*.php` run ad-hoc scripts without recording applied migration versions in a `schema_migrations` table.
3. **Missing `password_reset_tokens` & Attendance Tables (`DB-03`):** No persistent storage exists for password recovery tokens or daily member check-in/attendance logs.
4. **Column Name Mismatch Bug (`DB-04` — Critical):** `training_progress_records` defines column `record_date` (`DATE NOT NULL`), but `MemberPortalController.php:118` queries `ORDER BY tpr.recorded_date DESC`, which throws a SQL `Unknown column` error that is silently swallowed by a `try/catch`, returning an empty progress list to members.
5. **Duplicate Email Index on `users` (`DB-05`):** `users.email` has both a `UNIQUE` key (`email`) and a redundant non-unique index (`idx_users_email`).
6. **Hardcoded `gym_id = 1` in `SupremeLeaderController::toggleOwnerStatus()` (`DB-06`):** `SupremeLeaderController.php:329` inserts `gym_id = 1` into `audit_logs` regardless of which gym the owner belongs to.



---

## Phase 10B Schema Additions (`2026_11_30_000001_phase_10b_integrity_and_financial_prep`)

1. **Migration Tracking (`schema_migrations`):** Tracks `version` (`UNIQUE`), `name`, `checksum` (`CHAR(64)` SHA-256), `batch`, `execution_time_ms`, `applied_at`.
2. **Composite `(gym_id, id)` Parent Unique Keys:** Added `uk_members_gym_id`, `uk_plans_gym_id`, `uk_memberships_gym_id`, `uk_payments_gym_id`, `uk_ts_gym_id`.
3. **Tenant-Consistent Composite Foreign Keys:** Enforced `(gym_id, member_id)` -> `members(gym_id, id)` across `memberships`, `payments`, `member_payment_requests`, `trainer_member_assignments`, `training_sessions`, `training_progress_records`; `(gym_id, membership_id)` -> `memberships(gym_id, id)` on `payments` and `member_payment_requests`; `(gym_id, payment_id)` -> `payments(gym_id, id)` on `payment_reversals`.
4. **Performance & Uniqueness Indexes:** `idx_members_gym_name`, `idx_payments_gym_status_date`, `idx_memberships_gym_member_status`, `uk_mpr_payment_id`.
5. **Phase 11 Financial Schema Prep:** Added `payments.idempotency_key VARCHAR(64) NULL` + `uk_payments_gym_idempotency (gym_id, idempotency_key)`, and `CHECK` constraints (`chk_payments_amount_positive`, `chk_reversals_amount_positive`, `chk_mpr_amount_positive`, `chk_memberships_amounts_non_neg`, `chk_memberships_dates_valid`).
