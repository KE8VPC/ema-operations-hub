SET @situational_tile_type_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='situational_dashboard_tiles' AND COLUMN_NAME='tile_type');
SET @situational_tile_type_sql=IF(@situational_tile_type_exists=0,'ALTER TABLE situational_dashboard_tiles ADD COLUMN tile_type VARCHAR(30) NOT NULL DEFAULT ''external'' AFTER title, ADD INDEX situational_tile_type_idx(tile_type,is_enabled)','SELECT 1');
PREPARE situational_tile_type_statement FROM @situational_tile_type_sql;
EXECUTE situational_tile_type_statement;
DEALLOCATE PREPARE situational_tile_type_statement;
