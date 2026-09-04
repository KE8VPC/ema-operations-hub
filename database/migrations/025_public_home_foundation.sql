INSERT IGNORE INTO permissions(name,slug,description) VALUES
('Manage public home page','settings.public_home','Configure explicitly public home-page content and status publication');

INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug='settings.public_home' WHERE r.slug='system-admin';

INSERT INTO app_settings(setting_key,setting_value,updated_by,updated_at) VALUES
('public_home.enabled','1',NULL,NOW()),
('public_home.eyebrow','Emergency Management',NULL,NOW()),
('public_home.title','EMA Operations Hub',NULL,NOW()),
('public_home.introduction','Preparedness information, emergency contacts, and current public operational status.',NULL,NOW()),
('public_home.notice_title','',NULL,NOW()),
('public_home.notice_text','',NULL,NOW()),
('public_home.contact_phone','',NULL,NOW()),
('public_home.contact_email','',NULL,NOW()),
('public_home.contact_website','',NULL,NOW()),
('public_home.preparedness_url','',NULL,NOW()),
('public_home.show_eoc','0',NULL,NOW()),
('public_home.eoc_level','Normal Operations',NULL,NOW()),
('public_home.eoc_summary','',NULL,NOW()),
('public_home.eoc_color','#198754',NULL,NOW()),
('public_home.eoc_verified_at','',NULL,NOW()),
('public_home.show_weather','0',NULL,NOW()),
('public_home.weather_location','',NULL,NOW()),
('public_home.weather_summary','',NULL,NOW()),
('public_home.weather_updated_at','',NULL,NOW())
ON DUPLICATE KEY UPDATE setting_key=VALUES(setting_key);

INSERT INTO changelog_releases(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES('1.3.14','Public Home and Status Foundation','Adds a configurable, mobile-friendly public entry page with explicit publication controls and a separate authenticated dashboard route.','ready_for_testing',NULL,
'Public home page\nManual public EOC status\nManual weather fallback\nPublic notice, contact, and preparedness links',
'Authenticated dashboard moved to /dashboard\nPublic navigation includes Home, Updates, and Staff sign in',
'','Public fields are explicitly configured and never inferred from restricted operational records.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE title=VALUES(title),summary=VALUES(summary),status=VALUES(status),additions=VALUES(additions),improvements=VALUES(improvements),security_notes=VALUES(security_notes),updated_at=NOW();
