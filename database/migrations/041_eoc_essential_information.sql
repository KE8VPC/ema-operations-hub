CREATE TABLE IF NOT EXISTS eoc_essential_information (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 activation_id BIGINT UNSIGNED NOT NULL,
 operational_period_id BIGINT UNSIGNED NULL,
 category VARCHAR(80) NOT NULL,
 title VARCHAR(190) NOT NULL,
 current_value TEXT NULL,
 status ENUM('needed','monitoring','verified','not_applicable') NOT NULL DEFAULT 'needed',
 source_name VARCHAR(255) NULL,
 source_at DATETIME NULL,
 verified_at DATETIME NULL,
 assigned_to VARCHAR(190) NULL,
 sensitivity ENUM('internal','restricted') NOT NULL DEFAULT 'internal',
 notes TEXT NULL,
 created_by BIGINT UNSIGNED NOT NULL,
 updated_by BIGINT UNSIGNED NOT NULL,
 created_at DATETIME NOT NULL,
 updated_at DATETIME NOT NULL,
 CONSTRAINT eoc_eei_activation_fk FOREIGN KEY(activation_id) REFERENCES eoc_activations(id) ON DELETE CASCADE,
 CONSTRAINT eoc_eei_period_fk FOREIGN KEY(operational_period_id) REFERENCES operational_periods(id) ON DELETE SET NULL,
 CONSTRAINT eoc_eei_creator_fk FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE RESTRICT,
 CONSTRAINT eoc_eei_updater_fk FOREIGN KEY(updated_by) REFERENCES users(id) ON DELETE RESTRICT,
 INDEX eoc_eei_activation_status_idx(activation_id,status),
 INDEX eoc_eei_period_idx(operational_period_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO changelog_releases(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES('1.3.28','EOC Essential Information Tracker','Adds an operational-period-aware Essential Elements of Information tracker for authorized EOC coordination and reviewed SITREP context.','ready_for_testing',NULL,'Per-activation EEI records with category, owner, status, source, source time, operational period, sensitivity, and notes\nVerified, monitoring, needed, and not-applicable states\nRead-only EEI context in linked situation reports','Supports structured NIMS-aligned information management without representing the local SITREP as FEMA ICS 209','','Organization-scoped EOC management, restricted-information filtering, CSRF validation, server-side field validation, and audit events.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE title=VALUES(title),summary=VALUES(summary),status=VALUES(status),additions=VALUES(additions),improvements=VALUES(improvements),security_notes=VALUES(security_notes),updated_at=NOW();
