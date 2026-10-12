CREATE TABLE IF NOT EXISTS cocorahs_observations (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 station_number VARCHAR(40) NOT NULL,
 station_name VARCHAR(190) NOT NULL,
 observed_at DATETIME NOT NULL,
 observed_at_utc DATETIME NOT NULL,
 state_code CHAR(2) NOT NULL,
 county_code VARCHAR(8) NOT NULL,
 payload_json TEXT NOT NULL,
 payload_hash CHAR(64) NOT NULL,
 first_seen_at DATETIME NOT NULL,
 last_seen_at DATETIME NOT NULL,
 updated_at DATETIME NOT NULL,
 UNIQUE KEY cocorahs_station_time(station_number,observed_at_utc),
 INDEX cocorahs_region_time(state_code,county_code,observed_at_utc)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS cocorahs_observation_revisions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 observation_id BIGINT UNSIGNED NOT NULL,
 payload_json TEXT NOT NULL,
 payload_hash CHAR(64) NOT NULL,
 saved_at DATETIME NOT NULL,
 INDEX cocorahs_revision_observation(observation_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO scheduled_jobs(job_key,display_name,interval_seconds,is_enabled,allow_pseudo_cron,next_run_at,updated_at)
VALUES('cocorahs_daily_poll','CoCoRaHS daily observation preview',86400,0,1,NULL,NOW())
ON DUPLICATE KEY UPDATE job_key=VALUES(job_key);
