INSERT IGNORE INTO permissions(name,slug,description) VALUES
('Approve controlled documents','procedures.approve','Approve, publish, or supersede controlled organization documents'),
('View restricted documents','procedures.restricted','View restricted controlled documents within authorized organizations');

INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id
FROM roles r
JOIN permissions p ON p.slug IN ('procedures.approve','procedures.restricted')
WHERE r.slug='system-admin';
