SET @erg_lookup_index_exists=(SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='erg_materials' AND INDEX_NAME='erg_material_lookup_idx');
SET @erg_lookup_index_sql=IF(@erg_lookup_index_exists=0,'ALTER TABLE erg_materials ADD INDEX erg_material_lookup_idx(is_enabled,edition_id,un_na_number,guide_number)','SELECT 1');
PREPARE erg_lookup_index_statement FROM @erg_lookup_index_sql;
EXECUTE erg_lookup_index_statement;
DEALLOCATE PREPARE erg_lookup_index_statement;

INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('erg-0.2.1-beta','ERG lookup performance','Reduces ERG list payloads and accelerates indexed UN/NA, guide, and default catalog lookups.','testing','2026-09-19','','Focused list columns, exact four-digit UN/NA matching, index-friendly ordering, and a dedicated material lookup index.','','Full ERG detail and official-source provenance remain available on the material detail page.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
