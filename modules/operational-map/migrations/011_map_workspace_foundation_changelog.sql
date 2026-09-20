INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('Mapping 1.11.0-alpha','Purpose-based map workspace foundation','The Map navigation now opens a workspace hub, with the first focused Facilities and Infrastructure map and the existing combined map retained during transition.','ready_for_testing',NULL,'Maps hub and Facilities and Infrastructure workspace.','Stations and hydrants are separated from active incidents, assessments, weather, road closures, and county GIS controls while reusing the same map engine and settings.','','Existing mapping.view permission, organization membership, hydrant ownership, feature visibility, and server-side scope checks remain authoritative. Planned workspaces do not expose or publish data.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
