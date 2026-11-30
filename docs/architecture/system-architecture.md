# GymFlow — System Architecture

> **Audit Scope:** Verified against repository state as of Phase 09 (`PHP 8.3.30`, `MySQL 8.4.3`, database `gym-premium`).

## 1. Architectural Pattern: Modular Monolith (Lightweight PHP MVC + Domain Services)
GymFlow is structured as a custom PSR-4 PHP 8.3 modular monolith (`App\` namespace mapped to `app/` via `composer.json`) without third-party framework bloat.

### Layer Responsibilities
1. **Front Controller & Bootstrap (`public/index.php`)**
   - Loads Composer autoloader and global helper functions (`app/helpers.php`).
   - Loads `.env` and `config/*.php` via `App\Services\Config::load()`.
   - Registers global error/exception/shutdown handlers via `App\Services\Logger::registerHandlers()`.
   - Configures timezone (`Asia/Kolkata` default) and starts hardened PHP session (`App\Services\Session::start()`).
   - Loads `routes/web.php` and dispatches via `App\Services\Router::dispatch()`.

2. **Routing & Middleware (`app/Services/Router.php`, `app/Middleware/`)**
   - Supports `GET` and `POST` routes, route groups with shared middleware, and `{param}` regex extraction.
   - Automatically prepends `CsrfMiddleware` to every non-`GET` route.
   - Middlewares: `AuthMiddleware`, `GuestMiddleware`, `RoleMiddleware`, `CsrfMiddleware`.

3. **Controllers (`app/Controllers/` — 18 Controllers)**
   - Extend `App\Controllers\Controller` (provides `view()`, `redirect()`, `back()`, `json()`).
   - **Verified Observation:** Controllers are mostly thin orchestrators, **except** `DashboardController`, `MemberController`, `PaymentController`, `ReportController`, and `AuditLogController`, which still contain inline SQL queries and aggregations instead of delegating to repositories or services.

4. **Domain Services (`app/Services/`)**
   - `BillingService`: Payment recording, receipt number generation, payment voiding (`payment_reversals`), balance queries.
   - `MembershipService`: Expiry calculation, plan assignment, smart renewal chaining, expiring/expired member queries, WhatsApp URL generation.
   - `TrainerService`: Trainer-member assignments, availability slots, conflict-checked session scheduling, progress records.
   - `PaymentRequestService`: Member offline payment request submission, atomic `FOR UPDATE` approval/rejection.
   - `TenantContext`: Session-backed `gym_id` resolution and ownership verification.
   - `Database`: Singleton PDO wrapper (`ATTR_ERRMODE => ERRMODE_EXCEPTION`, `ATTR_EMULATE_PREPARES => false`) with `transaction()` helper.
   - `Logger`: Daily rotating file logger (`app-`, `error-`, `security-YYYY-MM-DD.log`) with CRLF sanitization, recursive secret redaction, and retention cleanup.
   - `Session`, `Csrf`, `Config`.

5. **Models & Validators (`app/Models/`, `app/Validators/`)**
   - Only `Member.php` and `MembershipPlan.php` exist in `app/Models/`; other entities are queried directly in services/controllers.
   - `Validator.php` provides basic rule validation (`required`, `email`, `min`, `max`), while specialized validation (dates, enums, numeric bounds) is scattered across controllers and services.

6. **Presentation (`app/Views/`, `public/assets/`)**
   - Server-rendered PHP templates (`layouts/main.php`, `layouts/auth.php`), `partials/sidebar.php`, `partials/topbar.php`, and reusable `components/` (`metric_card`, `data_table`, `status_badge`, `alert`).
   - Bootstrap 5.3.3, Bootstrap Icons 1.11.3, and Chart.js 4.4.7 loaded via CDN, paired with `public/assets/css/app.css` and `public/assets/js/app.js`.

---

## 2. Dependency & Configuration Audit

| Item | Verified State | Audit Finding |
|---|---|---|
| `composer.json` | Requires `php >=8.3.0`, `phpunit/phpunit ^10.0` | **Gap (`ARCH-01`):** `README.md` and `rules.md` state PhpSpreadsheet is used for `.xlsx` import/export, but `phpoffice/phpspreadsheet` is **not** in `composer.json`. `ImportController` currently only parses `.csv` via `fgetcsv()`. |
| `Config::load()` | Reads `.env` and overwrites `$_ENV[$key]` (`app/Services/Config.php:36-37`) | **Gap (`ARCH-02`):** `.env` unconditionally overwrites existing process-level `$_ENV` variables, preventing CI/test runners from overriding `DB_NAME` via environment variables. |
| `app/Controllers/Controller.php` | Base controller helpers | **Gap (`ARCH-03`):** Role checks (`$userRole !== 'owner'`) are duplicated inline across `StaffController`, `SettingsController`, `ImportController`, `AuditLogController`, `ReportController`, and `PaymentReversalController` instead of a centralized Policy/Gate layer. |
| `app/Models/` | Only 2 models (`Member`, `MembershipPlan`) | **Gap (`ARCH-04`):** Missing dedicated repositories/models for `Membership`, `Payment`, `AuditLog`, `User`, and `Gym`, causing raw SQL duplication in `DashboardController` and `ReportController`. |

