# G7 Gym OS

> **Single-gym white-label management platform with instant Basic Plan and Advance Plan control from one unified codebase.**

---

## Plans & Pricing

| Feature | Basic Plan (`₹15,000` one-time) | Advance Plan (`₹30,000` one-time) |
|---|---|---|
| **Gym Scope** | 1 gym / single branch | Multi-branch (2+ branches, configurable limit) |
| **Owner Dashboard** | KPIs, Revenue Overview, Quick Actions, Alerts | Central All-Branches + Branch filter, Branch Revenue, Entrance QR Download |
| **Attendance** | Manual Check-In & Check-Out + Member/Trainer Self Check-In | Printable Gym Entrance QR (`/qr-checkin`), Member QR Scan & Manual fallback |
| **Branch Management** | Single location only | Branches CRUD, branch-wise KPIs, branch filter |
| **Trainer Management** | Self Check-In/Out & attendance-first access (`can_register_members` toggle) | Trainer hub, trainee assignments, availability, sessions, progress & attendance log |
| **Automation** | In-app expiry & payment alerts | Automated Email & WhatsApp reminders (`/automation`) |
| **Finance & Reports** | Collections, Pending Dues & CSV Export | Monthly / Yearly summaries, Branch-wise revenue & CSV Exports |
| **SupremeLeader Control** | Instant Basic ↔ Advance toggle, Support Mode & DB Inspector | Instant Basic ↔ Advance toggle, branch limits, Support Mode & DB Inspector |

---

## User Roles & Access

1. **SupremeLeader (`supreme_leader`)**
   - Single-gym system health (`PHP`, `MySQL`, disk & log storage), daily security/app logs (`storage/logs/`), and user login/logout activity logs.
   - **Database Tables Inspector (`/admin/database`):** Browse all tables, row counts, and latest records (with sensitive hashes masked) directly from the console.
   - **Basic ↔ Advance Plan** switcher, **Monthly Backup & Email Owner**, Owner provisioning, and audited read-only **Support Mode**.
2. **Owner (`owner`)**
   - **Basic:** Full single-gym control over members, membership plans, payments, renewals, payment requests, manual attendance (member & trainer logs), reports, staff/trainers, imports, audit logs, and settings.
   - **Advance:** All Basic features plus **Branches**, **Downloadable/Printable Gym Entrance QR**, **QR Attendance**, **Trainer Assignments**, **Email & WhatsApp Automation**, **Branch Manager** delegation, and **Multi-Branch Finance Reports**.
3. **Branch Manager / Staff (`branch_manager`, `staff`)**
   - **Staff:** Front-desk member onboarding, renewals, payment recording, payment request review, and attendance.
   - **Branch Manager (Advance):** Scoped strictly to their assigned branch for members, payments, renewals, QR/manual attendance, and branch reports.
4. **Trainer (`trainer`)**
   - **Basic:** Simplified attendance-first workspace with large **Check-In / Check-Out** buttons, member validity status, and optional member registration (`can_register_members`). Zero financial/revenue access.
   - **Advance:** All Basic trainer tools plus **Entrance QR Check-In/Out**, assigned trainee roster, weekly availability, session calendar, and workout progress tracking.
5. **Member (`member` — Self-Service Portal)**
   - Split feature navigation:
     - **Member Home (`/portal/dashboard`):** Plan KPIs, Today's Attendance with large **Check-In / Check-Out** buttons, and quick links.
     - **Pass & Benefits (`/portal/membership`):** Active pass details and membership history.
     - **Receipts & Dues (`/portal/payments`):** Dues balance and printable official receipts (`/portal/receipts/{id}`).
     - **Training Sessions (`/portal/schedule`):** Assigned trainer, upcoming sessions, and workout progress.
     - **Submit Payment (`/portal/payment-request`):** **Pay Online** (Razorpay / UPI) and **Submit Offline Payment Proof** (Cash / UPI / Bank Transfer).

---

## Demo Accounts

- **SupremeLeader:** `balaedsty@gmail.com` / `GowthamBala123@`
- **Owner (1):** `owner@g7gym.test` / `Owner@1234`
- **Trainers (3):** `trainer1@g7gym.test` (Add ON), `trainer2@g7gym.test` (Add ON), `trainer3@g7gym.test` (View Only) — password `Trainer@1234`
- **Members (10):** `member1@g7gym.test` .. `member10@g7gym.test` — password `Member@1234` (mixed Active, Expiring Soon, Expired, Paid & Partial Dues across 2 branches)

---

## Core Features

- **White-Label Single-Gym Config:** Edit [config/companyInfoDetails.php](config/companyInfoDetails.php) to rebrand `brand_name`, `brand_short`, `logo_path`, `gym_name`, `owner_name`, `domain_url`, `gym_id`, and backup/log prefixes for any client deployment.
- **Entrance QR Check-In / Check-Out (`/qr-checkin`):** Unique gym/branch entrance QR downloadable from Owner Dashboard & Attendance. Scanning with an active session toggles Check-In / Check-Out for Members and Trainers; scanning while logged out redirects to `/login` and auto-checks-in upon sign-in (Advance Plan).
- **Billing & Financial Integrity:** `DECIMAL(12,2)` precision, multi-method payments (`Cash`, `UPI`, `Card`, `Bank Transfer`, `Razorpay`), partial dues tracking, printable receipts, and audited payment reversals.
- **Security:** PDO prepared statements (`ATTR_EMULATE_PREPARES => false`), CSRF protection (`_csrf_token`) on all state-changing routes, rate-limited login with lockout, CSP headers, and immutable `audit_logs`.

---

## Quick Start & Deployment

### Local (Laragon: PHP 8.3+ / MySQL 8.4+)
```bash
composer install
cp .env.example .env
php bin/migrate.php up
```
Or import [database/demo.sql](database/demo.sql) into `gym-premium` for pre-seeded demo data.

### Production (`gym.g7digitalx.com`)
- Production environment variables are loaded automatically from `.env.production` for non-local hosts.
- After uploading files, run `php bin/migrate.php up` (or import [database/demo.sql](database/demo.sql)) on the server database.

### Verification
```bash
php bin/migrate.php status
php bin/migrate.php verify
```
