# Database Schema: `gym-premium`

All tables use the **InnoDB** storage engine, `utf8mb4` character set, and `utf8mb4_unicode_ci` collation.
Financial values are strictly typed as `DECIMAL(12,2)`.
Foreign keys are indexed and enforce referential integrity.

---

## 1. Entity Relationship Overview

```mermaid
erDiagram
    gyms ||--o{ gym_users : "employs"
    gyms ||--o{ members : "registers"
    gyms ||--o{ membership_plans : "offers"
    gyms ||--o{ audit_logs : "records"
    users ||--o{ gym_users : "belongs_to"
    users ||--o{ payments : "records"
    users ||--o{ payment_reversals : "authorizes"
    members ||--o{ memberships : "subscribes"
    membership_plans ||--o{ memberships : "defines"
    memberships ||--o{ payments : "billed_by"
    payments ||--o| payment_reversals : "voided_by"
```

---

## 2. Table Specifications

### 2.1 `gyms`
Stores tenant gyms / fitness clubs.
```sql
CREATE TABLE IF NOT EXISTS `gyms` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `slug` VARCHAR(80) NOT NULL UNIQUE,
    `name` VARCHAR(150) NOT NULL,
    `phone` VARCHAR(25) NULL,
    `email` VARCHAR(150) NULL,
    `address` TEXT NULL,
    `currency_symbol` VARCHAR(10) DEFAULT '₹',
    `currency_code` VARCHAR(10) DEFAULT 'INR',
    `timezone` VARCHAR(60) DEFAULT 'Asia/Kolkata',
    `status` ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_gyms_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 2.2 `users`
Global system users and authentication credentials.
```sql
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(120) NOT NULL,
    `email` VARCHAR(180) NOT NULL UNIQUE,
    `password_hash` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(25) NULL,
    `avatar_url` VARCHAR(255) NULL,
    `status` ENUM('active', 'inactive', 'locked') DEFAULT 'active',
    `failed_logins` TINYINT UNSIGNED DEFAULT 0,
    `last_login_at` DATETIME NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 2.3 `gym_users`
Tenant role mapping (Owner, Staff) connecting users with gyms.
```sql
CREATE TABLE IF NOT EXISTS `gym_users` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `gym_id` INT UNSIGNED NOT NULL,
    `user_id` INT UNSIGNED NOT NULL,
    `role` ENUM('owner', 'staff') NOT NULL DEFAULT 'staff',
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_gym_user` (`gym_id`, `user_id`),
    CONSTRAINT `fk_gym_users_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_gym_users_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 2.4 `members`
Gym members enrolled in a specific tenant gym.
```sql
CREATE TABLE IF NOT EXISTS `members` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `gym_id` INT UNSIGNED NOT NULL,
    `member_number` VARCHAR(50) NOT NULL,
    `first_name` VARCHAR(80) NOT NULL,
    `last_name` VARCHAR(80) NULL,
    `phone` VARCHAR(25) NOT NULL,
    `email` VARCHAR(150) NULL,
    `gender` ENUM('male', 'female', 'other') NULL,
    `date_of_birth` DATE NULL,
    `address` TEXT NULL,
    `emergency_contact_name` VARCHAR(100) NULL,
    `emergency_contact_phone` VARCHAR(25) NULL,
    `photo_path` VARCHAR(255) NULL,
    `notes` TEXT NULL,
    `is_archived` TINYINT(1) DEFAULT 0,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_gym_member_number` (`gym_id`, `member_number`),
    INDEX `idx_members_gym_phone` (`gym_id`, `phone`),
    INDEX `idx_members_gym_archived` (`gym_id`, `is_archived`),
    CONSTRAINT `fk_members_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 2.5 `membership_plans`
Membership packages offered by the gym (e.g. 1 Month, 3 Months, 6 Months, Annual).
```sql
CREATE TABLE IF NOT EXISTS `membership_plans` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `gym_id` INT UNSIGNED NOT NULL,
    `name` VARCHAR(120) NOT NULL,
    `duration_type` ENUM('days', 'months') NOT NULL DEFAULT 'months',
    `duration_value` INT UNSIGNED NOT NULL,
    `price` DECIMAL(12,2) NOT NULL,
    `description` TEXT NULL,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_plans_gym_active` (`gym_id`, `is_active`),
    CONSTRAINT `fk_plans_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 2.6 `memberships`
Individual subscription instances assigned to members.
```sql
CREATE TABLE IF NOT EXISTS `memberships` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `gym_id` INT UNSIGNED NOT NULL,
    `member_id` INT UNSIGNED NOT NULL,
    `plan_id` INT UNSIGNED NULL,
    `plan_name_snapshot` VARCHAR(120) NOT NULL,
    `start_date` DATE NOT NULL,
    `expiry_date` DATE NOT NULL,
    `original_price` DECIMAL(12,2) NOT NULL,
    `discount_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `agreed_price` DECIMAL(12,2) NOT NULL,
    `status` ENUM('active', 'expired', 'cancelled', 'renewed') NOT NULL DEFAULT 'active',
    `renewal_of_id` INT UNSIGNED NULL,
    `notes` TEXT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_memberships_gym_dates` (`gym_id`, `start_date`, `expiry_date`),
    INDEX `idx_memberships_status` (`gym_id`, `status`),
    INDEX `idx_memberships_member` (`member_id`),
    CONSTRAINT `fk_memberships_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_memberships_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_memberships_plan` FOREIGN KEY (`plan_id`) REFERENCES `membership_plans` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_memberships_parent` FOREIGN KEY (`renewal_of_id`) REFERENCES `memberships` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 2.7 `payments`
Financial transactions recorded for memberships.
```sql
CREATE TABLE IF NOT EXISTS `payments` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `gym_id` INT UNSIGNED NOT NULL,
    `membership_id` INT UNSIGNED NOT NULL,
    `member_id` INT UNSIGNED NOT NULL,
    `user_id` INT UNSIGNED NOT NULL,
    `receipt_number` VARCHAR(60) NOT NULL,
    `amount` DECIMAL(12,2) NOT NULL,
    `payment_method` ENUM('cash', 'upi', 'card', 'bank_transfer', 'other') NOT NULL DEFAULT 'cash',
    `payment_date` DATE NOT NULL,
    `reference_number` VARCHAR(100) NULL,
    `notes` TEXT NULL,
    `status` ENUM('paid', 'voided', 'refunded') NOT NULL DEFAULT 'paid',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_gym_receipt` (`gym_id`, `receipt_number`),
    INDEX `idx_payments_gym_date` (`gym_id`, `payment_date`),
    INDEX `idx_payments_membership` (`membership_id`),
    INDEX `idx_payments_status` (`status`),
    CONSTRAINT `fk_payments_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_payments_membership` FOREIGN KEY (`membership_id`) REFERENCES `memberships` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_payments_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_payments_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 2.8 `payment_reversals`
Audited reversal/void log preventing silent deletion.
```sql
CREATE TABLE IF NOT EXISTS `payment_reversals` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `gym_id` INT UNSIGNED NOT NULL,
    `payment_id` INT UNSIGNED NOT NULL,
    `authorized_by_user_id` INT UNSIGNED NOT NULL,
    `amount` DECIMAL(12,2) NOT NULL,
    `reason` VARCHAR(255) NOT NULL,
    `reversed_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_reversal_payment` (`payment_id`),
    CONSTRAINT `fk_reversals_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_reversals_payment` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_reversals_user` FOREIGN KEY (`authorized_by_user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 2.9 `audit_logs`
System-wide immutable activity logs for compliance and monitoring.
```sql
CREATE TABLE IF NOT EXISTS `audit_logs` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `gym_id` INT UNSIGNED NOT NULL,
    `user_id` INT UNSIGNED NULL,
    `action` VARCHAR(80) NOT NULL,
    `entity_type` VARCHAR(60) NOT NULL,
    `entity_id` INT UNSIGNED NULL,
    `details` JSON NULL,
    `ip_address` VARCHAR(45) NULL,
    `user_agent` VARCHAR(255) NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_audit_gym_action` (`gym_id`, `action`),
    INDEX `idx_audit_created` (`created_at`),
    CONSTRAINT `fk_audit_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_audit_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 2.10 `import_jobs`
Metadata and logs for member CSV/Excel import operations.
```sql
CREATE TABLE IF NOT EXISTS `import_jobs` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `gym_id` INT UNSIGNED NOT NULL,
    `user_id` INT UNSIGNED NOT NULL,
    `original_filename` VARCHAR(255) NOT NULL,
    `stored_filename` VARCHAR(255) NOT NULL,
    `total_rows` INT UNSIGNED DEFAULT 0,
    `imported_rows` INT UNSIGNED DEFAULT 0,
    `failed_rows` INT UNSIGNED DEFAULT 0,
    `error_summary` JSON NULL,
    `status` ENUM('pending', 'previewed', 'completed', 'failed') DEFAULT 'pending',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `completed_at` DATETIME NULL,
    CONSTRAINT `fk_import_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_import_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 2.11 `gym_settings`
Configurable operational parameters (renewal warning window, reminder templates, etc.).
```sql
CREATE TABLE IF NOT EXISTS `gym_settings` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `gym_id` INT UNSIGNED NOT NULL,
    `setting_key` VARCHAR(100) NOT NULL,
    `setting_value` TEXT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_gym_setting` (`gym_id`, `setting_key`),
    CONSTRAINT `fk_settings_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## 3. Four-Role Product Architecture Additions (Phases B, C & D)

### 3.1 Extended Columns & Role Enums
- **`users.is_supreme_leader`**: `TINYINT(1) NOT NULL DEFAULT 0` designating platform administrator.
- **`gym_users.role`**: Extended to `ENUM('owner', 'staff', 'trainer', 'member') NOT NULL DEFAULT 'staff'`.
- **`members.user_id`**: `INT UNSIGNED NULL` with `UNIQUE KEY uk_member_user` linking a member profile to a portal user account.

### 3.2 `trainer_member_assignments`
Maps members to assigned trainers.
```sql
CREATE TABLE IF NOT EXISTS `trainer_member_assignments` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `gym_id` INT UNSIGNED NOT NULL,
    `trainer_user_id` INT UNSIGNED NOT NULL,
    `member_id` INT UNSIGNED NOT NULL,
    `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    `assigned_by_user_id` INT UNSIGNED NOT NULL,
    `notes` TEXT NULL,
    `assigned_at` DATETIME NOT NULL,
    `ended_at` DATETIME NULL,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NULL,
    INDEX `idx_tma_gym` (`gym_id`),
    INDEX `idx_tma_trainer` (`trainer_user_id`),
    INDEX `idx_tma_member` (`member_id`),
    INDEX `idx_tma_status` (`status`),
    CONSTRAINT `fk_tma_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_tma_trainer` FOREIGN KEY (`trainer_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_tma_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_tma_assigned_by` FOREIGN KEY (`assigned_by_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 3.3 `trainer_availabilities`
Trainer working hours and appointment slots.
```sql
CREATE TABLE IF NOT EXISTS `trainer_availabilities` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `gym_id` INT UNSIGNED NOT NULL,
    `trainer_user_id` INT UNSIGNED NOT NULL,
    `type` ENUM('recurring', 'exception', 'unavailable') NOT NULL DEFAULT 'recurring',
    `day_of_week` TINYINT UNSIGNED NULL,
    `specific_date` DATE NULL,
    `start_time` TIME NOT NULL,
    `end_time` TIME NOT NULL,
    `is_available` TINYINT(1) NOT NULL DEFAULT 1,
    `slot_duration_minutes` INT UNSIGNED NOT NULL DEFAULT 60,
    `notes` VARCHAR(255) NULL,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NULL,
    INDEX `idx_ta_gym` (`gym_id`),
    INDEX `idx_ta_trainer` (`trainer_user_id`),
    CONSTRAINT `fk_ta_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_ta_trainer` FOREIGN KEY (`trainer_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 3.4 `training_sessions`
Scheduled coaching sessions between trainer and member.
```sql
CREATE TABLE IF NOT EXISTS `training_sessions` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `gym_id` INT UNSIGNED NOT NULL,
    `trainer_user_id` INT UNSIGNED NOT NULL,
    `member_id` INT UNSIGNED NOT NULL,
    `session_date` DATE NOT NULL,
    `start_time` TIME NOT NULL,
    `end_time` TIME NOT NULL,
    `status` ENUM('scheduled', 'completed', 'cancelled', 'no_show') NOT NULL DEFAULT 'scheduled',
    `session_notes` TEXT NULL,
    `created_by_user_id` INT UNSIGNED NOT NULL,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NULL,
    INDEX `idx_ts_gym` (`gym_id`),
    INDEX `idx_ts_trainer` (`trainer_user_id`),
    INDEX `idx_ts_member` (`member_id`),
    INDEX `idx_ts_date` (`session_date`),
    CONSTRAINT `fk_ts_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_ts_trainer` FOREIGN KEY (`trainer_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_ts_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 3.5 `training_progress_records`
Workout tracking, body measurements, and trainer feedback.
```sql
CREATE TABLE IF NOT EXISTS `training_progress_records` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `gym_id` INT UNSIGNED NOT NULL,
    `trainer_user_id` INT UNSIGNED NOT NULL,
    `member_id` INT UNSIGNED NOT NULL,
    `recorded_date` DATE NOT NULL,
    `weight_kg` DECIMAL(5,2) NULL,
    `body_fat_pct` DECIMAL(4,2) NULL,
    `workout_summary` TEXT NOT NULL,
    `trainer_feedback` TEXT NULL,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NULL,
    INDEX `idx_tpr_gym` (`gym_id`),
    INDEX `idx_tpr_trainer` (`trainer_user_id`),
    INDEX `idx_tpr_member` (`member_id`),
    CONSTRAINT `fk_tpr_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_tpr_trainer` FOREIGN KEY (`trainer_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_tpr_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 3.6 `member_payment_requests`
Offline payments submitted by members for owner verification.
```sql
CREATE TABLE IF NOT EXISTS `member_payment_requests` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `gym_id` INT UNSIGNED NOT NULL,
    `member_id` INT UNSIGNED NOT NULL,
    `membership_id` INT UNSIGNED NOT NULL,
    `amount` DECIMAL(12, 2) NOT NULL,
    `payment_method` ENUM('cash', 'upi', 'bank_transfer', 'other') NOT NULL DEFAULT 'upi',
    `payment_date` DATE NOT NULL,
    `reference_number` VARCHAR(100) NULL,
    `notes` TEXT NULL,
    `status` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    `reviewed_by_user_id` INT UNSIGNED NULL,
    `reviewed_at` DATETIME NULL,
    `rejection_reason` VARCHAR(255) NULL,
    `payment_id` INT UNSIGNED NULL,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NULL,
    INDEX `idx_mpr_gym_status` (`gym_id`, `status`),
    INDEX `idx_mpr_member` (`member_id`),
    INDEX `idx_mpr_membership` (`membership_id`),
    INDEX `idx_mpr_payment` (`payment_id`),
    CONSTRAINT `fk_mpr_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `fk_mpr_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `fk_mpr_membership` FOREIGN KEY (`membership_id`) REFERENCES `memberships` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `fk_mpr_reviewer` FOREIGN KEY (`reviewed_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_mpr_payment` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```
