CREATE TABLE IF NOT EXISTS scheduled_jobs (
 job_key VARCHAR(100) PRIMARY KEY,display_name VARCHAR(190) NOT NULL,interval_seconds INT UNSIGNED NOT NULL DEFAULT 300,is_enabled TINYINT(1) NOT NULL DEFAULT 1,allow_pseudo_cron TINYINT(1) NOT NULL DEFAULT 1,next_run_at DATETIME NULL,last_started_at DATETIME NULL,last_completed_at DATETIME NULL,last_success_at DATETIME NULL,last_result TEXT NULL,consecutive_failures INT UNSIGNED NOT NULL DEFAULT 0,lease_token CHAR(32) NULL,lease_expires_at DATETIME NULL,updated_at DATETIME NOT NULL,
 INDEX scheduled_jobs_due_idx(is_enabled,allow_pseudo_cron,next_run_at),INDEX scheduled_jobs_lease_idx(lease_expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS scheduled_job_runs (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,job_key VARCHAR(100) NOT NULL,trigger_source VARCHAR(30) NOT NULL,started_by BIGINT UNSIGNED NULL,started_at DATETIME NOT NULL,completed_at DATETIME NULL,status VARCHAR(30) NOT NULL DEFAULT 'running',result_summary VARCHAR(1000) NULL,result_data TEXT NULL,runtime_ms INT UNSIGNED NULL,
 CONSTRAINT scheduled_run_job_fk FOREIGN KEY(job_key) REFERENCES scheduled_jobs(job_key) ON DELETE CASCADE,CONSTRAINT scheduled_run_user_fk FOREIGN KEY(started_by) REFERENCES users(id) ON DELETE SET NULL,
 INDEX scheduled_runs_job_idx(job_key,started_at),INDEX scheduled_runs_status_idx(status,started_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO scheduled_jobs(job_key,display_name,interval_seconds,is_enabled,allow_pseudo_cron,next_run_at,updated_at) VALUES('pager_audio_scan','Pager Audio folder scan',300,1,1,NOW(),NOW()) ON DUPLICATE KEY UPDATE display_name=VALUES(display_name),updated_at=NOW();
INSERT INTO app_settings(setting_key,setting_value,updated_by,updated_at) VALUES('scheduler.pseudo_cron_enabled','0',NULL,NOW()) ON DUPLICATE KEY UPDATE setting_key=VALUES(setting_key);
INSERT INTO app_settings(setting_key,setting_value,updated_by,updated_at) VALUES('scheduler.check_interval_seconds','60',NULL,NOW()) ON DUPLICATE KEY UPDATE setting_key=VALUES(setting_key);
INSERT IGNORE INTO permissions(name,slug,description) VALUES('Manage scheduled jobs','scheduler.manage','Configure pseudo-cron and run approved background jobs');
INSERT IGNORE INTO role_permissions(role_id,permission_id) SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug='scheduler.manage' WHERE r.slug='system-admin';
