-- One-time setup cleanup after correcting the NWS monitored-area configuration.
-- Foreign-key cascades remove only acknowledgments and revision snapshots belonging
-- to these NWS alert records. Weather settings and the polling schedule are retained.
DELETE FROM weather_alerts WHERE provider='nws';

INSERT INTO app_settings(setting_key,setting_value,updated_by,updated_at) VALUES
('weather_alerts.last_status','not_run',NULL,NOW()),
('weather_alerts.last_message','Stored NWS alert records were cleared during setup. Run the next poll after reviewing the monitored areas.',NULL,NOW()),
('weather_alerts.last_checked_at','',NULL,NOW()),
('weather_alerts.last_success_at','',NULL,NOW())
ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value),updated_by=VALUES(updated_by),updated_at=VALUES(updated_at);
