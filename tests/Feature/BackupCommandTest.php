<?php

namespace Tests\Feature;

use Symfony\Component\Process\ExecutableFinder;
use Tests\TestCase;

/**
 * Exercises the nightly backup command end-to-end against the local database.
 * Skipped where mysqldump/tar are unavailable (e.g. minimal CI images).
 */
class BackupCommandTest extends TestCase
{
    public function test_backup_creates_a_local_archive_and_reports_no_off_box_disk(): void
    {
        $finder = new ExecutableFinder();

        if (! $finder->find('mysqldump') || ! $finder->find('tar')) {
            $this->markTestSkipped('mysqldump/tar not available in this environment.');
        }

        $staging = storage_path('app/backups-test-'.uniqid());

        // Keep the archive minimal (DB dump only) and off-box disabled.
        config([
            'backup.staging_path' => $staging,
            'backup.disk' => null,
            'backup.paths' => [],
        ]);

        $this->artisan('backup:run')
            ->expectsOutputToContain('No off-box disk configured')
            ->assertSuccessful();

        $archives = glob($staging.'/igig-backup-*.tar.gz') ?: [];
        $this->assertNotEmpty($archives, 'Expected a local backup archive to be created.');

        // The transient .sql dump must not linger after archiving.
        $this->assertEmpty(glob($staging.'/db-*.sql') ?: []);

        array_map('unlink', glob($staging.'/*') ?: []);
        @rmdir($staging);
    }
}
