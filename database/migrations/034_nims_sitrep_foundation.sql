CREATE TABLE IF NOT EXISTS situation_reports (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 organization_id BIGINT UNSIGNED NOT NULL,
 report_number VARCHAR(60) NOT NULL UNIQUE,
 title VARCHAR(190) NOT NULL,
 activation_id BIGINT UNSIGNED NULL,
 operational_period_id BIGINT UNSIGNED NULL,
 primary_incident_id BIGINT UNSIGNED NULL,
 workflow_status ENUM('draft','review','approved','superseded') NOT NULL DEFAULT 'draft',
 record_classification VARCHAR(30) NOT NULL DEFAULT 'Operational',
 distribution_classification ENUM('internal','restricted') NOT NULL DEFAULT 'internal',
 period_start DATETIME NOT NULL,
 period_end DATETIME NOT NULL,
 executive_summary LONGTEXT NULL,
 current_situation LONGTEXT NULL,
 impacts LONGTEXT NULL,
 actions_completed LONGTEXT NULL,
 planned_actions LONGTEXT NULL,
 resource_status LONGTEXT NULL,
 unmet_needs LONGTEXT NULL,
 weather_summary LONGTEXT NULL,
 map_reference VARCHAR(1000) NULL,
 distribution_notes TEXT NULL,
 revision_number INT UNSIGNED NOT NULL DEFAULT 1,
 submitted_by BIGINT UNSIGNED NULL,
 submitted_at DATETIME NULL,
 approved_by BIGINT UNSIGNED NULL,
 approved_at DATETIME NULL,
 created_by BIGINT UNSIGNED NOT NULL,
 updated_by BIGINT UNSIGNED NOT NULL,
 created_at DATETIME NOT NULL,
 updated_at DATETIME NOT NULL,
 CONSTRAINT sitrep_org_fk FOREIGN KEY(organization_id) REFERENCES organizations(id) ON DELETE RESTRICT,
 CONSTRAINT sitrep_activation_fk FOREIGN KEY(activation_id) REFERENCES eoc_activations(id) ON DELETE SET NULL,
 CONSTRAINT sitrep_period_fk FOREIGN KEY(operational_period_id) REFERENCES operational_periods(id) ON DELETE SET NULL,
 CONSTRAINT sitrep_incident_fk FOREIGN KEY(primary_incident_id) REFERENCES incidents(id) ON DELETE SET NULL,
 CONSTRAINT sitrep_submitted_fk FOREIGN KEY(submitted_by) REFERENCES users(id) ON DELETE SET NULL,
 CONSTRAINT sitrep_approved_fk FOREIGN KEY(approved_by) REFERENCES users(id) ON DELETE SET NULL,
 CONSTRAINT sitrep_created_fk FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE RESTRICT,
 CONSTRAINT sitrep_updated_fk FOREIGN KEY(updated_by) REFERENCES users(id) ON DELETE RESTRICT,
 INDEX sitrep_org_status_idx(organization_id,workflow_status),
 INDEX sitrep_period_idx(period_start,period_end),
 INDEX sitrep_activation_idx(activation_id),
 INDEX sitrep_incident_idx(primary_incident_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS situation_report_revisions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 situation_report_id BIGINT UNSIGNED NOT NULL,
 revision_number INT UNSIGNED NOT NULL,
 snapshot_json LONGTEXT NOT NULL,
 snapshot_sha256 CHAR(64) NOT NULL,
 change_reason VARCHAR(500) NOT NULL,
 changed_by BIGINT UNSIGNED NOT NULL,
 created_at DATETIME NOT NULL,
 CONSTRAINT sitrep_revision_report_fk FOREIGN KEY(situation_report_id) REFERENCES situation_reports(id) ON DELETE CASCADE,
 CONSTRAINT sitrep_revision_user_fk FOREIGN KEY(changed_by) REFERENCES users(id) ON DELETE RESTRICT,
 UNIQUE KEY sitrep_revision_unique(situation_report_id,revision_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO permissions(name,slug,description) VALUES
('View situation reports','sitreps.view','View accessible situation reports'),
('Create situation reports','sitreps.create','Create situation report drafts for authorized organizations'),
('Update situation reports','sitreps.update','Edit accessible situation report drafts and submit them for review'),
('Approve situation reports','sitreps.approve','Approve reviewed situation reports and return them to draft');
INSERT IGNORE INTO role_permissions(role_id,permission_id) SELECT r.id,p.id FROM roles r CROSS JOIN permissions p WHERE r.slug='system-admin';
INSERT IGNORE INTO role_permissions(role_id,permission_id) SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug IN('sitreps.view','sitreps.create','sitreps.update','sitreps.approve') WHERE r.slug='agency-admin';
INSERT IGNORE INTO role_permissions(role_id,permission_id) SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug IN('sitreps.view','sitreps.create','sitreps.update') WHERE r.slug='operator';
INSERT IGNORE INTO role_permissions(role_id,permission_id) SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug='sitreps.view' WHERE r.slug='viewer';

INSERT INTO changelog_releases(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES('1.3.20','NIMS and Situation Report Foundation','Adds organization-scoped operational situation reports with review, approval, revision history, and printable output.','ready_for_testing',NULL,
'Situation report drafts linked to EOC activations, operational periods, and primary incidents\nStructured current situation, impacts, completed and planned actions, resources, unmet needs, weather, and map references\nReview and approval workflow with immutable revision snapshots\nPrintable situation report output',
'Builds on existing EOC operational periods and organization access rules without claiming FEMA certification or external submission compatibility',
'','Server-side organization and incident authorization, CSRF protection, restricted distribution handling, audited workflow transitions, and immutable pre-change snapshots.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE title=VALUES(title),summary=VALUES(summary),status=VALUES(status),additions=VALUES(additions),improvements=VALUES(improvements),security_notes=VALUES(security_notes),updated_at=NOW();
