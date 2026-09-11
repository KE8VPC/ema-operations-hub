INSERT IGNORE INTO permissions(name,slug,description) VALUES
('Print damage assessments','damage_assessment.print','Open formatted reports for accessible damage assessments');
INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug='damage_assessment.print' WHERE r.slug='system-admin';

INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('damage-assessment-2.2.1-beta','Read-only Damage Assessment details','Hosted acceptance passed for plain-text assessment details and separately authorized editing controls.','released','2026-09-09','','Readable field values, notes and coordinates without editable-looking controls for view-only accounts.','Hide assessment save and upload forms when editing is not authorized.','Editing presentation requires create permission and incident manager access; existing server-side checks remain.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
