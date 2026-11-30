# GymFlow — Reusable Component Library (Stage C)

Located in `app/Views/components/` and `public/assets/css/app.css`:

| Component | Path | Props / Usage |
| :--- | :--- | :--- |
| **Metric Card** | `app/Views/components/metric_card.php` | `$label`, `$value`, `$subtext`, `$icon`, `$tone` (`primary`/`success`/`warning`/`danger`), optional `$href` |
| **Status Badge** | `app/Views/components/status_badge.php` | `$status` (`active`, `expiring`, `expired`, `upcoming`, `archived`, `paid`, `voided`, `pending`, `approved`, `rejected`, `locked`) |
| **Empty State** | `app/Views/components/empty_state.php` | `$icon`, `$title`, `$message`, optional `$actionLabel` + `$actionUrl` |
| **Pagination** | `app/Views/components/pagination.php` | `$currentPage`, `$totalPages`, `$baseUrl` |
| **Confirm Dialog** | `app/Views/components/confirm_dialog.php` | Reusable Bootstrap 5 confirmation modal for destructive/financial actions |
| **Buttons & Inputs** | `public/assets/css/app.css` | `.gf-btn`, `.gf-btn-primary`, `.gf-btn-outline`, `.gf-form-control`, `.gf-form-select`, `.gf-table` |

