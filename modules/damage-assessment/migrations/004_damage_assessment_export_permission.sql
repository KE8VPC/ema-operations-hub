INSERT IGNORE INTO permissions(name,slug,description) VALUES
('Export damage assessments','damage_assessment.export','Export accessible incident assessment data as CSV');
INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug='damage_assessment.export' WHERE r.slug='system-admin';
