-- Preserve existing reports/snapshots; add an explicit agency reporting scope.
SET @exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='neris_reports' AND COLUMN_NAME='organization_id');
SET @sql=IF(@exists=0,'ALTER TABLE neris_reports ADD COLUMN organization_id BIGINT UNSIGNED NULL','SELECT 1');
PREPARE migration_stmt FROM @sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;
UPDATE neris_reports nr JOIN incidents i ON i.id=nr.incident_id LEFT JOIN reporting_system_entities rse ON rse.id=nr.reporting_entity_id SET nr.organization_id=COALESCE(rse.organization_id,i.organization_id) WHERE nr.organization_id IS NULL;
ALTER TABLE neris_reports MODIFY organization_id BIGINT UNSIGNED NOT NULL;
SET @exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='neris_reports' AND COLUMN_NAME='unit_entries_migrated_at');
SET @sql=IF(@exists=0,'ALTER TABLE neris_reports ADD COLUMN unit_entries_migrated_at DATETIME NULL, ADD COLUMN ownership_confirmed_at DATETIME NULL','SELECT 1');
PREPARE migration_stmt FROM @sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;
-- Add the replacement incident-leading index before dropping the old FK-supporting index.
SET @exists=(SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='neris_reports' AND INDEX_NAME='neris_report_agency_uq');
SET @sql=IF(@exists=0,'ALTER TABLE neris_reports ADD UNIQUE KEY neris_report_agency_uq(incident_id,organization_id)','SELECT 1');
PREPARE migration_stmt FROM @sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;
SET @exists=(SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='neris_reports' AND INDEX_NAME='neris_report_incident_uq');
SET @sql=IF(@exists>0,'ALTER TABLE neris_reports DROP INDEX neris_report_incident_uq','SELECT 1');
PREPARE migration_stmt FROM @sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;
CREATE TABLE IF NOT EXISTS neris_unit_responses (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 neris_report_id BIGINT UNSIGNED NOT NULL,
 local_unit_key CHAR(64) NULL,
 neris_unit_key CHAR(64) NULL,
 data_json LONGTEXT NOT NULL,
 revision INT UNSIGNED NOT NULL DEFAULT 1,
 created_by BIGINT UNSIGNED NOT NULL,
 updated_by BIGINT UNSIGNED NOT NULL,
 created_at DATETIME NOT NULL,
 updated_at DATETIME NOT NULL,
 UNIQUE KEY neris_unit_local_uq(neris_report_id,local_unit_key),
 UNIQUE KEY neris_unit_official_uq(neris_report_id,neris_unit_key),
 CONSTRAINT neris_unit_report_fk FOREIGN KEY(neris_report_id) REFERENCES neris_reports(id) ON DELETE RESTRICT,
 CONSTRAINT neris_unit_creator_fk FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE RESTRICT,
 CONSTRAINT neris_unit_updater_fk FOREIGN KEY(updated_by) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
