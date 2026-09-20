INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('Mapping 1.12.0-alpha','Incident and Damage map workspace','A focused authenticated workspace now combines authorized incidents, damage assessments, incident-linked road closures, and current weather context.','ready_for_testing',NULL,'Incident and Damage workspace route, hub action, focused controls, and incident-detail navigation.','The focused response map omits facilities, hydrants, and county GIS data while retaining the transitional combined map.','','Incident, assessment, feature, organization, sharing, and restricted-record scope remains enforced by existing server-side services. Weather remains permission-checked and locally stored.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
