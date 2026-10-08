-- Adopt existing NERIS reporting without moving, clearing or replaying legacy tables.
-- Existing explicit module state is preserved if this migration is recovered/re-run.
INSERT INTO modules(module_id,module_type,installed_version,is_enabled,failure_count,updated_at)
VALUES('neris-reporting','module','0.1.0-alpha',1,0,NOW())
ON DUPLICATE KEY UPDATE installed_version=VALUES(installed_version),updated_at=NOW();

-- Help is a required core component, including installations where it was deferred.
INSERT INTO modules(module_id,module_type,installed_version,is_enabled,failure_count,updated_at)
VALUES('help-center','module','0.4.1-alpha',1,0,NOW())
ON DUPLICATE KEY UPDATE is_enabled=1,failure_count=0,last_error=NULL,last_error_at=NULL,updated_at=NOW();

INSERT IGNORE INTO permissions(name,slug,description) VALUES
('View help center','help-center.view','Read permission-filtered core workflow guides'),
('Print help guides','help-center.print','Print permission-filtered core workflow guides');
INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug IN ('help-center.view','help-center.print');
