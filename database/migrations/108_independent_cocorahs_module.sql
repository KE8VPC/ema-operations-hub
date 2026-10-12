-- Transfer feature availability without deleting observations or snapshots.
INSERT INTO modules(module_id,module_type,installed_version,is_enabled,failure_count,updated_at)
SELECT 'cocorahs','module','0.1.0-preview',COALESCE((SELECT is_enabled FROM modules WHERE module_id='weather-alerts'),0),0,NOW()
ON DUPLICATE KEY UPDATE module_id=VALUES(module_id);

INSERT IGNORE INTO permissions(name,slug,description) VALUES
('View CoCoRaHS','cocorahs.view','View saved precipitation observations and authorized snapshots'),
('Manage CoCoRaHS','cocorahs.manage','Manage precipitation monitoring and authorized snapshots');

INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT rp.role_id,np.id FROM role_permissions rp
JOIN permissions op ON op.id=rp.permission_id
JOIN permissions np ON np.slug=CASE op.slug WHEN 'weather_alerts.view' THEN 'cocorahs.view' WHEN 'weather_alerts.manage' THEN 'cocorahs.manage' END
WHERE op.slug IN ('weather_alerts.view','weather_alerts.manage');

INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug IN ('cocorahs.view','cocorahs.manage') WHERE r.slug='system-admin';

INSERT IGNORE INTO agency_module_preferences(organization_id,module_id,is_enabled,updated_by,updated_at)
SELECT organization_id,'cocorahs',is_enabled,updated_by,NOW() FROM agency_module_preferences WHERE module_id='weather-alerts';
