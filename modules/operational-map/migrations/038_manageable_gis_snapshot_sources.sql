SET @gis_source_name_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='gis_snapshot_sources' AND COLUMN_NAME='display_name');
SET @gis_source_name_sql=IF(@gis_source_name_exists=0,'ALTER TABLE gis_snapshot_sources ADD COLUMN display_name VARCHAR(190) NOT NULL DEFAULT '''' AFTER catalog_key, ADD COLUMN service_url VARCHAR(1000) NOT NULL DEFAULT '''' AFTER display_name','SELECT 1');
PREPARE gis_source_name_statement FROM @gis_source_name_sql;
EXECUTE gis_source_name_statement;
DEALLOCATE PREPARE gis_source_name_statement;

UPDATE gis_snapshot_sources
SET display_name=CASE catalog_key
  WHEN 'townships' THEN 'Auglaize township boundaries'
  WHEN 'roads' THEN 'Auglaize road centerlines'
  WHEN 'parcels' THEN 'Auglaize parcels'
  ELSE display_name END,
service_url=CASE catalog_key
  WHEN 'townships' THEN 'https://gis.auglaizecounty.org/arcgis/rest/services/ArcGISOnline/Boundary/MapServer/17'
  WHEN 'roads' THEN 'https://gis.auglaizecounty.org/arcgis/rest/services/ArcGISOnline/Roads/MapServer/1'
  WHEN 'parcels' THEN 'https://gis.auglaizecounty.org/arcgis/rest/services/ArcGISOnline/Parcels/MapServer/0'
  ELSE service_url END
WHERE display_name='' OR service_url='';
