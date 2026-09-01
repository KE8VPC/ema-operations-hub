SET @pager_source_settings_name=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='pager_audio_settings' AND COLUMN_NAME='source_display_name');
SET @pager_source_settings_name_sql=IF(@pager_source_settings_name=0,'ALTER TABLE pager_audio_settings ADD COLUMN source_display_name VARCHAR(120) NOT NULL DEFAULT ''TwoToneDetect'' AFTER service_user_id','SELECT 1');
PREPARE pager_source_settings_name_statement FROM @pager_source_settings_name_sql;
EXECUTE pager_source_settings_name_statement;
DEALLOCATE PREPARE pager_source_settings_name_statement;

SET @pager_source_settings_location=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='pager_audio_settings' AND COLUMN_NAME='source_location');
SET @pager_source_settings_location_sql=IF(@pager_source_settings_location=0,'ALTER TABLE pager_audio_settings ADD COLUMN source_location VARCHAR(190) NULL AFTER source_display_name','SELECT 1');
PREPARE pager_source_settings_location_statement FROM @pager_source_settings_location_sql;
EXECUTE pager_source_settings_location_statement;
DEALLOCATE PREPARE pager_source_settings_location_statement;

SET @pager_source_settings_coverage=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='pager_audio_settings' AND COLUMN_NAME='source_coverage');
SET @pager_source_settings_coverage_sql=IF(@pager_source_settings_coverage=0,'ALTER TABLE pager_audio_settings ADD COLUMN source_coverage VARCHAR(500) NULL AFTER source_location','SELECT 1');
PREPARE pager_source_settings_coverage_statement FROM @pager_source_settings_coverage_sql;
EXECUTE pager_source_settings_coverage_statement;
DEALLOCATE PREPARE pager_source_settings_coverage_statement;

SET @pager_source_settings_identifier=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='pager_audio_settings' AND COLUMN_NAME='source_identifier');
SET @pager_source_settings_identifier_sql=IF(@pager_source_settings_identifier=0,'ALTER TABLE pager_audio_settings ADD COLUMN source_identifier VARCHAR(100) NOT NULL DEFAULT ''twotonedetect-01'' AFTER source_coverage','SELECT 1');
PREPARE pager_source_settings_identifier_statement FROM @pager_source_settings_identifier_sql;
EXECUTE pager_source_settings_identifier_statement;
DEALLOCATE PREPARE pager_source_settings_identifier_statement;

SET @pager_source_settings_timezone=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='pager_audio_settings' AND COLUMN_NAME='source_timezone');
SET @pager_source_settings_timezone_sql=IF(@pager_source_settings_timezone=0,'ALTER TABLE pager_audio_settings ADD COLUMN source_timezone VARCHAR(64) NOT NULL DEFAULT ''America/New_York'' AFTER source_identifier','SELECT 1');
PREPARE pager_source_settings_timezone_statement FROM @pager_source_settings_timezone_sql;
EXECUTE pager_source_settings_timezone_statement;
DEALLOCATE PREPARE pager_source_settings_timezone_statement;

SET @pager_source_settings_stale=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='pager_audio_settings' AND COLUMN_NAME='stale_warning_hours');
SET @pager_source_settings_stale_sql=IF(@pager_source_settings_stale=0,'ALTER TABLE pager_audio_settings ADD COLUMN stale_warning_hours INT UNSIGNED NOT NULL DEFAULT 0 AFTER source_timezone','SELECT 1');
PREPARE pager_source_settings_stale_statement FROM @pager_source_settings_stale_sql;
EXECUTE pager_source_settings_stale_statement;
DEALLOCATE PREPARE pager_source_settings_stale_statement;

SET @pager_source_file_identifier=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='pager_audio_files' AND COLUMN_NAME='source_identifier');
SET @pager_source_file_identifier_sql=IF(@pager_source_file_identifier=0,'ALTER TABLE pager_audio_files ADD COLUMN source_identifier VARCHAR(100) NULL AFTER source_fingerprint','SELECT 1');
PREPARE pager_source_file_identifier_statement FROM @pager_source_file_identifier_sql;
EXECUTE pager_source_file_identifier_statement;
DEALLOCATE PREPARE pager_source_file_identifier_statement;

SET @pager_source_file_index=(SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='pager_audio_files' AND INDEX_NAME='pager_audio_source_idx');
SET @pager_source_file_index_sql=IF(@pager_source_file_index=0,'ALTER TABLE pager_audio_files ADD INDEX pager_audio_source_idx(source_identifier,detected_at)','SELECT 1');
PREPARE pager_source_file_index_statement FROM @pager_source_file_index_sql;
EXECUTE pager_source_file_index_statement;
DEALLOCATE PREPARE pager_source_file_index_statement;
