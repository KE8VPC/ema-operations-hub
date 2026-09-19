INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('Mapping 1.6.0-alpha','Current weather-alert map layer','Authorized users can display locally stored current NWS alert polygons on the Operational Map.','ready_for_testing',NULL,'Weather-alert selector, severity filters, shaded polygons, searchable alert entries, freshness indication, and alert popups.','Uses stored data without contacting NWS during map viewing and omits alerts without valid geometry.','','Requires both mapping.view and weather_alerts.view. Geometry is validated server-side and provider text is escaped before popup display.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
