INSERT IGNORE INTO permissions(name,slug,description) VALUES
('Print agency map workspaces','mapping.workspaces.print','Open formatted printable reports for authorized agency map workspaces');

INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id FROM roles r CROSS JOIN permissions p
WHERE r.slug='system-admin' AND p.slug='mapping.workspaces.print';

INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug='mapping.workspaces.print'
WHERE r.slug='agency-admin';
