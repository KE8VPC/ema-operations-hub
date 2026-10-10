CREATE TABLE IF NOT EXISTS river_gauge_alert_rules (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 station_id BIGINT UNSIGNED NOT NULL,
 name VARCHAR(100) NOT NULL,
 severity VARCHAR(10) NOT NULL,
 direction VARCHAR(5) NOT NULL,
 parameter_code VARCHAR(5) NOT NULL,
 series_id VARCHAR(80) NOT NULL DEFAULT '',
 unit VARCHAR(30) NOT NULL,
 threshold_value VARCHAR(40) NOT NULL,
 stale_minutes INT UNSIGNED NOT NULL DEFAULT 120,
 is_enabled TINYINT(1) NOT NULL DEFAULT 1,
 updated_at DATETIME NOT NULL,
 CONSTRAINT river_alert_station FOREIGN KEY(station_id) REFERENCES river_gauge_stations(id) ON DELETE CASCADE,
 INDEX river_alert_station_idx(station_id,is_enabled)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
