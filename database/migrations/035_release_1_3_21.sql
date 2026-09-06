INSERT INTO changelog_releases(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES('1.3.21','Enrollment, Installer, Navigation, and Map Controls','Adds local QR-assisted 2FA enrollment, bundled-module setup during clean installation, consolidated navigation, and focused operational-map selectors.','ready_for_testing',NULL,
'Authenticator enrollment QR code with manual-key fallback\nAutomatic bundled production-module migrations and activation during clean installation\nStation, hydrant, incident, and damage-assessment map selectors',
'Moves Situation Reports under EOC and Field Devices under Damage Assessments\nPreserves imported non-hydrant operational features without displaying them in the ordinary map',
'Removes obsolete map checkboxes and the redundant right-column facility selector',
'Enrollment secrets are rendered into QR codes locally and are not sent to a remote QR image service. Module setup failures remain disabled and are reported for review.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE title=VALUES(title),summary=VALUES(summary),status=VALUES(status),additions=VALUES(additions),improvements=VALUES(improvements),fixes=VALUES(fixes),security_notes=VALUES(security_notes),updated_at=NOW();
