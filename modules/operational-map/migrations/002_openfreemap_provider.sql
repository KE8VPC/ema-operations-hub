INSERT INTO app_settings(setting_key,setting_value,updated_by,updated_at) VALUES
('mapping.basemap_enabled','1',NULL,NOW()),
('mapping.openfreemap_style','liberty',NULL,NOW())
ON DUPLICATE KEY UPDATE setting_key=VALUES(setting_key);
