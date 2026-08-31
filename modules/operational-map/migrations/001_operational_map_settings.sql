INSERT INTO app_settings(setting_key,setting_value,updated_by,updated_at) VALUES
('mapping.tile_url','https://tile.openstreetmap.org/{z}/{x}/{y}.png',NULL,NOW()),
('mapping.attribution','© OpenStreetMap contributors',NULL,NOW()),
('mapping.max_zoom','19',NULL,NOW()),
('mapping.default_latitude','',NULL,NOW()),
('mapping.default_longitude','',NULL,NOW()),
('mapping.default_zoom','9',NULL,NOW())
ON DUPLICATE KEY UPDATE setting_key=VALUES(setting_key);
