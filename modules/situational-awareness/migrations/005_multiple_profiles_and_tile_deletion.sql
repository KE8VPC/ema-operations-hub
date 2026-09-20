INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('situational-awareness-0.6.0-alpha','Multiple situation dashboards and tile deletion','Makes dashboard profiles explicit in administration and the viewer, and adds audited permanent removal of dashboard tiles and their attached source configurations.','testing','2026-09-19','New dashboard action, profile selector, default-profile guidance, and confirmed tile deletion.','Multiple dashboard profiles are now easier to create, select, edit, and open in wallboard mode.','','Tile deletion requires layout-management permission and CSRF validation, checks the current tile title, records an audit event, and does not delete incidents, weather alerts, or other underlying operational records.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
