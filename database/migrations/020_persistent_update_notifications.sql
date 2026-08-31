INSERT INTO changelog_releases(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES('1.3.10','Persistent Update Notifications','Makes pending Core and module database updates visible to System Administrators throughout the application instead of only on the dashboard.','ready_for_testing',NULL,
'Persistent System Administrator update banner\nCore and module pending-update counts in the System navigation',
'Separates links to Core System updates and module migrations\nCaches the Core pending-migration scan for the current request',
'Shows update status outside the dashboard\nIncludes pending module migrations in the notification\nWarns when update status cannot be fully verified',
'Only System Administrators receive detailed update controls. Non-administrators continue to receive a generic dashboard warning when Core migrations are pending.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE title=VALUES(title),summary=VALUES(summary),status=VALUES(status),additions=VALUES(additions),improvements=VALUES(improvements),fixes=VALUES(fixes),security_notes=VALUES(security_notes),updated_at=NOW();
