-- Agency Administrators need the base map-view permission before the
-- organization-scoped workspace permissions can be reached.
INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id
FROM roles r
JOIN permissions p ON p.slug IN (
    'mapping.view',
    'mapping.workspaces.create',
    'mapping.workspaces.share',
    'mapping.workspaces.collaborate',
    'mapping.workspaces.print'
)
WHERE r.slug='agency-admin';
