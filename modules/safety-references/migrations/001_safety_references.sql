CREATE TABLE IF NOT EXISTS safety_reference_catalogs (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 catalog_key VARCHAR(100) NOT NULL UNIQUE,
 name VARCHAR(200) NOT NULL,
 publisher VARCHAR(200) NOT NULL,
 official_url VARCHAR(1000) NOT NULL,
 description TEXT NULL,
 is_enabled TINYINT(1) NOT NULL DEFAULT 1,
 created_at DATETIME NOT NULL,
 updated_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS safety_references (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 catalog_id BIGINT UNSIGNED NOT NULL,
 reference_key VARCHAR(150) NOT NULL,
 title VARCHAR(500) NOT NULL,
 edition VARCHAR(100) NULL,
 revision_label VARCHAR(150) NULL,
 method_number VARCHAR(50) NULL,
 cas_number VARCHAR(50) NULL,
 analytes TEXT NULL,
 sampling_medium VARCHAR(255) NULL,
 technique VARCHAR(255) NULL,
 keywords TEXT NULL,
 summary TEXT NULL,
 official_url VARCHAR(1000) NOT NULL,
 source_status ENUM('current','supported_legacy','superseded','withdrawn','verification_needed') NOT NULL DEFAULT 'verification_needed',
 published_on DATE NULL,
 last_verified_at DATETIME NULL,
 last_verified_by BIGINT UNSIGNED NULL,
 verification_notes TEXT NULL,
 is_enabled TINYINT(1) NOT NULL DEFAULT 1,
 created_by BIGINT UNSIGNED NOT NULL,
 updated_by BIGINT UNSIGNED NOT NULL,
 created_at DATETIME NOT NULL,
 updated_at DATETIME NOT NULL,
 UNIQUE KEY safety_reference_catalog_key_uq(catalog_id,reference_key),
 INDEX safety_reference_method_idx(method_number),
 INDEX safety_reference_cas_idx(cas_number),
 INDEX safety_reference_status_idx(is_enabled,source_status),
 CONSTRAINT safety_reference_catalog_fk FOREIGN KEY(catalog_id) REFERENCES safety_reference_catalogs(id) ON DELETE RESTRICT,
 CONSTRAINT safety_reference_verified_by_fk FOREIGN KEY(last_verified_by) REFERENCES users(id) ON DELETE SET NULL,
 CONSTRAINT safety_reference_created_by_fk FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE RESTRICT,
 CONSTRAINT safety_reference_updated_by_fk FOREIGN KEY(updated_by) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS safety_reference_incidents (
 safety_reference_id BIGINT UNSIGNED NOT NULL,
 incident_id BIGINT UNSIGNED NOT NULL,
 linked_by BIGINT UNSIGNED NOT NULL,
 link_note VARCHAR(500) NULL,
 linked_at DATETIME NOT NULL,
 PRIMARY KEY(safety_reference_id,incident_id),
 CONSTRAINT safety_reference_incident_reference_fk FOREIGN KEY(safety_reference_id) REFERENCES safety_references(id) ON DELETE CASCADE,
 CONSTRAINT safety_reference_incident_incident_fk FOREIGN KEY(incident_id) REFERENCES incidents(id) ON DELETE CASCADE,
 CONSTRAINT safety_reference_incident_user_fk FOREIGN KEY(linked_by) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS safety_reference_verifications (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 safety_reference_id BIGINT UNSIGNED NOT NULL,
 verified_by BIGINT UNSIGNED NOT NULL,
 source_status ENUM('current','supported_legacy','superseded','withdrawn','verification_needed') NOT NULL,
 official_url VARCHAR(1000) NOT NULL,
 notes TEXT NOT NULL,
 verified_at DATETIME NOT NULL,
 CONSTRAINT safety_reference_verification_reference_fk FOREIGN KEY(safety_reference_id) REFERENCES safety_references(id) ON DELETE CASCADE,
 CONSTRAINT safety_reference_verification_user_fk FOREIGN KEY(verified_by) REFERENCES users(id) ON DELETE RESTRICT,
 INDEX safety_reference_verification_idx(safety_reference_id,verified_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO safety_reference_catalogs(catalog_key,name,publisher,official_url,description,is_enabled,created_at,updated_at)
VALUES('niosh-nmam','NIOSH Manual of Analytical Methods (NMAM)','CDC / National Institute for Occupational Safety and Health','https://www.cdc.gov/niosh/nmam/','Authoritative sampling and analytical method references. The catalog is intentionally empty until records are reviewed and added by an administrator.',1,NOW(),NOW())
ON DUPLICATE KEY UPDATE name=VALUES(name),publisher=VALUES(publisher),official_url=VALUES(official_url),description=VALUES(description),updated_at=NOW();

INSERT IGNORE INTO permissions(name,slug,description) VALUES
('View safety references','safety_references.view','Search and view enabled safety-reference records'),
('Link safety references','safety_references.link','Link approved safety references to accessible incidents'),
('Manage safety references','safety_references.manage','Create, edit, activate, and deactivate safety-reference records'),
('Verify safety references','safety_references.verify','Record authoritative-source verification decisions'),
('Export safety references','safety_references.export','Export safety-reference catalog metadata as CSV');
INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug LIKE 'safety_references.%' WHERE r.slug='system-admin';
