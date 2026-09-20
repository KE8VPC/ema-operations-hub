SET @safety_lookup_index_exists=(SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='safety_references' AND INDEX_NAME='safety_reference_browse_idx');
SET @safety_lookup_index_sql=IF(@safety_lookup_index_exists=0,'ALTER TABLE safety_references ADD INDEX safety_reference_browse_idx(is_enabled,catalog_id,source_status,edition)','SELECT 1');
PREPARE safety_lookup_index_statement FROM @safety_lookup_index_sql;
EXECUTE safety_lookup_index_statement;
DEALLOCATE PREPARE safety_lookup_index_statement;

INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('safety-references-1.2.2-beta','NIOSH catalog performance','Reduces NIOSH list payloads and adds a catalog browsing index for the common enabled, catalog, source-status, and edition filters.','testing','2026-09-19','','Reference lists now load only fields displayed on the catalog screen while full records remain available on detail pages.','','Reference verification, provenance, and incident-link controls are unchanged.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
