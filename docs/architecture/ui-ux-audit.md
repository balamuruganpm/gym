# GymFlow — UI & UX Audit

> **Audited Files:** `app/Views/layouts/main.php`, `app/Views/partials/sidebar.php`, `public/assets/css/app.css`, `app/Views/components/*`, `app/Views/members/*`, `app/Views/payments/*`, `app/Views/portal/dashboard.php`.

## 1. Strengths Observed
- **Clean Light SaaS Palette:** Consistent white/pearl surfaces (`#f8fafc` / `#ffffff`) with electric blue primary actions and Bootstrap 5.3 grid responsiveness.
- **Role-Specific Sidebars:** `sidebar.php` cleanly branches navigation for SupremeLeader, Trainer, Member, and Owner/Staff.
- **Reusable Components:** `metric_card.php`, `data_table.php`, `status_badge.php`, and `alert.php` standardize KPIs, badges, and toast alerts.

---

## 2. UI/UX & Design-System Findings

| ID | Severity | Location | Finding | Recommended Fix |
|---|---|---|---|---|
| **UI-01** | **Medium** | `app/Views/partials/sidebar.php:121-255` | **Staff sees Owner-only menu items:** Staff users see `Imports`, `Staff`, `Audit Logs`, and `Settings` in the sidebar, but clicking them triggers a redirect/403 error. | Hide/disable Owner-only items using centralized permission checks (`can('manage_staff')`, etc.). |
| **UI-02** | **Medium** | `public/assets/css/app.css:124,216,258` & `app/Views/*` | **Single-sided borders violate `GEMINI.md`:** `app.css` uses `border-right` (sidebar), `border-top` (sidebar footer), and `border-bottom` (topbar), and multiple views use Bootstrap `border-bottom` / `border-top` on list rows, card headers, and modal headers/footers. | Replace decorative/single-sided borders with spacing, subtle surface contrast, or unified all-around borders (`border: 1px solid rgba(0,0,0,0.07)`). |
| **UI-03** | **Low** | `app/Views/partials/sidebar.php:108-135` & `routes/web.php:91-106` | **Member Portal sidebar links redirect:** `/portal/membership`, `/portal/payments`, `/portal/schedule`, and `/portal/payment-request` all 302-redirect to `/portal/dashboard#...-section`, so active-route highlighting always falls back to `Member Home`. | Use direct `#...-section` anchors on `/portal/dashboard` or dedicated sub-views with client-side active state. |
| **UI-04** | **Low** | `app/Views/dashboard/index.php` (via `DashboardController.php:94`) | **Terminology:** Dashboard chart/report labels mix "Collections" and "Revenue". | Standardize on "Collections" for cash-received metrics. |
| **UI-05** | **Low** | `app/Views/layouts/main.php:8,10,36-37` | **CDN-only assets:** Bootstrap CSS/JS, Bootstrap Icons, and Chart.js are loaded exclusively from `cdn.jsdelivr.net`, which breaks offline/LAN-only gym deployments. | Bundle local fallback assets under `public/assets/vendor/` during Phase 14/16. |

