SET @column_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='user_organizations' AND COLUMN_NAME='unit_identifier');
SET @migration_sql=IF(@column_exists=0,"ALTER TABLE user_organizations ADD COLUMN unit_identifier VARCHAR(50) NULL AFTER membership_role",'SELECT 1');
PREPARE migration_stmt FROM @migration_sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;

SET @index_exists=(SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='user_organizations' AND INDEX_NAME='user_organization_unit_identifier_uq');
SET @migration_sql=IF(@index_exists=0,"ALTER TABLE user_organizations ADD UNIQUE INDEX user_organization_unit_identifier_uq(organization_id,unit_identifier)",'SELECT 1');
PREPARE migration_stmt FROM @migration_sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;

INSERT INTO changelog_releases(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES('1.3.9','Agency Membership Identifiers','Adds a separate unit, member, badge, or call-sign identifier to each user organization membership and makes it available as a narrative default.','ready_for_testing',NULL,
'Per-agency user membership identifier\nAgency unit/member ID controls for global and delegated user administrators\nNarrative unit/apparatus suggestion from the selected reporting agency membership',
'Supports a different identifier for the same user in each organization\nPreserves manually entered narrative apparatus or unit values',
'Prevents duplicate non-empty membership identifiers inside the same organization\nValidates identifier length and rejects control characters on the server',
'Membership identifiers do not grant permissions or expand agency access. Uniqueness is enforced within each organization and identifier values are not written to audit metadata.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE title=VALUES(title),summary=VALUES(summary),status=VALUES(status),additions=VALUES(additions),improvements=VALUES(improvements),fixes=VALUES(fixes),security_notes=VALUES(security_notes),updated_at=NOW();
