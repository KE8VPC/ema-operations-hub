SET @column_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='organizations' AND COLUMN_NAME='fire_department_state');
SET @migration_sql=IF(@column_exists=0,"ALTER TABLE organizations ADD COLUMN fire_department_state CHAR(2) NULL AFTER state",'SELECT 1');
PREPARE migration_stmt FROM @migration_sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;

SET @column_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='organizations' AND COLUMN_NAME='fire_department_id');
SET @migration_sql=IF(@column_exists=0,"ALTER TABLE organizations ADD COLUMN fire_department_id CHAR(5) NULL AFTER fire_department_state",'SELECT 1');
PREPARE migration_stmt FROM @migration_sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;

SET @index_exists=(SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='organizations' AND INDEX_NAME='organization_fire_department_id_uq');
SET @migration_sql=IF(@index_exists=0,"ALTER TABLE organizations ADD UNIQUE INDEX organization_fire_department_id_uq(fire_department_state,fire_department_id)",'SELECT 1');
PREPARE migration_stmt FROM @migration_sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;

INSERT INTO changelog_releases(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES('1.3.8','Fire Department Identification','Adds a dedicated state-issued Fire Department Identification Number to fire-service organization records without conflating FDID with the national NERIS Entity ID.','ready_for_testing',NULL,
'State and five-digit FDID fields for fire-service organizations\nConditional FDID organization section\nFDID display in the organization directory',
'Recognizes Fire Department, Combined Fire and EMS, and Fire Suppression capability records\nKeeps state-issued FDID and national NERIS identity separate',
'Prevents duplicate FDIDs within the same state\nPrevents non-fire organizations from receiving an FDID through a forged request',
'FDID changes require organization-management permission and are validated on the server. Organization classification and capabilities do not grant incident access.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE title=VALUES(title),summary=VALUES(summary),status=VALUES(status),additions=VALUES(additions),improvements=VALUES(improvements),fixes=VALUES(fixes),security_notes=VALUES(security_notes),updated_at=NOW();
