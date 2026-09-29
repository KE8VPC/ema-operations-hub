SET @saw_owner_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='situational_dashboards' AND COLUMN_NAME='owner_organization_id');
SET @saw_owner_sql=IF(@saw_owner_exists=0,'ALTER TABLE situational_dashboards ADD COLUMN owner_organization_id BIGINT UNSIGNED NULL AFTER id, ADD INDEX situational_dashboard_owner_idx(owner_organization_id,is_enabled)','SELECT 1');
PREPARE saw_owner_statement FROM @saw_owner_sql;
EXECUTE saw_owner_statement;
DEALLOCATE PREPARE saw_owner_statement;

SET @saw_sharing_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='situational_dashboards' AND COLUMN_NAME='sharing_mode');
SET @saw_sharing_sql=IF(@saw_sharing_exists=0,'ALTER TABLE situational_dashboards ADD COLUMN sharing_mode VARCHAR(20) NOT NULL DEFAULT ''site'' AFTER owner_organization_id','SELECT 1');
PREPARE saw_sharing_statement FROM @saw_sharing_sql;
EXECUTE saw_sharing_statement;
DEALLOCATE PREPARE saw_sharing_statement;

CREATE TABLE IF NOT EXISTS situational_dashboard_agency_shares (
 dashboard_id BIGINT UNSIGNED NOT NULL,
 organization_id BIGINT UNSIGNED NOT NULL,
 shared_by BIGINT UNSIGNED NOT NULL,
 shared_at DATETIME NOT NULL,
 PRIMARY KEY(dashboard_id,organization_id),
 CONSTRAINT saw_dashboard_share_dashboard_fk FOREIGN KEY(dashboard_id) REFERENCES situational_dashboards(id) ON DELETE CASCADE,
 CONSTRAINT saw_dashboard_share_organization_fk FOREIGN KEY(organization_id) REFERENCES organizations(id) ON DELETE CASCADE,
 CONSTRAINT saw_dashboard_share_user_fk FOREIGN KEY(shared_by) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;