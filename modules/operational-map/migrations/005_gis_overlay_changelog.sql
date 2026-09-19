INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('Mapping 1.5.1-alpha','Approved county GIS map overlays','Optional host-local reference overlay on the operational map.','ready_for_testing',NULL,'County layer dropdown, explicit reload and zoom controls, snapshot dates, and attribution.','Only approved current snapshots are served. Initial map preview limit is 5,000 features and 10 MiB without partial results.','','Authenticated mapping.view permission required. Imports and county requests are not triggered by viewing the map. County reference geometry is shared with authorized map viewers, not published to the public splash page.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
