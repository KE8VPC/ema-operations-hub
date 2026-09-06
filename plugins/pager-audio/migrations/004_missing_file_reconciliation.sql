ALTER TABLE pager_audio_settings
 ADD COLUMN reconcile_limit INT UNSIGNED NOT NULL DEFAULT 500 AFTER retention_limit,
 ADD COLUMN reconcile_cursor_id BIGINT UNSIGNED NOT NULL DEFAULT 0 AFTER reconcile_limit,
 ADD COLUMN last_reconcile_completed_at DATETIME NULL AFTER last_purge_result,
 ADD COLUMN last_reconcile_result TEXT NULL AFTER last_reconcile_completed_at;

INSERT INTO scheduled_jobs(job_key,display_name,interval_seconds,is_enabled,allow_pseudo_cron,next_run_at,updated_at)
VALUES('pager_audio_reconcile','Pager Audio missing-file reconciliation',86400,1,0,DATE_ADD(NOW(),INTERVAL 1 DAY),NOW())
ON DUPLICATE KEY UPDATE display_name=VALUES(display_name),updated_at=NOW();
