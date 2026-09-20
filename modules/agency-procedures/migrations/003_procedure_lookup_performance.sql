SET @procedure_lookup_index_exists=(SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='help_local_procedures' AND INDEX_NAME='help_local_org_status_title_idx');
SET @procedure_lookup_index_sql=IF(@procedure_lookup_index_exists=0,'ALTER TABLE help_local_procedures ADD INDEX help_local_org_status_title_idx(organization_id,status,title)','SELECT 1');
PREPARE procedure_lookup_index_statement FROM @procedure_lookup_index_sql;
EXECUTE procedure_lookup_index_statement;
DEALLOCATE PREPARE procedure_lookup_index_statement;

INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('procedures-0.1.3-beta','Procedure catalog performance','Improves Guides and Procedures response time by reusing the authorized organization list and indexing the common organization, publication-status, and title browse path.','testing','2026-09-19','','Faster agency-scoped procedure browsing with fewer repeated organization queries.','','Authorization and organization boundaries are unchanged.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
