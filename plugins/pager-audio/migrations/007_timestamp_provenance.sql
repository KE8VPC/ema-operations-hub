-- Keep the recorder filename clock and timezone alongside application-local operational time.
-- Existing records are deliberately retained unchanged; they did not capture this provenance.
SET @pager_source_paged_at=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='pager_audio_files' AND COLUMN_NAME='source_paged_at');
SET @pager_source_paged_at_sql=IF(@pager_source_paged_at=0,'ALTER TABLE pager_audio_files ADD COLUMN source_paged_at DATETIME NULL AFTER agency_key','SELECT 1');
PREPARE pager_source_paged_at_statement FROM @pager_source_paged_at_sql;
EXECUTE pager_source_paged_at_statement;
DEALLOCATE PREPARE pager_source_paged_at_statement;

SET @pager_source_timezone=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='pager_audio_files' AND COLUMN_NAME='source_timezone');
SET @pager_source_timezone_sql=IF(@pager_source_timezone=0,'ALTER TABLE pager_audio_files ADD COLUMN source_timezone VARCHAR(64) NULL AFTER source_paged_at','SELECT 1');
PREPARE pager_source_timezone_statement FROM @pager_source_timezone_sql;
EXECUTE pager_source_timezone_statement;
DEALLOCATE PREPARE pager_source_timezone_statement;
