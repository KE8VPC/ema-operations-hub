CREATE TABLE IF NOT EXISTS weather_alert_acknowledgments (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 weather_alert_id BIGINT UNSIGNED NOT NULL,
 user_id BIGINT UNSIGNED NOT NULL,
 acknowledged_at DATETIME NOT NULL,
 CONSTRAINT weather_alert_ack_alert_fk FOREIGN KEY(weather_alert_id) REFERENCES weather_alerts(id) ON DELETE CASCADE,
 CONSTRAINT weather_alert_ack_user_fk FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 UNIQUE KEY weather_alert_ack_unique(weather_alert_id,user_id),
 INDEX weather_alert_ack_user_idx(user_id,acknowledged_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO app_settings(setting_key,setting_value,updated_by,updated_at) VALUES
('weather_alerts.public_enabled','0',NULL,NOW()),
('weather_alerts.public_minimum_severity','Severe',NULL,NOW()),
('weather_alerts.public_include_events','',NULL,NOW()),
('weather_alerts.public_exclude_events','',NULL,NOW()),
('weather_alerts.public_max_alerts','3',NULL,NOW()),
('weather_alerts.public_show_stale_notice','1',NULL,NOW())
ON DUPLICATE KEY UPDATE setting_key=VALUES(setting_key);
