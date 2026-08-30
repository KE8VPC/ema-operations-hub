CREATE TABLE IF NOT EXISTS pager_audio_settings (
 id TINYINT UNSIGNED PRIMARY KEY,
 enabled TINYINT(1) NOT NULL DEFAULT 0,
 audio_path VARCHAR(1000) NOT NULL DEFAULT '',
 minimum_file_age_seconds INT UNSIGNED NOT NULL DEFAULT 60,
 scan_limit INT UNSIGNED NOT NULL DEFAULT 100,
 service_user_id BIGINT UNSIGNED NULL,
 last_scan_started_at DATETIME NULL,
 last_scan_completed_at DATETIME NULL,
 last_scan_result TEXT NULL,
 updated_by BIGINT UNSIGNED NULL,
 updated_at DATETIME NOT NULL,
 CONSTRAINT pager_audio_service_user_fk FOREIGN KEY(service_user_id) REFERENCES users(id) ON DELETE SET NULL,
 CONSTRAINT pager_audio_settings_user_fk FOREIGN KEY(updated_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS pager_audio_files (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 file_name VARCHAR(255) NOT NULL,
 source_fingerprint CHAR(64) NOT NULL,
 content_sha256 CHAR(64) NULL,
 file_size BIGINT UNSIGNED NOT NULL,
 file_modified_at DATETIME NOT NULL,
 agency_key VARCHAR(190) NULL,
 paged_at DATETIME NULL,
 pager_rule_id BIGINT UNSIGNED NULL,
 organization_id BIGINT UNSIGNED NULL,
 ignore_schedule_id BIGINT UNSIGNED NULL,
 incident_id BIGINT UNSIGNED NULL,
 status VARCHAR(40) NOT NULL DEFAULT 'review',
 decision_reason VARCHAR(500) NULL,
 error_message VARCHAR(1000) NULL,
 detected_at DATETIME NOT NULL,
 processed_at DATETIME NULL,
 resolved_by BIGINT UNSIGNED NULL,
 resolved_at DATETIME NULL,
 created_at DATETIME NOT NULL,
 updated_at DATETIME NOT NULL,
 CONSTRAINT pager_audio_rule_fk FOREIGN KEY(pager_rule_id) REFERENCES pager_mp3_rules(id) ON DELETE SET NULL,
 CONSTRAINT pager_audio_org_fk FOREIGN KEY(organization_id) REFERENCES organizations(id) ON DELETE SET NULL,
 CONSTRAINT pager_audio_schedule_fk FOREIGN KEY(ignore_schedule_id) REFERENCES pager_ignore_schedules(id) ON DELETE SET NULL,
 CONSTRAINT pager_audio_incident_fk FOREIGN KEY(incident_id) REFERENCES incidents(id) ON DELETE SET NULL,
 CONSTRAINT pager_audio_resolver_fk FOREIGN KEY(resolved_by) REFERENCES users(id) ON DELETE SET NULL,
 UNIQUE KEY pager_audio_source_unique(source_fingerprint),
 INDEX pager_audio_status_idx(status,paged_at),
 INDEX pager_audio_incident_idx(incident_id),
 INDEX pager_audio_agency_idx(agency_key,paged_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO pager_audio_settings(id,enabled,audio_path,minimum_file_age_seconds,scan_limit,updated_at) VALUES(1,0,'',60,100,NOW()) ON DUPLICATE KEY UPDATE id=VALUES(id);
INSERT IGNORE INTO permissions(name,slug,description) VALUES
 ('View pager audio','pager_audio.view','View and play authorized pager audio records'),
 ('Manage pager audio','pager_audio.manage','Configure imports and resolve pager audio records');
INSERT IGNORE INTO role_permissions(role_id,permission_id) SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug IN('pager_audio.view','pager_audio.manage') WHERE r.slug='system-admin';
