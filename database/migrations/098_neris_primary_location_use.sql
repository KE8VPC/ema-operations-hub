-- Agency-reviewed primary location-use drafts; historical reports/snapshots are preserved.
SET @column_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='neris_reports' AND COLUMN_NAME='location_use_details_json');
SET @migration_sql=IF(@column_exists=0,'ALTER TABLE neris_reports ADD COLUMN location_use_details_json LONGTEXT NULL','SELECT 1');
PREPARE migration_stmt FROM @migration_sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;
