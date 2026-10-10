CREATE TABLE IF NOT EXISTS core_backups (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 organization_id BIGINT UNSIGNED NULL,
 scope VARCHAR(20) NOT NULL,
 file_token CHAR(32) NOT NULL UNIQUE,
 byte_size BIGINT UNSIGNED NOT NULL,
 sha256 CHAR(64) NOT NULL,
 summary_json MEDIUMTEXT NOT NULL,
 created_by BIGINT UNSIGNED NULL,
 created_at DATETIME NOT NULL,
 CONSTRAINT core_backup_org_fk FOREIGN KEY(organization_id) REFERENCES organizations(id) ON DELETE CASCADE,
 CONSTRAINT core_backup_user_fk FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE SET NULL,
 INDEX core_backup_scope_idx(scope,organization_id,created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO scheduled_jobs(job_key,display_name,interval_seconds,is_enabled,allow_pseudo_cron,next_run_at,updated_at)
VALUES('core_weekly_backup','Weekly site and agency backups',3600,0,0,NULL,NOW())
ON DUPLICATE KEY UPDATE display_name=VALUES(display_name);
INSERT IGNORE INTO permissions(name,slug,description) VALUES('Download agency recovery data','backups.manage_agency','Create and download all owned agency records, including restricted records; excludes security secrets and other agencies data');
INSERT IGNORE INTO role_permissions(role_id,permission_id) SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug='backups.manage_agency' WHERE r.slug IN ('agency-admin','system-admin');
