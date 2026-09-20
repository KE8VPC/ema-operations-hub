CREATE TABLE IF NOT EXISTS ohgo_provider_records (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 resource_type VARCHAR(30) NOT NULL,
 provider_id VARCHAR(190) NOT NULL,
 title VARCHAR(500) NOT NULL,
 description TEXT NULL,
 category VARCHAR(100) NULL,
 route_name VARCHAR(190) NULL,
 direction VARCHAR(100) NULL,
 road_status VARCHAR(100) NULL,
 latitude DECIMAL(10,7) NOT NULL,
 longitude DECIMAL(10,7) NOT NULL,
 geometry_json MEDIUMTEXT NOT NULL,
 start_at DATETIME NULL,
 end_at DATETIME NULL,
 provider_updated_at DATETIME NULL,
 source_url VARCHAR(1000) NULL,
 payload_hash CHAR(64) NOT NULL,
 payload_json MEDIUMTEXT NOT NULL,
 first_seen_at DATETIME NOT NULL,
 last_seen_at DATETIME NOT NULL,
 last_run_token CHAR(32) NOT NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 expired_at DATETIME NULL,
 updated_at DATETIME NOT NULL,
 UNIQUE KEY ohgo_resource_provider_uq(resource_type,provider_id),
 INDEX ohgo_active_resource_idx(is_active,resource_type,last_seen_at),
 INDEX ohgo_bounds_idx(latitude,longitude),
 INDEX ohgo_end_idx(end_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO app_settings(setting_key,setting_value,updated_by,updated_at) VALUES
('mapping.ohgo.enabled','0',NULL,NOW()),
('mapping.ohgo.api_key','',NULL,NOW()),
('mapping.ohgo.bounds_sw','40.55,-84.55',NULL,NOW()),
('mapping.ohgo.bounds_ne','40.90,-83.80',NULL,NOW()),
('mapping.ohgo.grace_minutes','180',NULL,NOW()),
('mapping.ohgo.last_status','not_run',NULL,NOW()),
('mapping.ohgo.last_message','Synchronization has not run.',NULL,NOW()),
('mapping.ohgo.last_checked_at','',NULL,NOW()),
('mapping.ohgo.last_success_at','',NULL,NOW())
ON DUPLICATE KEY UPDATE setting_key=VALUES(setting_key);

INSERT INTO scheduled_jobs(job_key,display_name,interval_seconds,is_enabled,allow_pseudo_cron,next_run_at,updated_at)
VALUES('ohgo_traffic_poll','OHGO incidents and construction poll',300,0,0,NULL,NOW())
ON DUPLICATE KEY UPDATE display_name=VALUES(display_name),updated_at=NOW();

INSERT INTO changelog_releases(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at) VALUES
('Mapping-1.15.0-alpha','OHGO traffic provider foundation','Protected, disabled-by-default Ohio traffic-data synchronization foundation.','ready_for_testing',NULL,'Encrypted API-key administration, bounded incident and construction polling, local provider cache, manual connection test, scheduler integration, freshness status and source preservation.','Map viewing will use host-local records in a later presentation phase; no browser request contacts OHGO.','','Fixed provider host, HTTPS-only requests, authorization-header credential, bounded responses, strict resource allowlist, protected errors and no automatic incident or public-notice creation.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE title=VALUES(title),summary=VALUES(summary),status=VALUES(status),additions=VALUES(additions),improvements=VALUES(improvements),fixes=VALUES(fixes),security_notes=VALUES(security_notes),updated_at=NOW();
