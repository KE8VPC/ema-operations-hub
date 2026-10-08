-- Agency-reviewed unit medical/transport drafts; historical reports/snapshots are preserved.
SET @column_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='neris_unit_responses' AND COLUMN_NAME='med_transport_json');
SET @migration_sql=IF(@column_exists=0,'ALTER TABLE neris_unit_responses ADD COLUMN med_transport_json LONGTEXT NULL','SELECT 1');
PREPARE migration_stmt FROM @migration_sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;
