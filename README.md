# G7 Gym OS

> **Single-gym white-label management platform with instant Basic Plan and Advance Plan control from one unified codebase.**

---

## Plans & Pricing

| Feature | Basic Plan (`₹15,000` one-time) | Advance Plan (`₹30,000` one-time) |
|---|---|---|
| **Gym Scope** | 1 gym / single branch | Multi-branch (2+ branches, configurable limit) |
| **Owner Dashboard** | 5 KPIs, Revenue Overview, Quick Actions, Alerts | Central All-Branches + Branch filter, Branch Revenue, Trainers Overview |
| **Attendance** | Manual Check-In & Check-Out (duplicate-safe) | QR Check-In / Check-Out + Manual fallback |
| **Branch Management** | Single location only | Branches CRUD, branch-wise KPIs, branch filter |
| **Trainer Management** | Attendance-first trainer access | Trainer hub, trainee assignments, availability, sessions & progress |
| **Finance & Reports** | Collections, Pending Dues & CSV Export | Monthly / Yearly summaries, Branch-wise revenue & CSV Exports |
| **Super Admin Control** | Instant Basic ↔ Advance toggle & Support Mode | Instant Basic ↔ Advance toggle, branch limits & Support Mode |

---

## User Roles & Access

1. **Super Admin (`SupremeLeader`)**
   - Single-gym system health (`PHP`, `MySQL`, disk & log storage) and daily rotating security/app logs (`storage/logs/`).
   - **Basic ↔ Advance Plan** switcher (`Select Plan` modal) with audit logging.
   - Owner account provisioning and audited read-only **Support Mode**.
2. **Owner**
   - **Basic:** Full single-gym control over members, membership plans, payments, renewals, payment requests, manual attendance, reports, staff, imports, audit logs, and settings.
   - **Advance:** All Basic features plus **Branches**, **QR Attendance**, **Trainer Assignments**, **Branch Manager** delegation, and **Multi-Branch Finance Reports**.
3. **Staff / Branch Manager**
   - **Staff (Basic & Advance):** Front-desk member onboarding, renewals, payment recording, payment request review, and attendance.
   - **Branch Manager (Advance):** Scoped strictly to their assigned branch for members, payments, renewals, QR/manual attendance, and branch reports.
4. **Trainer**
   - **Basic:** Simplified attendance-first workspace (Check-In / Check-Out and member validity status only — zero financial/revenue access).
   - **Advance:** Assigned trainee roster, weekly availability & exceptions, conflict-checked session calendar, QR/manual attendance, and progress tracking.
5. **Member (Self-Service Portal)**
   - Live membership status, expiry dates, dues balance, printable receipts, offline payment request submission, Razorpay online payment, and scheduled training sessions.

---

## Core Features

- **White-Label Single-Gym Config:** Edit [config/companyInfoDetails.php](config/companyInfoDetails.php) to rebrand `brand_name`, `brand_short`, `logo_path`, `gym_name`, `owner_name`, `domain_url`, `gym_id`, and backup/log prefixes for any client deployment.
- **Member Management:** Auto-generated member IDs & unique QR tokens, status badges (`Active`, `Expiring Soon`, `Expired`), search/filters, and bulk CSV import.
- **Billing & Financial Integrity:** `DECIMAL(12,2)` precision, multi-method payments (`Cash`, `UPI`, `Card`, `Bank Transfer`, `Razorpay`), partial dues tracking, printable receipts, and audited payment reversals.
- **Renewals & Reminders:** Automated expiry tracking (7-day / 30-day windows), 1-click WhatsApp reminders, and email reminder jobs.
- **Attendance & Daily Closing:** Duplicate-safe Check-In / Check-Out (Manual on Basic, QR + Manual on Advance) and daily collection reconciliation.
- **Security:** PDO prepared statements, CSRF protection on all state-changing routes, rate-limited login with lockout, and immutable `audit_logs`.

---

## Quick Start & Deployment

### Local (Laragon: PHP 8.3+ / MySQL 8.4+)
```bash
composer install
cp .env.example .env
php database/migrate.php
php bin/migrate.php up
```
Or import [database/demo.sql](database/demo.sql) into `gym-premium` for pre-seeded Basic (`Gold Fitness Gym`) and Advance (`A2D gym`) demo data.

### Production (`gym.g7digitalx.com`)
- Production environment variables are loaded automatically from `.env.production` for non-local hosts (`DB_HOST=127.0.0.1`, `DB_NAME=u697833284_gym`).
- After uploading files, run `php bin/migrate.php up` (or import [database/demo.sql](database/demo.sql)) on the server database.

### Verification
```bash
php bin/migrate.php status
php bin/migrate.php verify
```
