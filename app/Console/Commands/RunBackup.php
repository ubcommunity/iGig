<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;

/**
 * Dumps the database and archives the upload directories into one gzipped
 * tarball, then copies it to the configured off-box disk (if any) and prunes
 * old local archives.
 *
 * Off-box upload is intentionally pluggable: set BACKUP_DISK to a configured
 * filesystem disk to ship archives off the server. Until then the archive is
 * kept locally and the command says so — it never silently no-ops.
 */
class RunBackup extends Command
{
    protected $signature = 'backup:run
        {--keep-local : Do not delete the local archive after a successful off-box upload}';

    protected $description = 'Back up the database + uploads to a local archive and (if configured) an off-box disk.';

    public function handle(): int
    {
        $staging = rtrim((string) config('backup.staging_path'), '/');

        if (! is_dir($staging) && ! @mkdir($staging, 0775, true)) {
            $this->error("Cannot create staging directory: {$staging}");

            return self::FAILURE;
        }

        $timestamp = now()->format('Ymd-His');
        $sqlPath = "{$staging}/db-{$timestamp}.sql";
        $archivePath = "{$staging}/igig-backup-{$timestamp}.tar.gz";

        try {
            $this->dumpDatabase($sqlPath);
            $this->buildArchive($sqlPath, $archivePath);
        } catch (\Throwable $e) {
            $this->error('Backup failed: '.$e->getMessage());
            @unlink($sqlPath);
            @unlink($archivePath);

            return self::FAILURE;
        } finally {
            @unlink($sqlPath); // the dump is now inside the archive
        }

        $this->info('Local archive: '.$archivePath.' ('.$this->humanSize(filesize($archivePath)).')');

        $this->uploadOffBox($archivePath);
        $this->pruneOldBackups($staging);

        return self::SUCCESS;
    }

    private function dumpDatabase(string $sqlPath): void
    {
        $db = config('database.connections.'.config('database.default'));
        $binary = (string) config('backup.mysqldump_binary', 'mysqldump');

        $command = sprintf(
            '%s --single-transaction --quick --skip-lock-tables --no-tablespaces '
                .'--host=%s --port=%s --user=%s %s > %s',
            $binary,
            escapeshellarg((string) ($db['host'] ?? '127.0.0.1')),
            escapeshellarg((string) ($db['port'] ?? '3306')),
            escapeshellarg((string) ($db['username'] ?? 'root')),
            escapeshellarg((string) ($db['database'] ?? '')),
            escapeshellarg($sqlPath)
        );

        // Pass the password via the environment, never on the command line.
        $result = Process::timeout(600)
            ->env(['MYSQL_PWD' => (string) ($db['password'] ?? '')])
            ->run($command);

        if (! $result->successful()) {
            throw new \RuntimeException('mysqldump failed: '.trim($result->errorOutput()));
        }
    }

    private function buildArchive(string $sqlPath, string $archivePath): void
    {
        $base = base_path();
        $args = [
            '-czf', $archivePath,
            '-C', dirname($sqlPath), basename($sqlPath),
        ];

        foreach ((array) config('backup.paths', []) as $relative) {
            if (is_dir($base.'/'.$relative) || is_file($base.'/'.$relative)) {
                array_push($args, '-C', $base, $relative);
            }
        }

        $result = Process::timeout(1800)->run(array_merge(['tar'], $args));

        if (! $result->successful() || ! is_file($archivePath)) {
            throw new \RuntimeException('tar failed: '.trim($result->errorOutput()));
        }
    }

    private function uploadOffBox(string $archivePath): void
    {
        $disk = config('backup.disk');

        if (empty($disk)) {
            $this->warn('No off-box disk configured (BACKUP_DISK is unset) — archive kept locally only.');

            return;
        }

        $remote = trim((string) config('backup.disk_path', 'igig-backups'), '/').'/'.basename($archivePath);

        Storage::disk($disk)->put($remote, file_get_contents($archivePath));
        $this->info("Uploaded to [{$disk}] {$remote}");

        if (! $this->option('keep-local')) {
            @unlink($archivePath);
            $this->line('Local archive removed after upload.');
        }
    }

    private function pruneOldBackups(string $staging): void
    {
        $days = (int) config('backup.retention_days', 14);

        if ($days <= 0) {
            return;
        }

        $cutoff = now()->subDays($days)->timestamp;
        $removed = 0;

        foreach (glob($staging.'/igig-backup-*.tar.gz') ?: [] as $file) {
            if (filemtime($file) < $cutoff) {
                @unlink($file);
                $removed++;
            }
        }

        if ($removed > 0) {
            $this->line("Pruned {$removed} local archive(s) older than {$days} day(s).");
        }
    }

    private function humanSize(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = $bytes > 0 ? (int) floor(log($bytes, 1024)) : 0;
        $i = min($i, count($units) - 1);

        return round($bytes / (1024 ** $i), 2).' '.$units[$i];
    }
}
