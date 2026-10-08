-- Explicitly entered dispatch facts only; no source-time inference or backfill.
SET @column_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='neris_reports' AND COLUMN_NAME='dispatch_details_json');
SET @migration_sql=IF(@column_exists=0,'ALTER TABLE neris_reports ADD COLUMN dispatch_details_json LONGTEXT NULL','SELECT 1');
PREPARE migration_stmt FROM @migration_sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;
