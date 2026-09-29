SET @gis_primary_label_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='gis_snapshot_sources' AND COLUMN_NAME='primary_label_field');
SET @gis_primary_label_sql=IF(@gis_primary_label_exists=0,'ALTER TABLE gis_snapshot_sources ADD COLUMN primary_label_field VARCHAR(100) NULL AFTER service_url, ADD COLUMN secondary_label_field VARCHAR(100) NULL AFTER primary_label_field','SELECT 1');
PREPARE gis_primary_label_statement FROM @gis_primary_label_sql;
EXECUTE gis_primary_label_statement;
DEALLOCATE PREPARE gis_primary_label_statement;