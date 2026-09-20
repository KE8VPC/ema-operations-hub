INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('Mapping 1.13.1-alpha','County GIS initial map extent','Selecting an approved county GIS snapshot now automatically frames its full boundary instead of leaving small local geometry on a world view.','ready_for_testing',NULL,'One-time automatic fit when a GIS layer is selected.','Configured default map coordinates remain the initial empty-map location, while reloads and ordinary pan or zoom actions preserve the operator-selected view.','','Snapshot bounds come from the validated host-local geometry index. No external location lookup or new data disclosure is introduced.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
