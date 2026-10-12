CREATE TABLE IF NOT EXISTS river_gauge_stations (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 organization_id BIGINT UNSIGNED NOT NULL,
 name VARCHAR(190) NOT NULL,
 usgs_id VARCHAR(24) NULL,
 latitude DECIMAL(10,7) NULL,
 longitude DECIMAL(10,7) NULL,
 reference_description VARCHAR(500) NOT NULL,
 is_enabled TINYINT(1) NOT NULL DEFAULT 1,
 last_checked_at DATETIME NULL,
 last_error VARCHAR(500) NULL,
 created_at DATETIME NOT NULL,
 INDEX river_station_org(organization_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS river_gauge_readings (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 station_id BIGINT UNSIGNED NOT NULL,
 source VARCHAR(10) NOT NULL,
 parameter_code VARCHAR(5) NOT NULL,
 series_id VARCHAR(80) NOT NULL DEFAULT '',
 value_text VARCHAR(40) NOT NULL,
 unit VARCHAR(30) NOT NULL,
 observed_at DATETIME NOT NULL,
 fetched_at DATETIME NOT NULL,
 quality VARCHAR(190) NOT NULL DEFAULT '',
 observer_name VARCHAR(190) NULL,
 entered_by BIGINT UNSIGNED NULL,
 notes TEXT NULL,
 CONSTRAINT river_reading_station FOREIGN KEY(station_id) REFERENCES river_gauge_stations(id) ON DELETE CASCADE,
 UNIQUE KEY river_provider_reading(station_id,source,parameter_code,series_id,observed_at),
 INDEX river_reading_time(station_id,observed_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT IGNORE INTO permissions(name,slug,description) VALUES
('Manage river gauges','river_gauges.manage','Manage gauges and enter manual observations for authorized agencies'),
('Configure USGS polling','river_gauges.configure','Site Administrator provider key and shared polling settings');
INSERT IGNORE INTO role_permissions(role_id,permission_id) SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug IN ('river_gauges.manage','river_gauges.configure') WHERE r.slug='system-admin';
INSERT INTO scheduled_jobs(job_key,display_name,interval_seconds,is_enabled,allow_pseudo_cron,next_run_at,updated_at)
VALUES('river_gauge_poll','USGS river gauge readings',600,0,0,NULL,NOW())
ON DUPLICATE KEY UPDATE display_name=VALUES(display_name);
