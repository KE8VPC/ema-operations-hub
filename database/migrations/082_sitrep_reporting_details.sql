-- Structured, author-confirmed reporting-period facts. Older reports stay unchanged.
SET @column_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='situation_reports' AND COLUMN_NAME='reporting_details_json');
SET @migration_sql=IF(@column_exists=0,'ALTER TABLE situation_reports ADD COLUMN reporting_details_json LONGTEXT NULL','SELECT 1');
PREPARE migration_stmt FROM @migration_sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;
