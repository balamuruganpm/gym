# GymFlow — Database Migration Strategy

**Database Engine:** MySQL 8.4+ (`InnoDB`, `utf8mb4_unicode_ci`)  
**Migration Runner:** [bin/migrate.php](file:///d:/Bala/laragon/www/Projects%20All/per/gym/bin/migrate.php) powered by [MigrationRunner.php](file:///d:/Bala/laragon/www/Projects%20All/per/gym/app/Services/MigrationRunner.php)  
**Tracking Table:** `schema_migrations`

---

## 1. Migration Architecture

All schema changes going forward are managed through **versioned, forward-only, idempotent PHP migration files** stored in `database/migrations/` using the naming convention:

```text
YYYY_MM_DD_NNNNNN_descriptive_name.php
```

Each migration file returns a `callable(\PDO $pdo): void` and is tracked in `schema_migrations`:

| Column | Type | Purpose |
| :--- | :--- | :--- |
| `id` | `INT UNSIGNED AUTO_INCREMENT` | Surrogate primary key |
| `version` | `VARCHAR(100)` (`UNIQUE`) | Timestamp + sequence identifier (e.g., `2026_11_30_000001`) |
| `name` | `VARCHAR(255)` | Full migration filename without `.php` |
| `checksum` | `CHAR(64)` | SHA-256 hash of the migration file on disk |
| `batch` | `INT UNSIGNED` | Execution batch number |
| `execution_time_ms` | `INT UNSIGNED` | Execution duration in milliseconds |
| `applied_at` | `DATETIME` | Timestamp when applied |

---

## 2. Safety Guarantees

1. **Concurrent Execution Protection:** `MigrationRunner::up()` acquires a MySQL advisory lock (`GET_LOCK('gymflow_schema_migrations_lock', 10)`) before inspecting or applying migrations and releases it in `finally`.
2. **Checksum Drift Detection:** Before applying any pending migration, `MigrationRunner` compares disk SHA-256 checksums against `schema_migrations.checksum`. Any post-apply modification to a migration file aborts execution (`DRIFT`).
3. **Environment Isolation:** `bin/migrate.php` loads `Config::load()`, so setting `APP_ENV=testing` targets `gym-premium-test`, while default `development`/`production` targets `gym-premium`.
4. **Non-Destructive Policy:** Production migrations must never `DROP TABLE`, `TRUNCATE`, or destructively alter columns with live financial/member data without a verified backup (`storage/backups/`) and staged rollout on `gym-premium-test` first.

---

## 3. CLI Commands

```powershell
# Inspect migration status (APPLIED / PENDING / DRIFT)
php bin/migrate.php status

# Apply all pending migrations
php bin/migrate.php up

# Verify applied migration checksums against disk
php bin/migrate.php verify
```

To run against the isolated test database:

```powershell
$env:APP_ENV = "testing"
php bin/migrate.php status
php bin/migrate.php up
```

---

## 4. Legacy Migrations

The pre-Phase 10B setup scripts ([database/migrate.php](file:///d:/Bala/laragon/www/Projects%20All/per/gym/database/migrate.php), `phase_b_roles.php`, `phase_c_trainer_management.php`, `phase_d_payment_requests.php`) remain in `database/` for fresh-environment bootstrapping. All schema evolutions from Phase 10B onward use `bin/migrate.php` and `schema_migrations`.

