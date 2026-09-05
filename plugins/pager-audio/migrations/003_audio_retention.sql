ALTER TABLE pager_audio_settings
 ADD COLUMN retention_policy VARCHAR(40) NOT NULL DEFAULT 'disabled' AFTER scan_limit,
 ADD COLUMN retention_days INT UNSIGNED NOT NULL DEFAULT 90 AFTER retention_policy,
 ADD COLUMN retention_limit INT UNSIGNED NOT NULL DEFAULT 100 AFTER retention_days,
 ADD COLUMN last_purge_completed_at DATETIME NULL AFTER last_scan_result,
 ADD COLUMN last_purge_result TEXT NULL AFTER last_purge_completed_at;

ALTER TABLE pager_audio_files
 ADD COLUMN source_deleted_at DATETIME NULL AFTER processed_at,
 ADD COLUMN source_delete_reason VARCHAR(500) NULL AFTER source_deleted_at,
 ADD INDEX pager_audio_retention_idx(source_deleted_at,file_modified_at,incident_id);

INSERT INTO scheduled_jobs(job_key,display_name,interval_seconds,is_enabled,allow_pseudo_cron,next_run_at,updated_at)
VALUES('pager_audio_purge','Pager Audio retention purge',86400,1,1,DATE_ADD(NOW(),INTERVAL 1 DAY),NOW())
ON DUPLICATE KEY UPDATE display_name=VALUES(display_name),updated_at=NOW();
