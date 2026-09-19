INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('Mapping 1.7.0-alpha','Incident-detail operational map','Incident pages can display the authorized incident location, incident-linked map features, and permitted damage assessments.','ready_for_testing',NULL,'Compact incident map with full-map link, location provenance, linked feature geometry, and assessment markers.','Map content loads only when Operational Mapping is enabled and the reader has mapping and incident access.','','The module endpoint independently rechecks incident sharing, organization scope, restricted-record access, feature visibility, and damage-assessment permissions.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
