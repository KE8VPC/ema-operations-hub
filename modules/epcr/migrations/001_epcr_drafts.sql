CREATE TABLE IF NOT EXISTS epcr_drafts (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 organization_id BIGINT UNSIGNED NOT NULL,
 run_number VARCHAR(100) NOT NULL,
 unit_name VARCHAR(100) NOT NULL,
 response_started_at DATETIME NULL,
 response_ended_at DATETIME NULL,
 disposition VARCHAR(40) NOT NULL DEFAULT 'not_set',
 external_reference VARCHAR(190) NOT NULL DEFAULT '',
 revision INT UNSIGNED NOT NULL DEFAULT 1,
 created_by BIGINT UNSIGNED NOT NULL,
 updated_by BIGINT UNSIGNED NOT NULL,
 created_at DATETIME NOT NULL,
 updated_at DATETIME NOT NULL,
 INDEX epcr_agency_updated(organization_id,updated_at),
 INDEX epcr_run_number(run_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
UPDATE permissions SET name='View ePCR drafts',description='View agency-scoped initial non-clinical ePCR drafts' WHERE slug='epcr.view';
INSERT IGNORE INTO permissions(name,slug,description) VALUES ('Manage ePCR drafts','epcr.manage','Create, edit and delete agency-scoped non-clinical ePCR drafts');
INSERT IGNORE INTO role_permissions(role_id,permission_id) SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug='epcr.manage' WHERE r.slug='system-admin';
