CREATE TABLE IF NOT EXISTS eoc_staffing_assignments (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 activation_id BIGINT UNSIGNED NOT NULL,
 operational_period_id BIGINT UNSIGNED NULL,
 organization_id BIGINT UNSIGNED NOT NULL,
 user_id BIGINT UNSIGNED NULL,
 person_name VARCHAR(190) NOT NULL,
 position_title VARCHAR(190) NOT NULL,
 section_name VARCHAR(100) NULL,
 status ENUM('assigned','checked_in','released','cancelled') NOT NULL DEFAULT 'assigned',
 location_mode ENUM('physical','virtual','field','hybrid') NOT NULL DEFAULT 'physical',
 work_location VARCHAR(255) NULL,
 contact_method VARCHAR(255) NULL,
 check_in_at DATETIME NULL,
 release_at DATETIME NULL,
 handoff_notes TEXT NULL,
 sensitivity ENUM('internal','restricted') NOT NULL DEFAULT 'internal',
 created_by BIGINT UNSIGNED NOT NULL,
 updated_by BIGINT UNSIGNED NOT NULL,
 created_at DATETIME NOT NULL,
 updated_at DATETIME NOT NULL,
 CONSTRAINT eoc_staff_activation_fk FOREIGN KEY(activation_id) REFERENCES eoc_activations(id) ON DELETE CASCADE,
 CONSTRAINT eoc_staff_period_fk FOREIGN KEY(operational_period_id) REFERENCES operational_periods(id) ON DELETE SET NULL,
 CONSTRAINT eoc_staff_organization_fk FOREIGN KEY(organization_id) REFERENCES organizations(id) ON DELETE RESTRICT,
 CONSTRAINT eoc_staff_user_fk FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL,
 CONSTRAINT eoc_staff_creator_fk FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE RESTRICT,
 CONSTRAINT eoc_staff_updater_fk FOREIGN KEY(updated_by) REFERENCES users(id) ON DELETE RESTRICT,
 INDEX eoc_staff_activation_status_idx(activation_id,status),
 INDEX eoc_staff_period_status_idx(operational_period_id,status),
 INDEX eoc_staff_organization_idx(organization_id),
 INDEX eoc_staff_user_idx(user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO changelog_releases(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES('1.3.32','EOC Staffing, Positions, and Assignments','Adds activation- and operational-period-aware EOC staffing rosters with organization affiliation, work mode, check-in, release, and handoff context.','ready_for_testing',NULL,'EOC staffing assignments for registered users and external personnel\nPosition, section, organization, operational-period, location-mode, contact, check-in, release, status, sensitivity, and handoff tracking\nPermission-filtered current staffing in live SITREP context\nPrintable staffing roster','Provides a structured staffing picture while retaining flexible local position and section terminology','','Organization-scoped EOC management, active organization and membership validation, restricted-roster filtering, CSRF validation, server-side field and time validation, and creation/update audit events.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE title=VALUES(title),summary=VALUES(summary),status=VALUES(status),additions=VALUES(additions),improvements=VALUES(improvements),security_notes=VALUES(security_notes),updated_at=NOW();
