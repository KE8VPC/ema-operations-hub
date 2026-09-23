INSERT IGNORE INTO permissions(name,slug,description) VALUES
('View reports','reports.view','Open reports generated from operational records the user may view'),
('Run organization reports','reports.run_organization','Run reports within the user''s authorized incident and organization scope'),
('Run system-wide reports','reports.run_system','Run cross-organization reports across all otherwise authorized records'),
('Print reports','reports.print','Open printable output for reports the user is authorized to run'),
('Export reports','reports.export','Export the currently authorized filtered report dataset as CSV');

INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id FROM roles r CROSS JOIN permissions p
WHERE r.slug='system-admin' AND p.slug IN ('reports.view','reports.run_organization','reports.run_system','reports.print','reports.export');

INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug IN ('reports.view','reports.run_organization','reports.print','reports.export')
WHERE r.slug='agency-admin';

INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug IN ('reports.view','reports.run_organization')
WHERE r.slug='operator';
