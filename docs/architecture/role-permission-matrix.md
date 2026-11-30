# GymFlow — Role & Permission Matrix

> **Verified against `routes/web.php`, `app/Middleware/RoleMiddleware.php`, and individual controllers.**

## 1. Roles vs. Workspaces

| Role | DB Representation | Primary Workspace | Login Redirect |
|---|---|---|---|
| **SupremeLeader** | `users.is_supreme_leader = 1` | `/admin/system` | `/admin/system` |
| **Owner** | `gym_users.role = 'owner'` | `/dashboard` (Operational) | `/dashboard` |
| **Staff** | `gym_users.role = 'staff'` | `/dashboard` (Operational) | `/dashboard` |
| **Trainer** | `gym_users.role = 'trainer'` | `/trainer/dashboard` | `/trainer/dashboard` |
| **Member** | `gym_users.role = 'member'` (+ `members.user_id`) | `/portal/dashboard` | `/portal/dashboard` |

---

## 2. Current vs. Recommended Permission Matrix

| Capability / Route Group | SupremeLeader | Owner | Staff (Current) | Staff (Recommended) | Trainer | Member |
|---|---|---|---|---|---|---|
| System Console / Logs / Provision Owner (`/admin/*`) | Full | ❌ | ❌ | ❌ | ❌ | ❌ |
| Support Mode (`/admin/support/{id}`) | Full Read+Write (`SEC-01`) | ❌ | ❌ | ❌ | ❌ | ❌ |
| Operational Dashboard (`/dashboard`) | Support Mode | Full | Full | Allowed (Collections view) | ❌ | ❌ |
| Members CRUD & Archive (`/members/*`) | Support Mode | Full | Full | Allowed | Assigned Read (`trainer/members/*`) | Own Profile (`portal/profile`) |
| Portal Account Provisioning (`/members/{id}/create-portal-account`) | Support Mode | Full | Full | Optional / Owner-only | ❌ | ❌ |
| Plans & Renewals (`/plans/*`, `/renewals`) | Support Mode | Full | Full | View Plans / Renew | ❌ | View Own |
| Record Payments & Receipts (`/payments`, `/payments/create`) | Support Mode | Full | Full | Allowed | ❌ | Own Receipts (`/portal/receipts/{id}`) |
| Void/Reverse Payments (`/payments/{id}/void`) | Blocked (`$userRole !== 'owner'`) | Full | Blocked (`PaymentReversalController:22`) | No by default | ❌ | ❌ |
| Offline Payment Requests (`/payment-requests/*`) | Support Mode | Full | Full (`PaymentRequestController`) | Optional permission | ❌ | Submit Own (`/portal/payments/request`) |
| Trainer Assignments (`/trainers/*`) | Support Mode | Full | Full | Optional permission | ❌ | ❌ |
| Trainer Workspace (`/trainer/*`) | ❌ | ❌ | ❌ | ❌ | Own Trainees/Sessions | View Own Sessions & Progress |
| Reports & CSV Exports (`/reports/*`) | Support Mode | Full | Full (`ReportController:18`) | Restricted | ❌ | ❌ |
| Batch CSV Import (`/imports/*`) | Blocked (`ImportController:17`) | Full | Blocked (`ImportController:17`) | No / Owner-only | ❌ | ❌ |
| Staff Management (`/staff/*`) | View only (`store`/`toggle` blocked) | Full | View only (`StaffController:46,121`) | No | ❌ | ❌ |
| Audit Logs (`/audit-logs`) | Blocked (`AuditLogController:18`) | Full | Blocked (`AuditLogController:18`) | No | ❌ | ❌ |
| Gym Settings (`/settings`) | Blocked (`SettingsController:19`) | Full | Blocked (`SettingsController:19`) | No | ❌ | ❌ |

---

## 3. Verified Authorization Inconsistencies
1. **Support Mode Write Access (`SEC-01`):** `RoleMiddleware.php:35` grants `Session::get('support_mode') === true` full access to all `['owner', 'staff']` routes—including `POST` mutations on members, plans, payments, renewals, and payment-request approvals—while inline `$userRole !== 'owner'` checks in `SettingsController`, `ImportController`, `AuditLogController`, `StaffController`, and `PaymentReversalController` inconsistently block it.
2. **Dead `'manager'` Role (`SEC-02`):** `PaymentReversalController.php:22` checks `['owner', 'manager']`, though `'manager'` is not in `gym_users.role` ENUM.
3. **UI vs. Route Mismatch (`UI-01`):** `app/Views/partials/sidebar.php` displays Owner-only links (`Staff`, `Audit Logs`, `Settings`, `Imports`) to `staff` users, who then hit errors/redirects when clicking them.

