-- Run before provider migrations on a new module install.
-- Existing installations retain saved settings through the no-op duplicate update.
INSERT INTO app_settings(setting_key,setting_value,updated_by,updated_at) VALUES
('mapping.ohgo.bounds_sw','',NULL,NOW()),
('mapping.ohgo.bounds_ne','',NULL,NOW())
ON DUPLICATE KEY UPDATE setting_key=VALUES(setting_key);
