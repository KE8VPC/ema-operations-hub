CREATE TABLE IF NOT EXISTS utility_agency_settings (
 organization_id BIGINT UNSIGNED PRIMARY KEY,
 settings_json TEXT NOT NULL,
 last_checked_at DATETIME NULL,
 updated_by BIGINT UNSIGNED NULL,
 updated_at DATETIME NOT NULL,
 CONSTRAINT utility_settings_agency FOREIGN KEY(organization_id) REFERENCES organizations(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS utility_provider_cache (
 provider_key VARCHAR(30) PRIMARY KEY,
 source_at_utc DATETIME NULL,
 payload_json MEDIUMTEXT NULL,
 last_attempt_at_utc DATETIME NULL,
 last_success_at_utc DATETIME NULL,
 last_error VARCHAR(190) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS utility_county_readings (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 provider_key VARCHAR(30) NOT NULL,
 county_key VARCHAR(80) NOT NULL,
 source_at_utc DATETIME NOT NULL,
 fetched_at_utc DATETIME NOT NULL,
 customers_out INT UNSIGNED NOT NULL,
 customers_served INT UNSIGNED NULL,
 reading_hash CHAR(64) NOT NULL,
 UNIQUE KEY utility_reading_identity(provider_key,county_key,source_at_utc,reading_hash),
 INDEX utility_reading_history(provider_key,county_key,source_at_utc)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS utility_manual_observations (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 organization_id BIGINT UNSIGNED NOT NULL,
 title VARCHAR(190) NOT NULL,
 source_name VARCHAR(190) NOT NULL,
 customers_out INT UNSIGNED NULL,
 latitude DECIMAL(11,8) NOT NULL,
 longitude DECIMAL(12,8) NOT NULL,
 observed_at DATETIME NOT NULL,
 expires_at DATETIME NOT NULL,
 notes TEXT NULL,
 resolved_at DATETIME NULL,
 entered_by BIGINT UNSIGNED NOT NULL,
 updated_by BIGINT UNSIGNED NOT NULL,
 created_at DATETIME NOT NULL,
 updated_at DATETIME NOT NULL,
 INDEX utility_manual_agency(organization_id,observed_at),
 CONSTRAINT utility_manual_agency_owner FOREIGN KEY(organization_id) REFERENCES organizations(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT IGNORE INTO permissions(name,slug,description) VALUES
('View utility outages','utility_outages.view','View agency utility maps and county readings'),
('Manage utility monitoring','utility_outages.manage','Manage agency utility selections and manual observations');
INSERT IGNORE INTO role_permissions(role_id,permission_id) SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug IN('utility_outages.view','utility_outages.manage') WHERE r.slug IN('system-admin','agency-admin');
INSERT INTO scheduled_jobs(job_key,display_name,interval_seconds,is_enabled,allow_pseudo_cron,next_run_at,updated_at)
VALUES('utility_outage_poll','Utility outage feed checks',900,0,0,NULL,NOW())
ON DUPLICATE KEY UPDATE display_name=VALUES(display_name);
