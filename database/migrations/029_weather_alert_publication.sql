INSERT INTO changelog_releases(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES('1.3.17','Controlled Public Weather Alerts','Adds administrator-controlled public NWS alert publication and internal acknowledgment tracking.','ready_for_testing',NULL,
'Weather and Alerts 0.2.0-alpha\nExplicit public-home publication switch\nMinimum severity and exact event include/exclude filters\nPer-user internal alert acknowledgment',
'Expired and stale alerts are withheld automatically; public output is bounded to an administrator-selected maximum',
'','Publication is disabled by default. Only active, unexpired alerts from a recent successful NWS poll can appear, and no operational action or outbound notification is triggered.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE title=VALUES(title),summary=VALUES(summary),status=VALUES(status),additions=VALUES(additions),improvements=VALUES(improvements),security_notes=VALUES(security_notes),updated_at=NOW();
