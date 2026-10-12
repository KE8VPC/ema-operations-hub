CREATE TABLE IF NOT EXISTS weather_alerts (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 provider VARCHAR(30) NOT NULL DEFAULT 'nws',
 provider_alert_id VARCHAR(500) NOT NULL,
 event_name VARCHAR(190) NOT NULL,
 headline VARCHAR(1000) NULL,
 area_description TEXT NULL,
 severity VARCHAR(30) NULL,
 certainty VARCHAR(30) NULL,
 urgency VARCHAR(30) NULL,
 provider_status VARCHAR(30) NULL,
 message_type VARCHAR(30) NULL,
 effective_at DATETIME NULL,
 onset_at DATETIME NULL,
 expires_at DATETIME NULL,
 ends_at DATETIME NULL,
 description MEDIUMTEXT NULL,
 instruction MEDIUMTEXT NULL,
 response_code VARCHAR(50) NULL,
 ugc_codes TEXT NULL,
 source_url VARCHAR(1000) NULL,
 payload_hash CHAR(64) NOT NULL,
 first_seen_at DATETIME NOT NULL,
 last_seen_at DATETIME NOT NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 updated_at DATETIME NOT NULL,
 UNIQUE KEY weather_alert_provider_unique(provider,provider_alert_id(190)),
 INDEX weather_alert_active_idx(is_active,severity,expires_at),
 INDEX weather_alert_event_idx(event_name),
 INDEX weather_alert_seen_idx(last_seen_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS weather_alert_revisions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 weather_alert_id BIGINT UNSIGNED NOT NULL,
 payload_hash CHAR(64) NOT NULL,
 payload_json MEDIUMTEXT NOT NULL,
 observed_at DATETIME NOT NULL,
 CONSTRAINT weather_alert_revision_fk FOREIGN KEY(weather_alert_id) REFERENCES weather_alerts(id) ON DELETE CASCADE,
 UNIQUE KEY weather_alert_revision_unique(weather_alert_id,payload_hash),
 INDEX weather_alert_revision_observed_idx(observed_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO app_settings(setting_key,setting_value,updated_by,updated_at) VALUES
('weather_alerts.enabled','0',NULL,NOW()),
('weather_alerts.area_code','OH',NULL,NOW()),
('weather_alerts.ugc_codes','',NULL,NOW()),
('weather_alerts.contact_email','',NULL,NOW()),
('weather_alerts.last_status','not_run',NULL,NOW()),
('weather_alerts.last_message','Polling has not run.',NULL,NOW()),
('weather_alerts.last_checked_at','',NULL,NOW()),
('weather_alerts.last_success_at','',NULL,NOW())
ON DUPLICATE KEY UPDATE setting_key=VALUES(setting_key);

INSERT INTO scheduled_jobs(job_key,display_name,interval_seconds,is_enabled,allow_pseudo_cron,next_run_at,updated_at)
VALUES('weather_alert_poll','Official NWS active-alert poll',300,0,1,NULL,NOW())
ON DUPLICATE KEY UPDATE display_name=VALUES(display_name),updated_at=NOW();
