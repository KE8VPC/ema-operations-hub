INSERT INTO changelog_releases(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES('1.3.18','Weather Situational Awareness','Adds permission-aware internal NWS alert tiles to configured situational-awareness dashboard profiles.','ready_for_testing',NULL,
'Weather and Alerts 0.3.0-alpha dashboard data contract\nSituational Awareness 0.4.0-alpha internal weather tile type\nActive alert count, highest severity, summaries, and normal/stale/unavailable states',
'Administrators select the internal weather tile per dashboard profile without configuring an external URL; existing external tiles and sources remain unchanged',
'','Dashboard tiles enforce both Situational Awareness access and Weather and Alerts view permission. Integration is read-only and does not create incidents, change EOC status, publish alerts, or send notifications.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE title=VALUES(title),summary=VALUES(summary),status=VALUES(status),additions=VALUES(additions),improvements=VALUES(improvements),security_notes=VALUES(security_notes),updated_at=NOW();
