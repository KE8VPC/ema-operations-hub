-- Existing free-text codes and snapshots are retained; no automatic classification.
SET @column_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='neris_reports' AND COLUMN_NAME='incident_types_json');
SET @migration_sql=IF(@column_exists=0,'ALTER TABLE neris_reports ADD COLUMN incident_types_json LONGTEXT NULL','SELECT 1');
PREPARE migration_stmt FROM @migration_sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;
SET @column_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='neris_reports' AND COLUMN_NAME='incident_types_catalog_version');
SET @migration_sql=IF(@column_exists=0,'ALTER TABLE neris_reports ADD COLUMN incident_types_catalog_version VARCHAR(40) NULL','SELECT 1');
PREPARE migration_stmt FROM @migration_sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;
