-- Adopt existing EOC and SITREP records without changing historical migrations or data.
INSERT INTO modules(module_id,module_type,installed_version,is_enabled,failure_count,updated_at)
VALUES('eoc-coordination','module','0.1.0-alpha',1,0,NOW())
ON DUPLICATE KEY UPDATE installed_version=VALUES(installed_version),updated_at=NOW();
