INSERT IGNORE INTO permissions(name,slug,description)
VALUES('Manage own agency administration','agency_admin.manage','Edit the signed-in administrator’s active organization profile and open its scoped administration tools');

INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug='agency_admin.manage'
WHERE r.slug IN('system-admin','agency-admin');
