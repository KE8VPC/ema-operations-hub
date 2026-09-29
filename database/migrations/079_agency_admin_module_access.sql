-- Give Agency Administrators the organization-scoped and reference-only
-- capabilities needed by the agency administration workspace. Provider
-- configuration, raw CAD data, imports, public publishing, and site-wide
-- dashboard/source controls remain restricted to System Administrators.
INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id
FROM roles r
JOIN permissions p ON p.slug IN (
    'active911.view',
    'active911.review',
    'procedures.view',
    'procedures.manage',
    'procedures.print',
    'procedures.approve',
    'procedures.restricted',
    'damage_assessment.view',
    'damage_assessment.create',
    'damage_assessment.review',
    'damage_assessment.export',
    'damage_assessment.print',
    'erg.view',
    'erg.link',
    'safety_references.view',
    'safety_references.link',
    'weather_alerts.view',
    'help-center.view'
)
WHERE r.slug='agency-admin';
