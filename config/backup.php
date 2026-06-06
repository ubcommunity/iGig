<?php

return [

  /*
  |--------------------------------------------------------------------------
  | Automated backups
  |--------------------------------------------------------------------------
  |
  | The `backup:run` command dumps the database and archives upload paths into
  | a single gzipped tarball in the local staging directory, then (if a disk is
  | configured) copies it off-box. Off-box storage is the whole point — a local
  | copy does not survive losing the server.
  |
  */

  // Where archives are assembled/kept on the box (absolute path).
  'staging_path' => storage_path('app/backups'),

  // A configured filesystem disk to copy the archive to (e.g. 's3', 'r2').
  // Null = off-box upload is skipped (archive stays local only). Wire up the
  // disk in config/filesystems.php and set BACKUP_DISK when ready.
  'disk' => env('BACKUP_DISK'),

  // Folder within the remote disk to store archives under.
  'disk_path' => env('BACKUP_DISK_PATH', 'igig-backups'),

  // Delete local archives older than this many days (0 = never prune).
  'retention_days' => (int) env('BACKUP_RETENTION_DAYS', 14),

  // Directories (relative to the project root) to include in the archive.
  'paths' => [
    'storage/app',          // private PII uploads: CVs, ID docs, invoices
    'public/assets/file',   // public order/message/ticket attachments
  ],

  // mysqldump binary; override if it is not on PATH.
  'mysqldump_binary' => env('DB_DUMP_BINARY', 'mysqldump'),

];
