SET @gis_min_lon_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='gis_snapshot_features' AND COLUMN_NAME='min_longitude');
SET @gis_bbox_sql=IF(@gis_min_lon_exists=0,'ALTER TABLE gis_snapshot_features ADD COLUMN min_longitude DECIMAL(11,7) NULL AFTER sha256, ADD COLUMN min_latitude DECIMAL(10,7) NULL AFTER min_longitude, ADD COLUMN max_longitude DECIMAL(11,7) NULL AFTER min_latitude, ADD COLUMN max_latitude DECIMAL(10,7) NULL AFTER max_longitude, ADD INDEX gis_feature_run_bbox(run_id,min_longitude,max_longitude,min_latitude,max_latitude)','SELECT 1');
PREPARE gis_bbox_statement FROM @gis_bbox_sql;
EXECUTE gis_bbox_statement;
DEALLOCATE PREPARE gis_bbox_statement;
INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('Mapping 1.8.0-alpha','Viewport county GIS overlays','Approved county snapshots can be loaded in bounded visible-map batches instead of an entire snapshot download.','ready_for_testing',NULL,'Local geometry bounds index, 500-feature administrative backfill batches, viewport intersection queries, bounded responses, and automatic reload after map movement.','Large approved snapshots are no longer rejected solely for exceeding the original 5,000-feature preview cap.','','All data remains host-local and permission-protected. Requests are bounded to 1,500 features and 5 MiB; no viewer request contacts the county GIS service.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
