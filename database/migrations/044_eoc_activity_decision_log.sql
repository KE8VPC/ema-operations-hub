CREATE TABLE IF NOT EXISTS eoc_log_entries (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 activation_id BIGINT UNSIGNED NOT NULL,
 operational_period_id BIGINT UNSIGNED NULL,
 entry_number INT UNSIGNED NOT NULL,
 occurred_at DATETIME NOT NULL,
 category ENUM('activity','decision','coordination','notification','command_direction','safety','resource_update') NOT NULL DEFAULT 'activity',
 summary VARCHAR(190) NOT NULL,
 details TEXT NULL,
 responsible_party VARCHAR(190) NULL,
 incident_id BIGINT UNSIGNED NULL,
 objective_id BIGINT UNSIGNED NULL,
 resource_request_id BIGINT UNSIGNED NULL,
 is_significant TINYINT(1) NOT NULL DEFAULT 0,
 sensitivity ENUM('internal','restricted') NOT NULL DEFAULT 'internal',
 supersedes_entry_id BIGINT UNSIGNED NULL,
 superseded_at DATETIME NULL,
 created_by BIGINT UNSIGNED NOT NULL,
 created_at DATETIME NOT NULL,
 CONSTRAINT eoc_log_activation_fk FOREIGN KEY(activation_id) REFERENCES eoc_activations(id) ON DELETE CASCADE,
 CONSTRAINT eoc_log_period_fk FOREIGN KEY(operational_period_id) REFERENCES operational_periods(id) ON DELETE SET NULL,
 CONSTRAINT eoc_log_incident_fk FOREIGN KEY(incident_id) REFERENCES incidents(id) ON DELETE SET NULL,
 CONSTRAINT eoc_log_objective_fk FOREIGN KEY(objective_id) REFERENCES eoc_operational_objectives(id) ON DELETE SET NULL,
 CONSTRAINT eoc_log_resource_fk FOREIGN KEY(resource_request_id) REFERENCES eoc_resource_requests(id) ON DELETE SET NULL,
 CONSTRAINT eoc_log_supersedes_fk FOREIGN KEY(supersedes_entry_id) REFERENCES eoc_log_entries(id) ON DELETE SET NULL,
 CONSTRAINT eoc_log_creator_fk FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE RESTRICT,
 UNIQUE KEY eoc_log_entry_number_uq(activation_id,entry_number),
 INDEX eoc_log_period_time_idx(operational_period_id,occurred_at),
 INDEX eoc_log_activation_time_idx(activation_id,occurred_at),
 INDEX eoc_log_significant_time_idx(is_significant,superseded_at,occurred_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO changelog_releases(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES('1.3.31','EOC Activity and Decision Log','Adds an append-only, activation- and operational-period-scoped EOC activity and decision log with corrections, linked operational context, print, and CSV export.','ready_for_testing',NULL,'Sequential EOC log entries with occurrence time, category, responsible party, significance, sensitivity, and optional incident, objective, and resource-request links\nAppend-only corrections that supersede an entry without overwriting its history\nPermission-filtered significant entries in live SITREP context\nPrintable activity log and guarded CSV export','Connects essential information, objectives, resources, incidents, and reviewed SITREP context through one chronological operational record','','Organization-scoped EOC management, restricted-entry filtering, CSRF validation, cross-record activation validation, CSV formula-injection protection, immutable correction history, and audit events.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE title=VALUES(title),summary=VALUES(summary),status=VALUES(status),additions=VALUES(additions),improvements=VALUES(improvements),security_notes=VALUES(security_notes),updated_at=NOW();
