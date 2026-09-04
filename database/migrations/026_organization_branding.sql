ALTER TABLE organizations
 ADD COLUMN logo_file VARCHAR(255) NULL AFTER website,
 ADD COLUMN logo_mime VARCHAR(50) NULL AFTER logo_file,
 ADD COLUMN logo_updated_at DATETIME NULL AFTER logo_mime,
 ADD COLUMN report_header_text VARCHAR(500) NULL AFTER logo_updated_at,
 ADD COLUMN report_footer_text VARCHAR(500) NULL AFTER report_header_text;

UPDATE changelog_releases SET title='Public Home and Status Foundation',status='released',release_date='2026-09-03',is_public=1,updated_at=NOW() WHERE version='1.3.14';

INSERT INTO app_settings(setting_key,setting_value,updated_by,updated_at) VALUES
('public_home.organization_id','',NULL,NOW()),
('public_home.show_logo','0',NULL,NOW())
ON DUPLICATE KEY UPDATE setting_key=VALUES(setting_key);

INSERT INTO changelog_releases(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES('1.3.15','Organization Branding Foundation','Adds secure organization logos and report identity details to public and printable pages.','released','2026-09-03',
'Validated organization logo upload, replacement, and removal\nConfigurable report header and footer text\nOptional public-home organization branding',
'Incident, EOC, and Damage Assessment printable reports use the owning organization identity',
'','Logo files are randomized, image-validated, size and dimension bounded, stored outside executable code, and served through a controlled application route.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE title=VALUES(title),summary=VALUES(summary),status=VALUES(status),additions=VALUES(additions),improvements=VALUES(improvements),security_notes=VALUES(security_notes),updated_at=NOW();
