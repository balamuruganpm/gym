# GymFlow — Database Backup & Restore Procedures

**Database:** `gym-premium` (MySQL 8.4+, InnoDB, `utf8mb4_unicode_ci`)  
**Backup Location:** `storage/backups/` (outside `public/` web root)

---

## 1. Creating an Operational Backup

Run `mysqldump` with `--single-transaction` (consistent InnoDB snapshot without locking tables) and `--result-file` (preserves clean UTF-8 encoding on Windows without PowerShell redirection corruption):

```powershell
$date = Get-Date -Format "yyyyMMdd_HHmmss"
$outFile = "d:\Bala\laragon\www\Projects All\per\gym\storage\backups\gym-premium-${date}.sql"
& "D:\Bala\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysqldump.exe" `
  --host=127.0.0.1 --port=3306 --user=root --password=123 `
  --default-character-set=utf8mb4 --single-transaction --routines --triggers --events `
  --set-gtid-purged=OFF --result-file="$outFile" "gym-premium"
```

> [!WARNING]
> On Windows PowerShell, **never** use `> file.sql` with `2>&1` for `mysqldump`, as PowerShell writes UTF-16LE and injects stderr warnings into the SQL stream. Always use `--result-file="..."`.

---

## 2. Verifying Backup Integrity (Restore Test)

1. Create a temporary verification database:
   ```sql
   CREATE DATABASE IF NOT EXISTS `gym_premium_backup_verify`
     CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
2. Restore the dump using `cmd.exe /c` input redirection (clean UTF-8 stream):
   ```powershell
   cmd.exe /c "`"D:\Bala\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe`" --host=127.0.0.1 --port=3306 --user=root --password=123 --default-character-set=utf8mb4 gym_premium_backup_verify < `"$outFile`""
   ```
3. Compare table list, per-table row counts, and financial totals (`SUM(agreed_price)` on `memberships`, `SUM(amount)` on `payments` by status) against `gym-premium`.
4. Drop the temporary verification database after verification:
   ```sql
   DROP DATABASE `gym_premium_backup_verify`;
   ```

---

## 3. Phase 10A Baseline & Verification Record (2026-11-30)

- **Backup File:** `storage/backups/gym-premium-20261130_161533.sql` (114,784 bytes)
- **Tables Verified:** 16 / 16 matched (`0` row count mismatches, 579 total rows)
- **Financial Totals Verified:**
  - `memberships.agreed_price` sum: `489700.00` (96 records) — MATCH
  - `payments.amount` (`status = 'paid'`) sum: `133400.00` (46 records) — MATCH
  - `payments.amount` (`status = 'voided'`) sum: `84000.00` (29 records) — MATCH
  - `payment_reversals`: 29 records — MATCH

