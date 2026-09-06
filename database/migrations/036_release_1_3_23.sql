INSERT IGNORE INTO changelog_releases(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES('1.3.23','Pager Audio Missing-File Reconciliation','Adds controlled detection of imported Pager Audio recordings that are no longer present in the configured source folder.','ready_for_testing',NULL,
'Manual, scheduled-job, pseudo-cron, and command-line missing-file reconciliation\nBounded cursor-based batches for large recording catalogs\nMissing status and unavailable-audio display for affected records',
'Automatically removes stale incident links while preserving incidents, Pager Audio metadata, and audit history\nConfigurable batch limit, automatic interval, and visitor-triggered pseudo-cron option',
'Prevents incident pages from retaining links to missing source MP3 files\nRejects unreadable source folders before processing to prevent false missing-file results',
'Reconciliation requires Pager Audio management permission for manual execution, uses the shared maintenance lock, validates source filenames, rejects symbolic links, and records each missing-file decision in the audit log.',0,0,NOW(),NOW());
