SET @gis_source_name_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='gis_snapshot_sources' AND COLUMN_NAME='display_name');
SET @gis_source_name_sql=IF(@gis_source_name_exists=0,'ALTER TABLE gis_snapshot_sources ADD COLUMN display_name VARCHAR(190) NOT NULL DEFAULT '''' AFTER catalog_key, ADD COLUMN service_url VARCHAR(1000) NOT NULL DEFAULT '''' AFTER display_name','SELECT 1');
PREPARE gis_source_name_statement FROM @gis_source_name_sql;
EXECUTE gis_source_name_statement;
DEALLOCATE PREPARE gis_source_name_statement;

-- Supply neutral names only when a source has no saved display name.
-- Agencies configure their own service URLs; preserve existing names and URLs.
UPDATE gis_snapshot_sources
SET display_name=CASE catalog_key
  WHEN 'townships' THEN 'Township boundaries'
  WHEN 'roads' THEN 'Road centerlines'
  WHEN 'parcels' THEN 'Parcels'
  ELSE display_name END
WHERE display_name='';
