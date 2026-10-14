CREATE TABLE IF NOT EXISTS wind_stations (
 station_id VARCHAR(20) PRIMARY KEY,
 name VARCHAR(190) NOT NULL,
 latitude DECIMAL(11,8) NOT NULL,
 longitude DECIMAL(12,8) NOT NULL,
 last_attempt_at_utc DATETIME NULL,
 last_success_at_utc DATETIME NULL,
 last_error VARCHAR(190) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS wind_agency_stations (
 organization_id BIGINT UNSIGNED NOT NULL,
 station_id VARCHAR(20) NOT NULL,
 PRIMARY KEY(organization_id,station_id),
 CONSTRAINT wind_agency_fk FOREIGN KEY(organization_id) REFERENCES organizations(id) ON DELETE CASCADE,
 CONSTRAINT wind_station_fk FOREIGN KEY(station_id) REFERENCES wind_stations(station_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS wind_readings (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 station_id VARCHAR(20) NULL,
 organization_id BIGINT UNSIGNED NULL,
 source VARCHAR(10) NOT NULL,
 observed_at_utc DATETIME NOT NULL,
 speed_mph DECIMAL(8,3) NULL,
 gust_mph DECIMAL(8,3) NULL,
 direction_degrees DECIMAL(7,3) NULL,
 direction_status VARCHAR(20) NOT NULL,
 temperature_c DECIMAL(7,3) NULL,
 latitude DECIMAL(11,8) NOT NULL,
 longitude DECIMAL(12,8) NOT NULL,
 observer VARCHAR(190) NULL,
 notes TEXT NULL,
 reading_hash CHAR(64) NOT NULL,
 created_by BIGINT UNSIGNED NULL,
 UNIQUE KEY wind_observation_identity(station_id,observed_at_utc,reading_hash),
 INDEX wind_station_history(station_id,observed_at_utc),
 INDEX wind_manual_history(organization_id,observed_at_utc),
 CONSTRAINT wind_manual_owner_fk FOREIGN KEY(organization_id) REFERENCES organizations(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS wind_forecasts (
 organization_id BIGINT UNSIGNED PRIMARY KEY,
 latitude DECIMAL(11,8) NOT NULL,
 longitude DECIMAL(12,8) NOT NULL,
 payload_json MEDIUMTEXT NOT NULL,
 issued_at_utc DATETIME NOT NULL,
 fetched_at_utc DATETIME NOT NULL,
 CONSTRAINT wind_forecast_owner_fk FOREIGN KEY(organization_id) REFERENCES organizations(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT IGNORE INTO permissions(name,slug,description) VALUES
('View wind and conditions','wind.view','View agency station observations, forecasts and manual readings'),
('Manage wind and conditions','wind.manage','Select stations, check NWS and record manual wind observations');
INSERT IGNORE INTO role_permissions(role_id,permission_id) SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug IN('wind.view','wind.manage') WHERE r.slug IN('system-admin','agency-admin');
INSERT INTO scheduled_jobs(job_key,display_name,interval_seconds,is_enabled,allow_pseudo_cron,next_run_at,updated_at)
VALUES('wind_observation_poll','NWS wind observation checks',300,0,0,NULL,NOW())
ON DUPLICATE KEY UPDATE display_name=VALUES(display_name);
