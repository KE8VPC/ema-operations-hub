SET @saw_metric_period_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='situational_dashboard_tiles' AND COLUMN_NAME='metric_period');
SET @saw_metric_period_sql=IF(@saw_metric_period_exists=0,'ALTER TABLE situational_dashboard_tiles ADD COLUMN metric_period VARCHAR(30) NOT NULL DEFAULT ''month'' AFTER organization_id','SELECT 1');
PREPARE saw_metric_period_statement FROM @saw_metric_period_sql;
EXECUTE saw_metric_period_statement;
DEALLOCATE PREPARE saw_metric_period_statement;

SET @saw_ranking_limit_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='situational_dashboard_tiles' AND COLUMN_NAME='ranking_limit');
SET @saw_ranking_limit_sql=IF(@saw_ranking_limit_exists=0,'ALTER TABLE situational_dashboard_tiles ADD COLUMN ranking_limit TINYINT UNSIGNED NOT NULL DEFAULT 3 AFTER metric_period','SELECT 1');
PREPARE saw_ranking_limit_statement FROM @saw_ranking_limit_sql;
EXECUTE saw_ranking_limit_statement;
DEALLOCATE PREPARE saw_ranking_limit_statement;
