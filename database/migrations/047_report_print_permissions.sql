INSERT IGNORE INTO permissions(name,slug,description) VALUES
('Print incident reports','incidents.print','Open formatted reports for accessible incidents'),
('Print EOC reports','eoc.print','Open accessible activation, activity-log, staffing and handoff reports'),
('Print situation reports','sitreps.print','Open formatted reports for accessible SITREPs');
INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug IN ('incidents.print','eoc.print','sitreps.print') WHERE r.slug='system-admin';

INSERT INTO changelog_releases(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES('1.3.34','Role-based operational report printing','Separate role permissions for Incident, EOC and SITREP formatted reports.','in_development',NULL,'Print incident reports; Print EOC reports; Print situation reports','Print links match server-side print permissions.','','Direct report routes require print permission in addition to existing view, agency and restricted-record checks. System Administrator receives the permissions by default.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;

INSERT INTO changelog_releases(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES('damage-assessment-2.2.2-beta','Damage Assessment print permissions','Operator confirmed hosted acceptance of separate assessment print permission.','released','2026-09-10','Print damage assessments role permission','','','Formatted assessment reports retain view and incident access checks.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
