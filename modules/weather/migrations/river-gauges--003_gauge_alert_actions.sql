CREATE TABLE IF NOT EXISTS river_gauge_alert_actions (
 rule_id BIGINT UNSIGNED PRIMARY KEY,
 email_enabled TINYINT(1) NOT NULL DEFAULT 0,
 incident_enabled TINYINT(1) NOT NULL DEFAULT 0,
 incident_type_id BIGINT UNSIGNED NULL,
 incident_status_id BIGINT UNSIGNED NULL,
 incident_priority_id BIGINT UNSIGNED NULL,
 configured_by BIGINT UNSIGNED NOT NULL,
 CONSTRAINT river_actions_rule FOREIGN KEY(rule_id) REFERENCES river_gauge_alert_rules(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS river_gauge_alert_events (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 rule_id BIGINT UNSIGNED NOT NULL,
 station_id BIGINT UNSIGNED NOT NULL,
 level_name VARCHAR(100) NOT NULL,
 severity VARCHAR(10) NOT NULL,
 value_text VARCHAR(40) NOT NULL,
 unit VARCHAR(30) NOT NULL,
 observed_at DATETIME NOT NULL,
 created_at DATETIME NOT NULL,
 recovered_at DATETIME NULL,
 incident_id BIGINT UNSIGNED NULL,
 CONSTRAINT river_event_rule FOREIGN KEY(rule_id) REFERENCES river_gauge_alert_rules(id) ON DELETE CASCADE,
 CONSTRAINT river_event_station FOREIGN KEY(station_id) REFERENCES river_gauge_stations(id) ON DELETE CASCADE,
 CONSTRAINT river_event_incident FOREIGN KEY(incident_id) REFERENCES incidents(id) ON DELETE SET NULL,
 INDEX river_event_station_time(station_id,id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS river_gauge_alert_state (
 rule_id BIGINT UNSIGNED PRIMARY KEY,
 last_observed_at DATETIME NOT NULL,
 last_reading_id BIGINT UNSIGNED NOT NULL,
 is_triggered TINYINT(1) NOT NULL,
 event_id BIGINT UNSIGNED NULL,
 CONSTRAINT river_state_rule FOREIGN KEY(rule_id) REFERENCES river_gauge_alert_rules(id) ON DELETE CASCADE,
 CONSTRAINT river_state_event FOREIGN KEY(event_id) REFERENCES river_gauge_alert_events(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
