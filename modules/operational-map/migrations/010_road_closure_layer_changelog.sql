INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('Mapping 1.10.0-alpha','Authorized road-closure map layer','Imported operational road closures now have a dedicated authenticated map selector, styling, searchable list, and detail popup.','ready_for_testing',NULL,'Road-closure selector with all, hidden, and owning-organization views; point, line, and polygon rendering.','Authorized closures are searchable and selectable alongside stations, hydrants, incidents, assessments, and weather alerts.','','Existing server-side organization, incident-sharing, and restricted-incident visibility checks remain authoritative. This does not publish closures to the public home page.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
