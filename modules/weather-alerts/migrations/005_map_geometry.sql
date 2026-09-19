SET @weather_geometry_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='weather_alerts' AND COLUMN_NAME='geometry_json');
SET @weather_geometry_sql=IF(@weather_geometry_exists=0,'ALTER TABLE weather_alerts ADD COLUMN geometry_json MEDIUMTEXT NULL AFTER ugc_codes','SELECT 1');
PREPARE weather_geometry_statement FROM @weather_geometry_sql;
EXECUTE weather_geometry_statement;
DEALLOCATE PREPARE weather_geometry_statement;
INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('Weather 0.4.0-alpha','Validated weather-alert map geometry','Current NWS Polygon and MultiPolygon geometry can be stored for permission-aware Operational Map display.','ready_for_testing',NULL,'Bounded validated GeoJSON geometry storage for current alert records.','Polling updates each alert geometry from the same locally stored official NWS response.','','Unsupported, invalid, oversized, or absent geometry is omitted instead of guessed; no live map-page request is sent to NWS.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
