# GymFlow — Production Deployment & Security Checklist (Phase 16)

1. **Environment Configuration (`.env`):**
   - Set `APP_ENV=production` and `APP_DEBUG=false`.
   - Generate a strong random `CSRF_SECRET` (32+ bytes).
   - Ensure `.env` and `.env.testing` are excluded from version control and never web-accessible.
2. **Database & Migrations:**
   - Run `php bin/backup.php` before any deployment.
   - Run `php bin/migrate.php verify` and `php bin/migrate.php up`.
3. **Storage & File Permissions:**
   - Verify `storage/logs/`, `storage/backups/`, and `storage/uploads/members/` exist outside `public/`.
   - Member photos are served only through authenticated `GET /members/{id}/photo` with `X-Content-Type-Options: nosniff`.
4. **Scheduled Maintenance:**
   - Schedule daily `php bin/backup.php --prune=14` via Windows Task Scheduler / cron.
   - Verify `Logger::cleanOldLogs()` retention policy (30 days).

