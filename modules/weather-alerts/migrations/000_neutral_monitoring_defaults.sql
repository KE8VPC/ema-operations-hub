INSERT INTO app_settings(setting_key,setting_value,updated_by,updated_at) VALUES('weather_alerts.area_code','',NULL,NOW()) ON DUPLICATE KEY UPDATE setting_key=VALUES(setting_key);
