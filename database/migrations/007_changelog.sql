CREATE TABLE IF NOT EXISTS changelog_releases (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 version VARCHAR(40) NOT NULL,
 title VARCHAR(190) NOT NULL,
 summary TEXT NULL,
 status VARCHAR(30) NOT NULL DEFAULT 'planned',
 release_date DATE NULL,
 additions MEDIUMTEXT NULL,
 improvements MEDIUMTEXT NULL,
 fixes MEDIUMTEXT NULL,
 security_notes MEDIUMTEXT NULL,
 is_public TINYINT(1) NOT NULL DEFAULT 0,
 is_pinned TINYINT(1) NOT NULL DEFAULT 0,
 created_by BIGINT UNSIGNED NULL,
 updated_by BIGINT UNSIGNED NULL,
 created_at DATETIME NOT NULL,
 updated_at DATETIME NOT NULL,
 CONSTRAINT changelog_created_user_fk FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE SET NULL,
 CONSTRAINT changelog_updated_user_fk FOREIGN KEY(updated_by) REFERENCES users(id) ON DELETE SET NULL,
 UNIQUE KEY changelog_version_unique(version),
 INDEX changelog_public_idx(is_public,status,is_pinned,release_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT IGNORE INTO permissions(name,slug,description) VALUES ('Manage changelog','changelog.manage','Create, edit, preview, and publish release notes');
INSERT IGNORE INTO role_permissions(role_id,permission_id) SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug='changelog.manage' WHERE r.slug='system-admin';
INSERT IGNORE INTO changelog_releases(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at) VALUES
('1.2.4','Module Foundation','Introduced the controlled modular-monolith foundation for future operational features and integrations.','released',NULL,'Validated module and plugin manifests\nAdministrator activation and deactivation controls\nModule routes, navigation, permissions, views, migrations, and health checks\nProtected theme boundary\nDeveloper Example module','Generic project branding for use by multiple agencies\nFailure isolation and SSH emergency module recovery','', '',1,0,NOW(),NOW()),
('1.2.3','Login Security','Added authenticator-app two-factor authentication and administrative enrollment safeguards.','released',NULL,'Authenticator-app TOTP\nOne-time recovery codes\nRole-based 2FA policy controls\nAdministrative reset workflow','Session protections and emergency SSH account recovery','','Security implementation details are intentionally excluded from public release notes.',1,0,NOW(),NOW()),
('1.2.2','Operational Records','Expanded incident reporting, record lifecycle controls, and integration foundations.','released',NULL,'Incident narratives and amendment history\nPrintable incident reports\nRecoverable incident and EOC voiding\nEditable footer and revision display\nDurable integration event outbox','Activity corrections and assignment completion','','',1,0,NOW(),NOW()),
('1.2.1','Pager Configuration','Added administrator controls for the planned two-tone pager MP3 ingestion workflow.','released',NULL,'Pager filename-to-agency mappings\nConfigurable incident-generation actions\nImmediate and extended incident-correlation windows\nRecurring pager-test exclusion schedules','','','',1,0,NOW(),NOW()),
('1.2.0','Incidents and EOC','Introduced the initial operational incident and emergency-operations workspace.','released',NULL,'Incident creation and management\nAgency participation and assignments\nIncident timelines and protected attachments\nEOC activations and operational periods\nOperational dashboard','','','',1,0,NOW(),NOW()),
('1.2.5','Changelog and Release Status','Adds a public progress page and controlled administrator release-note publishing.','in_development',NULL,'Public changelog page\nAdministrator release editor\nDraft, testing, development, planned, and released statuses\nPublic visibility and pinned-release controls\nAudit Log pagination','','','',0,1,NOW(),NOW());
