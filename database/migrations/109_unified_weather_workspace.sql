SET @weather_workspace_exists=(SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='weather_agency_settings');
CREATE TABLE IF NOT EXISTS weather_agency_settings (
 organization_id BIGINT UNSIGNED NOT NULL,
 section_key VARCHAR(30) NOT NULL,
 settings_json TEXT NOT NULL,
 updated_by BIGINT UNSIGNED NULL,
 updated_at DATETIME NOT NULL,
 PRIMARY KEY(organization_id,section_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS weather_station_selections (
 organization_id BIGINT UNSIGNED NOT NULL,
 station_number VARCHAR(40) NOT NULL,
 updated_at DATETIME NOT NULL,
 PRIMARY KEY(organization_id,station_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS weather_snapshots (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 organization_id BIGINT UNSIGNED NOT NULL,
 source_kind VARCHAR(20) NOT NULL,
 source_id BIGINT UNSIGNED NULL,
 title VARCHAR(190) NOT NULL,
 is_restricted TINYINT(1) NOT NULL DEFAULT 0,
 snapshot_json MEDIUMTEXT NOT NULL,
 snapshot_sha256 CHAR(64) NOT NULL,
 created_by BIGINT UNSIGNED NULL,
 captured_at DATETIME NOT NULL,
 INDEX weather_snapshot_agency(organization_id,id),
 UNIQUE KEY weather_native_copy(organization_id,source_kind,source_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS weather_snapshot_links (
 snapshot_id BIGINT UNSIGNED NOT NULL,
 target_type VARCHAR(20) NOT NULL,
 target_id BIGINT UNSIGNED NOT NULL,
 attached_by BIGINT UNSIGNED NULL,
 attached_at DATETIME NOT NULL,
 PRIMARY KEY(snapshot_id,target_type,target_id),
 INDEX weather_evidence_target(target_type,target_id),
 CONSTRAINT weather_evidence_snapshot_fk FOREIGN KEY(snapshot_id) REFERENCES weather_snapshots(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO modules(module_id,module_type,installed_version,is_enabled,failure_count,updated_at)
SELECT 'weather','module','0.1.0-preview',COALESCE(MAX(is_enabled),0),0,NOW() FROM modules WHERE module_id IN ('weather-alerts','river-gauges','cocorahs')
ON DUPLICATE KEY UPDATE module_id=VALUES(module_id);
INSERT IGNORE INTO app_settings(setting_key,setting_value,updated_by,updated_at)
SELECT CONCAT('weather.sections.',module_id,'.enabled'),CAST(is_enabled AS CHAR),NULL,NOW() FROM modules WHERE module_id IN ('weather-alerts','river-gauges','cocorahs');
INSERT IGNORE INTO app_settings(setting_key,setting_value,updated_by,updated_at) VALUES
('weather.sections.weather-alerts.enabled','1',NULL,NOW()),
('weather.sections.river-gauges.enabled','1',NULL,NOW()),
('weather.sections.cocorahs.enabled','1',NULL,NOW());
INSERT IGNORE INTO permissions(name,slug,description) VALUES
('View Weather workspace','weather.view','View the agency Weather workspace and saved evidence'),
('Save Weather snapshots','weather.snapshots','Save and attach authorized Weather evidence');
INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT DISTINCT rp.role_id,np.id FROM role_permissions rp JOIN permissions op ON op.id=rp.permission_id
JOIN permissions np ON np.slug='weather.view' WHERE op.slug IN ('weather_alerts.view','river_gauges.view','cocorahs.view');
INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT DISTINCT rp.role_id,np.id FROM role_permissions rp JOIN permissions op ON op.id=rp.permission_id
JOIN permissions np ON np.slug='weather.snapshots' WHERE op.slug IN ('weather_alerts.manage','river_gauges.manage','cocorahs.manage');
INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug IN ('weather.view','weather.snapshots') WHERE r.slug='system-admin';
INSERT IGNORE INTO weather_agency_settings(organization_id,section_key,settings_json,updated_at)
SELECT id,'alerts',JSON_OBJECT('state',COALESCE((SELECT setting_value FROM app_settings WHERE setting_key='weather_alerts.area_code'),''),'ugc',COALESCE((SELECT setting_value FROM app_settings WHERE setting_key='weather_alerts.ugc_codes'),'')),NOW() FROM organizations;
INSERT IGNORE INTO weather_agency_settings(organization_id,section_key,settings_json,updated_at)
SELECT id,'cocorahs',JSON_OBJECT('state',COALESCE((SELECT setting_value FROM app_settings WHERE setting_key='cocorahs.state'),''),'counties',COALESCE((SELECT setting_value FROM app_settings WHERE setting_key='cocorahs.counties'),(SELECT setting_value FROM app_settings WHERE setting_key='cocorahs.county'),'')),NOW() FROM organizations;
SET @weather_has_stations=(SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='cocorahs_stations');
SET @weather_copy_stations=IF(@weather_has_stations>0 AND @weather_workspace_exists=0,'INSERT IGNORE INTO weather_station_selections(organization_id,station_number,updated_at) SELECT o.id,s.station_number,NOW() FROM organizations o JOIN cocorahs_stations s ON s.is_monitored=1','SELECT 1');
PREPARE weather_copy_statement FROM @weather_copy_stations;
EXECUTE weather_copy_statement;
DEALLOCATE PREPARE weather_copy_statement;
-- Preserve original migration checksums and skip replay of already applied schemas.
INSERT IGNORE INTO module_migrations(module_id,migration,checksum,applied_by,applied_at)
SELECT 'weather',CONCAT(module_id,'--',migration),checksum,applied_by,applied_at FROM module_migrations
WHERE module_id IN ('river-gauges','cocorahs') OR (module_id='weather-alerts' AND migration NOT IN ('006_clear_nws_setup_alert_records.sql','007_cocorahs_preview.sql','008_cocorahs_station_selection.sql','009_cocorahs_reporting_snapshots.sql'));
