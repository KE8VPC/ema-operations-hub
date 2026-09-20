SET @idx_exists=(SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='incidents' AND INDEX_NAME='incidents_operational_dashboard_idx');
SET @idx_sql=IF(@idx_exists=0,'ALTER TABLE incidents ADD INDEX incidents_operational_dashboard_idx(record_classification,voided_at,status_id,opened_at,organization_id,is_restricted)','SELECT 1');
PREPARE idx_statement FROM @idx_sql;
EXECUTE idx_statement;
DEALLOCATE PREPARE idx_statement;

SET @idx_exists=(SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='incident_activity' AND INDEX_NAME='activity_significant_recent_idx');
SET @idx_sql=IF(@idx_exists=0,'ALTER TABLE incident_activity ADD INDEX activity_significant_recent_idx(is_significant,created_at,incident_id)','SELECT 1');
PREPARE idx_statement FROM @idx_sql;
EXECUTE idx_statement;
DEALLOCATE PREPARE idx_statement;

SET @idx_exists=(SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='eoc_activations' AND INDEX_NAME='eoc_operational_active_idx');
SET @idx_sql=IF(@idx_exists=0,'ALTER TABLE eoc_activations ADD INDEX eoc_operational_active_idx(record_classification,voided_at,status,activated_at,organization_id)','SELECT 1');
PREPARE idx_statement FROM @idx_sql;
EXECUTE idx_statement;
DEALLOCATE PREPARE idx_statement;

SET @idx_exists=(SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='user_organizations' AND INDEX_NAME='user_org_view_capability_idx');
SET @idx_sql=IF(@idx_exists=0,'ALTER TABLE user_organizations ADD INDEX user_org_view_capability_idx(user_id,is_active,can_view_incidents,organization_id)','SELECT 1');
PREPARE idx_statement FROM @idx_sql;
EXECUTE idx_statement;
DEALLOCATE PREPARE idx_statement;

INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('1.3.46','Operational query optimization','Moves high-traffic dashboard, incident-list, and operational-map filtering into indexed database queries.','ready_for_testing',NULL,'Idempotent operational incident, significant-activity, active-EOC, and membership capability indexes.','Dashboard incident metrics use aggregation rather than loading full incident rows. Incident lists and map datasets apply access and restricted-record scope before records reach PHP.','Removes repeated per-record access checks and avoids decoding unauthorized or unrelated map records.','The same server-side organization, sharing, restricted-record, and role decisions are retained; indexes contain identifiers and status fields already stored in their source tables.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
