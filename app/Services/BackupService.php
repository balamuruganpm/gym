<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Monthly Database Backup & Dynamic Owner Email Delivery Service.
 */
final class BackupService
{
    public static function getMonthlyDir(): string
    {
        $rel = (string) company_info('monthly_backup_dir', 'storage/backups/monthly');
        $dir = dirname(__DIR__, 2) . '/' . trim($rel, '/\\');
        if (!is_dir($dir)) {
            @mkdir($dir, 0750, true);
        }
        return $dir;
    }

    public static function resolveOwnerEmails(?int $gymId = null): array
    {
        $override = (string) company_info('mail_backup_send', 'dynamic');
        if ($override !== '' && $override !== 'dynamic' && filter_var($override, FILTER_VALIDATE_EMAIL)) {
            return [$override];
        }

        $sql = "
            SELECT DISTINCT u.`email`, u.`name`
            FROM `gym_users` gu
            INNER JOIN `users` u ON u.`id` = gu.`user_id`
            WHERE gu.`role` = 'owner' AND gu.`is_active` = 1 AND u.`status` = 'active'
        ";
        $params = [];
        if ($gymId && $gymId > 0) {
            $sql .= " AND gu.`gym_id` = :g";
            $params[':g'] = $gymId;
        }
        $rows = Database::fetchAll($sql, $params);
        return array_values(array_filter(array_column($rows, 'email')));
    }

    /**
     * Create the monthly SQL backup in `storage/backups/monthly/` and email the Owner.
     */
    public static function runMonthlyBackup(bool $force = false, ?int $gymId = null): array
    {
        $dir = self::getMonthlyDir();
        $prefix = preg_replace('/[^a-z0-9_-]/i', '', (string) company_info('backup_prefix', 'gym-premium'));
        $monthTag = date('Y-m');
        $fileName = "{$prefix}-{$monthTag}.sql";
        $outFile = $dir . '/' . $fileName;

        if (!$force && is_file($outFile) && filesize($outFile) > 0) {
            return [
                'status' => 'already_exists',
                'file' => $outFile,
                'filename' => $fileName,
                'size' => filesize($outFile),
                'emailed_to' => [],
            ];
        }

        $db = Config::get('database');
        $mysqldump = 'D:\\Bala\\laragon\\bin\\mysql\\mysql-8.4.3-winx64\\bin\\mysqldump.exe';
        if (!is_file($mysqldump)) {
            $mysqldump = 'mysqldump';
        }

        $cmd = sprintf(
            '"%s" --host=%s --port=%d --user=%s --password=%s --default-character-set=utf8mb4 --single-transaction --routines --triggers --set-gtid-purged=OFF --result-file="%s" "%s"',
            $mysqldump,
            $db['host'],
            (int) $db['port'],
            $db['username'],
            $db['password'],
            $outFile,
            $db['database']
        );

        $exitCode = 0;
        $output = [];
        @exec($cmd . ' 2>&1', $output, $exitCode);

        // Pure-PHP PDO fallback if mysqldump binary is unavailable
        if ($exitCode !== 0 || !is_file($outFile) || filesize($outFile) === 0) {
            self::exportViaPdo($outFile);
        }

        $size = is_file($outFile) ? (int) filesize($outFile) : 0;
        $ownerEmails = self::resolveOwnerEmails($gymId ?: ((int) company_info('gym_id') ?: null));
        $emailed = [];

        foreach ($ownerEmails as $email) {
            $sent = self::sendBackupEmail($email, $fileName, $outFile, $size);
            $emailed[] = ['email' => $email, 'sent' => $sent];
        }

        Logger::info('Monthly database backup completed', [
            'file' => $fileName,
            'size_bytes' => $size,
            'emailed_to' => $emailed,
        ]);

        return [
            'status' => 'created',
            'file' => $outFile,
            'filename' => $fileName,
            'size' => $size,
            'emailed_to' => $emailed,
        ];
    }

    public static function listMonthlyBackups(): array
    {
        $dir = self::getMonthlyDir();
        $files = glob($dir . '/*.sql') ?: [];
        usort($files, static fn(string $a, string $b): int => filemtime($b) <=> filemtime($a));

        return array_map(static function (string $f): array {
            return [
                'filename' => basename($f),
                'path' => $f,
                'size_kb' => round((filesize($f) ?: 0) / 1024, 2),
                'modified_at' => date('Y-m-d H:i:s', filemtime($f) ?: time()),
            ];
        }, $files);
    }

    private static function sendBackupEmail(string $to, string $filename, string $filePath, int $size): bool
    {
        $brandName = (string) company_info('brand_name', 'G7 Gym OS');
        $gymName = (string) company_info('gym_name', 'Gym');
        $subject = "[{$brandName}] Monthly Database Backup — " . date('F Y');
        $sizeKb = round($size / 1024, 2);

        $boundary = md5(uniqid((string) time(), true));
        $fromEmail = (string) company_info('support_email', 'noreply@g7digitalx.com');
        $headers = "From: {$brandName} <{$fromEmail}>\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: multipart/mixed; boundary=\"{$boundary}\"\r\n";

        $bodyText = "Hello Owner,\r\n\r\nYour monthly database backup for {$gymName} has been generated.\r\n"
            . "File: {$filename}\r\nSize: {$sizeKb} KB\r\nDate: " . date('Y-m-d H:i:s') . "\r\n\r\nRegards,\r\n{$brandName}";

        $message = "--{$boundary}\r\n"
            . "Content-Type: text/plain; charset=\"utf-8\"\r\n"
            . "Content-Transfer-Encoding: 7bit\r\n\r\n"
            . $bodyText . "\r\n\r\n";

        if (is_file($filePath) && $size > 0 && $size <= 10 * 1024 * 1024) {
            $content = chunk_split(base64_encode((string) file_get_contents($filePath)));
            $message .= "--{$boundary}\r\n"
                . "Content-Type: application/sql; name=\"{$filename}\"\r\n"
                . "Content-Transfer-Encoding: base64\r\n"
                . "Content-Disposition: attachment; filename=\"{$filename}\"\r\n\r\n"
                . $content . "\r\n\r\n";
        }
        $message .= "--{$boundary}--";

        $ok = @mail($to, $subject, $message, $headers);
        Logger::info('Monthly backup email dispatch attempt', [
            'to' => $to,
            'file' => $filename,
            'mail_result' => $ok ? 'sent' : 'queued_or_local_no_smtp',
        ]);
        return $ok;
    }

    private static function exportViaPdo(string $outFile): void
    {
        $pdo = Database::getConnection();
        $sql = "-- G7 Gym OS PDO Backup (" . date('Y-m-d H:i:s') . ")\nSET FOREIGN_KEY_CHECKS=0;\n\n";
        $tables = $pdo->query("SHOW TABLES")->fetchAll(\PDO::FETCH_COLUMN);
        foreach ($tables as $table) {
            $create = $pdo->query("SHOW CREATE TABLE `{$table}`")->fetch(\PDO::FETCH_ASSOC);
            $sql .= "DROP TABLE IF EXISTS `{$table}`;\n" . ($create['Create Table'] ?? '') . ";\n\n";
            $rows = $pdo->query("SELECT * FROM `{$table}`")->fetchAll(\PDO::FETCH_ASSOC);
            foreach ($rows as $row) {
                $cols = array_map(fn($c) => "`{$c}`", array_keys($row));
                $vals = array_map(fn($v) => $v === null ? 'NULL' : $pdo->quote((string) $v), array_values($row));
                $sql .= "INSERT INTO `{$table}` (" . implode(',', $cols) . ") VALUES (" . implode(',', $vals) . ");\n";
            }
            $sql .= "\n";
        }
        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";
        @file_put_contents($outFile, $sql, LOCK_EX);
    }
}
