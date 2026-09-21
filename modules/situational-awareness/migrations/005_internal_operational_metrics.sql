SET @saw_tile_org_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='situational_dashboard_tiles' AND COLUMN_NAME='organization_id');
SET @saw_tile_org_sql=IF(@saw_tile_org_exists=0,'ALTER TABLE situational_dashboard_tiles ADD COLUMN organization_id BIGINT UNSIGNED NULL AFTER tile_type, ADD INDEX situational_tile_org_idx(organization_id,tile_type,is_enabled)','SELECT 1');
PREPARE saw_tile_org_statement FROM @saw_tile_org_sql;
EXECUTE saw_tile_org_statement;
DEALLOCATE PREPARE saw_tile_org_statement;
