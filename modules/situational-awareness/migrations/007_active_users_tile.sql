SET @saw_active_minutes_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='situational_dashboard_tiles' AND COLUMN_NAME='active_minutes');
SET @saw_active_minutes_sql=IF(@saw_active_minutes_exists=0,'ALTER TABLE situational_dashboard_tiles ADD COLUMN active_minutes SMALLINT UNSIGNED NOT NULL DEFAULT 15 AFTER ranking_limit','SELECT 1');
PREPARE saw_active_minutes_statement FROM @saw_active_minutes_sql;
EXECUTE saw_active_minutes_statement;
DEALLOCATE PREPARE saw_active_minutes_statement;
