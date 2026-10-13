-- Preserve the previously core incident workflow on existing installations.
-- No incident tables or records are moved or deleted. Agencies may opt out.
INSERT IGNORE INTO modules(module_id,module_type,installed_version,is_enabled,updated_at) VALUES('incidents','module','0.1.0',1,NOW());
