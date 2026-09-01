UPDATE changelog_releases
SET status='released',release_date=COALESCE(release_date,'2026-08-31'),is_public=1,updated_at=NOW()
WHERE version IN('1.3.8','1.3.9','1.3.10');

INSERT INTO changelog_releases(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES('1.3.11','Administrator Update Confirmations and Mapping Compatibility','Finalizes the accepted 1.3.8 through 1.3.10 upgrade line with hosted MySQL compatibility for Operational Mapping and simpler confirmed administrator update controls.','released','2026-08-31',
'Confirmation prompts for Core updates and module migration, activation, and deactivation actions',
'Removes repeated password entry from authorized module update and state controls\nRetains the required audited reason for module deactivation\nRecords hosted acceptance of Core 1.3.8 through 1.3.10 and Operational Mapping 1.1.0-beta',
'Renames the Operational Mapping import sequence column to avoid the reserved MySQL ROW_NUMBER keyword\nAllows failed migration 003 to retry safely after its earlier tables were partially created',
'Authentication, System Administrator or modules.manage authorization, POST-only routing, CSRF validation, compatibility checks, and audit logging remain enforced. Confirmation dialogs are a user-interface safeguard and do not replace server authorization.',1,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE title=VALUES(title),summary=VALUES(summary),status=VALUES(status),release_date=VALUES(release_date),additions=VALUES(additions),improvements=VALUES(improvements),fixes=VALUES(fixes),security_notes=VALUES(security_notes),is_public=VALUES(is_public),updated_at=NOW();
