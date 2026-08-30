CREATE TABLE IF NOT EXISTS neris_reports (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  incident_id BIGINT UNSIGNED NOT NULL,
  reporting_entity_id BIGINT UNSIGNED NULL,
  reportability VARCHAR(30) NOT NULL DEFAULT 'not_evaluated',
  workflow_status VARCHAR(30) NOT NULL DEFAULT 'draft',
  schema_version VARCHAR(40) NOT NULL DEFAULT 'unverified-current',
  external_incident_id VARCHAR(100) NULL,
  source_system VARCHAR(60) NOT NULL DEFAULT 'ema_operations_hub',
  source_event_id VARCHAR(120) NULL,
  incident_type_code VARCHAR(100) NULL,
  aid_type_code VARCHAR(100) NULL,
  location_use_code VARCHAR(100) NULL,
  dispatch_at DATETIME NULL,
  arrival_at DATETIME NULL,
  controlled_at DATETIME NULL,
  cleared_at DATETIME NULL,
  actions_tactics_text TEXT NULL,
  casualty_summary TEXT NULL,
  validation_errors LONGTEXT NULL,
  validated_at DATETIME NULL,
  validated_by BIGINT UNSIGNED NULL,
  approved_at DATETIME NULL,
  approved_by BIGINT UNSIGNED NULL,
  created_by BIGINT UNSIGNED NOT NULL,
  updated_by BIGINT UNSIGNED NOT NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL,
  UNIQUE KEY neris_report_incident_uq(incident_id),
  CONSTRAINT neris_report_incident_fk FOREIGN KEY(incident_id) REFERENCES incidents(id) ON DELETE RESTRICT,
  CONSTRAINT neris_report_entity_fk FOREIGN KEY(reporting_entity_id) REFERENCES reporting_system_entities(id) ON DELETE RESTRICT,
  CONSTRAINT neris_report_validator_fk FOREIGN KEY(validated_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT neris_report_approver_fk FOREIGN KEY(approved_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT neris_report_creator_fk FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE RESTRICT,
  CONSTRAINT neris_report_updater_fk FOREIGN KEY(updated_by) REFERENCES users(id) ON DELETE RESTRICT,
  INDEX neris_report_workflow_idx(workflow_status,reportability),
  INDEX neris_report_entity_idx(reporting_entity_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS neris_report_snapshots (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  neris_report_id BIGINT UNSIGNED NOT NULL,
  snapshot_number INT UNSIGNED NOT NULL,
  schema_version VARCHAR(40) NOT NULL,
  payload_json LONGTEXT NOT NULL,
  payload_sha256 CHAR(64) NOT NULL,
  is_schema_verified TINYINT(1) NOT NULL DEFAULT 0,
  created_by BIGINT UNSIGNED NOT NULL,
  created_at DATETIME NOT NULL,
  UNIQUE KEY neris_snapshot_number_uq(neris_report_id,snapshot_number),
  CONSTRAINT neris_snapshot_report_fk FOREIGN KEY(neris_report_id) REFERENCES neris_reports(id) ON DELETE CASCADE,
  CONSTRAINT neris_snapshot_creator_fk FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE RESTRICT,
  INDEX neris_snapshot_hash_idx(payload_sha256)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS neris_value_mappings (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  value_set VARCHAR(100) NOT NULL,
  internal_value VARCHAR(190) NOT NULL,
  external_code VARCHAR(100) NOT NULL,
  external_label VARCHAR(190) NULL,
  schema_version VARCHAR(40) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  verified_at DATETIME NULL,
  verified_by BIGINT UNSIGNED NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL,
  UNIQUE KEY neris_mapping_uq(value_set,internal_value,schema_version),
  CONSTRAINT neris_mapping_verifier_fk FOREIGN KEY(verified_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO permissions(name,slug,description) VALUES
('View NERIS reports','neris_reports.view','View NERIS readiness reports linked to accessible incidents'),
('Edit NERIS reports','neris_reports.edit','Prepare NERIS readiness report drafts for owned incidents'),
('Validate NERIS reports','neris_reports.validate','Run local completeness validation and create snapshots'),
('Approve NERIS reports','neris_reports.approve','Approve future NERIS submissions after validation');
INSERT IGNORE INTO role_permissions(role_id,permission_id) SELECT r.id,p.id FROM roles r CROSS JOIN permissions p WHERE r.slug='system-admin';
INSERT IGNORE INTO role_permissions(role_id,permission_id) SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug IN('neris_reports.view','neris_reports.edit','neris_reports.validate') WHERE r.slug='agency-admin';
INSERT IGNORE INTO role_permissions(role_id,permission_id) SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug IN('neris_reports.view','neris_reports.edit') WHERE r.slug='operator';

INSERT INTO changelog_releases(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES('1.3.4','NERIS Schema-Ready Reporting Foundation','Adds a separate NERIS reportability, reporting-owner, validation, and immutable draft-snapshot workflow without external transmission.','ready_for_testing',NULL,
'NERIS report record linked one-to-one with an operational incident\nReportability and reporting-entity ownership\nVersion-labelled external classification fields\nLocal completeness validation\nImmutable canonical JSON draft snapshots with SHA-256 hashes',
'Operational incidents remain independent from official external reporting\nOfficial codes are stored without hard-coding an unverified vocabulary\nPermissions separate viewing, preparation, validation, and future approval',
'Prevents Pager Audio, Active911, or manual creation from becoming an automatic external submission',
'Snapshots are explicitly marked schema-unverified and non-submittable\nNo OAuth credentials, remote endpoint, background transmission, or PII expansion is included',0,1,NOW(),NOW())
ON DUPLICATE KEY UPDATE title=VALUES(title),summary=VALUES(summary),status=VALUES(status),additions=VALUES(additions),improvements=VALUES(improvements),fixes=VALUES(fixes),security_notes=VALUES(security_notes),updated_at=NOW();
