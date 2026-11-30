# GymFlow — Complete Data Dictionary (`gym-premium`)

> Verified directly from `INFORMATION_SCHEMA.COLUMNS`, `KEY_COLUMN_USAGE`, and `STATISTICS` on `gym-premium` (MySQL 8.4.3).

## 1. `gyms`
| Column | Type | Null | Key | Default | Notes |
|---|---|---|---|---|---|
| `id` | `int unsigned` | NO | PRI | `auto_increment` | Primary tenant ID |
| `slug` | `varchar(80)` | NO | UNI | — | Unique URL/tenant slug |
| `name` | `varchar(150)` | NO | — | — | Gym display name |
| `phone` | `varchar(25)` | YES | — | `NULL` | Contact phone |
| `email` | `varchar(150)` | YES | — | `NULL` | Contact email |
| `address` | `text` | YES | — | `NULL` | Physical address |
| `currency_symbol` | `varchar(10)` | YES | — | `₹` | Display currency symbol |
| `currency_code` | `varchar(10)` | YES | — | `INR` | ISO currency code |
| `timezone` | `varchar(60)` | YES | — | `Asia/Kolkata` | Gym timezone |
| `status` | `enum('active','inactive','suspended')` | YES | MUL | `active` | Indexed (`idx_gyms_status`) |
| `created_at` / `updated_at` | `datetime` | YES | — | `CURRENT_TIMESTAMP` | Audit timestamps |

## 2. `gym_settings`
| Column | Type | Null | Key | Default | Notes |
|---|---|---|---|---|---|
| `id` | `int unsigned` | NO | PRI | `auto_increment` | — |
| `gym_id` | `int unsigned` | NO | MUL | — | FK -> `gyms.id` (`CASCADE`) |
| `setting_key` | `varchar(100)` | NO | — | — | Unique with `gym_id` (`uk_gym_setting`) |
| `setting_value` | `text` | YES | — | `NULL` | Setting payload |
| `created_at` / `updated_at` | `datetime` | YES | — | `CURRENT_TIMESTAMP` | — |

## 3. `users`
| Column | Type | Null | Key | Default | Notes |
|---|---|---|---|---|---|
| `id` | `int unsigned` | NO | PRI | `auto_increment` | Global user ID |
| `name` | `varchar(120)` | NO | — | — | Full name |
| `email` | `varchar(180)` | NO | UNI | — | Unique login email |
| `password_hash` | `varchar(255)` | NO | — | — | `password_hash()` bcrypt/argon2 |
| `phone` | `varchar(25)` | YES | — | `NULL` | Phone number |
| `avatar_url` | `varchar(255)` | YES | — | `NULL` | Optional avatar |
| `is_supreme_leader` | `tinyint(1)` | NO | MUL | `0` | `1` = platform admin |
| `status` | `enum('active','inactive','locked')` | YES | — | `active` | Account status |
| `failed_logins` | `tinyint unsigned` | YES | — | `0` | Incremented on bad login (not yet enforced for lockout) |
| `last_login_at` | `datetime` | YES | — | `NULL` | Last successful login |
| `created_at` / `updated_at` | `datetime` | YES | — | `CURRENT_TIMESTAMP` | — |

## 4. `gym_users`
| Column | Type | Null | Key | Default | Notes |
|---|---|---|---|---|---|
| `id` | `int unsigned` | NO | PRI | `auto_increment` | — |
| `gym_id` | `int unsigned` | NO | MUL | — | FK -> `gyms.id` (`CASCADE`) |
| `user_id` | `int unsigned` | NO | MUL | — | FK -> `users.id` (`CASCADE`), unique with `gym_id` (`uk_gym_user`) |
| `role` | `enum('owner','staff','trainer','member')` | NO | — | `staff` | Tenant role |
| `is_active` | `tinyint(1)` | YES | — | `1` | Tenant membership active flag |
| `created_at` / `updated_at` | `datetime` | YES | — | `CURRENT_TIMESTAMP` | — |

## 5. `members`
| Column | Type | Null | Key | Default | Notes |
|---|---|---|---|---|---|
| `id` | `int unsigned` | NO | PRI | `auto_increment` | — |
| `gym_id` | `int unsigned` | NO | MUL | — | FK -> `gyms.id` (`CASCADE`) |
| `user_id` | `int unsigned` | YES | UNI | `NULL` | FK -> `users.id` (`SET NULL`), unique (`uk_member_user`) |
| `member_number` | `varchar(50)` | NO | — | — | Unique per gym (`uk_gym_member_number`) |
| `first_name` / `last_name` | `varchar(80)` | NO / YES | — | — | Member name |
| `phone` | `varchar(25)` | NO | — | — | Indexed with `gym_id` (`idx_members_gym_phone`) |
| `email` | `varchar(150)` | YES | — | `NULL` | Optional email |
| `gender` | `enum('male','female','other')` | YES | — | `NULL` | Optional |
| `date_of_birth` | `date` | YES | — | `NULL` | Optional |
| `address` / `notes` | `text` | YES | — | `NULL` | Optional |
| `emergency_contact_name` / `phone` | `varchar(100)` / `varchar(25)` | YES | — | `NULL` | Optional |
| `photo_path` | `varchar(255)` | YES | — | `NULL` | Relative path under `public/uploads/members` |
| `is_archived` | `tinyint(1)` | YES | — | `0` | Soft archive flag (`idx_members_gym_archived`) |
| `created_at` / `updated_at` | `datetime` | YES | — | `CURRENT_TIMESTAMP` | — |

## 6. `membership_plans`
| Column | Type | Null | Key | Default | Notes |
|---|---|---|---|---|---|
| `id` | `int unsigned` | NO | PRI | `auto_increment` | — |
| `gym_id` | `int unsigned` | NO | MUL | — | FK -> `gyms.id` (`CASCADE`) |
| `name` | `varchar(120)` | NO | — | — | Plan name |
| `duration_type` | `enum('days','months')` | NO | — | `months` | Unit |
| `duration_value` | `int unsigned` | NO | — | — | Length |
| `price` | `decimal(12,2)` | NO | — | — | Standard price |
| `description` | `text` | YES | — | `NULL` | Optional |
| `is_active` | `tinyint(1)` | YES | — | `1` | Indexed (`idx_plans_gym_active`) |
| `created_at` / `updated_at` | `datetime` | YES | — | `CURRENT_TIMESTAMP` | — |

## 7. `memberships`
| Column | Type | Null | Key | Default | Notes |
|---|---|---|---|---|---|
| `id` | `int unsigned` | NO | PRI | `auto_increment` | — |
| `gym_id` | `int unsigned` | NO | MUL | — | FK -> `gyms.id` (`CASCADE`) |
| `member_id` | `int unsigned` | NO | MUL | — | FK -> `members.id` (`CASCADE`) |
| `plan_id` | `int unsigned` | YES | MUL | `NULL` | FK -> `membership_plans.id` (`SET NULL`) |
| `plan_name_snapshot` | `varchar(120)` | NO | — | — | Preserved plan name |
| `start_date` / `expiry_date` | `date` | NO | — | — | Indexed (`idx_memberships_gym_dates`) |
| `original_price` / `discount_amount` / `agreed_price` | `decimal(12,2)` | NO | — | `0.00` (discount) | Financial snapshot |
| `status` | `enum('active','expired','cancelled','renewed')` | NO | — | `active` | Indexed (`idx_memberships_status`) |
| `renewal_of_id` | `int unsigned` | YES | MUL | `NULL` | Self-FK -> `memberships.id` (`SET NULL`) |
| `notes` | `text` | YES | — | `NULL` | — |
| `created_at` / `updated_at` | `datetime` | YES | — | `CURRENT_TIMESTAMP` | — |

## 8. `payments` & `payment_reversals`
- **`payments`:** `id`, `gym_id` (FK), `membership_id` (FK), `member_id` (FK), `user_id` (FK), `receipt_number` (`varchar(60)`, unique per gym `uk_gym_receipt`), `amount` (`decimal(12,2)`), `payment_method` (`enum('cash','upi','card','bank_transfer','other')`), `payment_date` (`date`), `reference_number` (`varchar(100)`), `notes` (`text`), `status` (`enum('paid','voided','refunded')`), `created_at`, `updated_at`.
- **`payment_reversals`:** `id`, `gym_id` (FK), `payment_id` (FK, unique `uk_reversal_payment`), `authorized_by_user_id` (FK), `amount` (`decimal(12,2)`), `reason` (`varchar(255)`), `reversed_at` (`datetime`).

## 9. `member_payment_requests`
`id`, `gym_id` (FK `RESTRICT`), `member_id` (FK `RESTRICT`), `membership_id` (FK `RESTRICT`), `amount` (`decimal(12,2)`), `payment_method` (`enum('cash','upi','bank_transfer','other')`), `payment_date` (`date`), `reference_number` (`varchar(100)`), `notes` (`text`), `status` (`enum('pending','approved','rejected')`), `reviewed_by_user_id` (FK `SET NULL`), `reviewed_at` (`datetime`), `rejection_reason` (`varchar(255)`), `payment_id` (FK `SET NULL`), `created_at`, `updated_at`.

## 10. Trainer & Governance Tables
- **`trainer_member_assignments`:** `id`, `gym_id`, `trainer_user_id`, `member_id`, `status` (`active`/`inactive`), `assigned_by_user_id`, `notes`, `assigned_at`, `ended_at`, `created_at`, `updated_at`.
- **`trainer_availabilities`:** `id`, `gym_id`, `trainer_user_id`, `type` (`recurring`/`exception`/`unavailable`), `day_of_week` (`tinyint unsigned`), `specific_date` (`date`), `start_time` (`time`), `end_time` (`time`), `is_available` (`tinyint(1)`), `slot_duration_minutes` (`int unsigned`), `notes`, `created_at`, `updated_at`.
- **`training_sessions`:** `id`, `gym_id`, `trainer_user_id`, `member_id`, `session_date` (`date`), `start_time` (`time`), `end_time` (`time`), `status` (`scheduled`/`completed`/`cancelled`/`no_show`), `session_notes`, `created_by_user_id`, `created_at`, `updated_at`.
- **`training_progress_records`:** `id`, `gym_id`, `trainer_user_id`, `member_id`, `session_id` (FK `SET NULL`), `record_date` (`date`), `workout_summary` (`text`), `trainer_feedback` (`text`), `weight_kg` (`decimal(5,2)`), `body_fat_percentage` (`decimal(4,1)`), `created_at`, `updated_at`.
- **`audit_logs`:** `id` (`bigint unsigned`), `gym_id`, `user_id` (FK `SET NULL`), `action` (`varchar(80)`), `entity_type` (`varchar(60)`), `entity_id` (`int unsigned`), `details` (`json`), `ip_address` (`varchar(45)`), `user_agent` (`varchar(255)`), `created_at`.
- **`import_jobs`:** `id`, `gym_id`, `user_id`, `original_filename`, `stored_filename`, `total_rows`, `imported_rows`, `failed_rows`, `error_summary` (`json`), `status` (`pending`/`previewed`/`completed`/`failed`), `created_at`, `completed_at`.



---

## Phase 10B Dictionary & Lifecycle Additions

### `schema_migrations`
| Column | Type | Nullable | Default | Description |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `INT UNSIGNED` | NO | `AUTO_INCREMENT` | Surrogate primary key |
| `version` | `VARCHAR(100)` | NO | — | Migration version (`YYYY_MM_DD_NNNNNN`), `UNIQUE` |
| `name` | `VARCHAR(255)` | NO | — | Migration file basename |
| `checksum` | `CHAR(64)` | NO | — | SHA-256 hash of migration file |
| `batch` | `INT UNSIGNED` | NO | — | Execution batch number |
| `execution_time_ms` | `INT UNSIGNED` | NO | `0` | Execution duration in ms |
| `applied_at` | `DATETIME` | NO | `CURRENT_TIMESTAMP` | Applied timestamp |

### `payments` (Phase 10B Column Addition)
| Column | Type | Nullable | Default | Description |
| :--- | :--- | :--- | :--- | :--- |
| `idempotency_key` | `VARCHAR(64)` | YES | `NULL` | Client/request idempotency token, unique per `(gym_id, idempotency_key)` |

### Data Lifecycle Rules Summary
- **Financial records (`payments`, `payment_reversals`, `memberships`, `member_payment_requests`)** are append-only / non-destructive; payments are voided via `status = 'voided'` + `payment_reversals` row, never deleted.
- **Members** use soft-archival (`is_archived = 1`).
- **Audit logs** are immutable append-only records.
