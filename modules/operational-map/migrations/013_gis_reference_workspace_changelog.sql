INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('Mapping 1.13.0-alpha','County GIS reference workspace','Approved county GIS snapshots now have a focused full-width workspace independent from operational incidents and infrastructure layers.','ready_for_testing',NULL,'County GIS Reference route and Maps hub action.','The workspace retains bounded viewport loading, snapshot provenance, inspection popups, reload, and zoom-to-overlay controls without querying unrelated operational datasets.','','Direct data retrieval still requires mapping.view and an approved indexed snapshot. GIS import, approval, rollback, cleanup, and synchronization administration remain separately permissioned.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
