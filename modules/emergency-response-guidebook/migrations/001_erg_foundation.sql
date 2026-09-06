CREATE TABLE IF NOT EXISTS erg_editions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 edition_key VARCHAR(50) NOT NULL UNIQUE,
 title VARCHAR(255) NOT NULL,
 edition_year SMALLINT UNSIGNED NOT NULL,
 language_code VARCHAR(10) NOT NULL DEFAULT 'en',
 publisher VARCHAR(500) NOT NULL,
 official_url VARCHAR(1000) NOT NULL,
 source_sha256 CHAR(64) NOT NULL,
 pdf_page_count SMALLINT UNSIGNED NOT NULL,
 source_status ENUM('verification_needed','ready_for_testing','current','superseded','withdrawn') NOT NULL DEFAULT 'verification_needed',
 is_enabled TINYINT(1) NOT NULL DEFAULT 1,
 verified_by BIGINT UNSIGNED NULL,
 verified_at DATETIME NULL,
 verification_notes TEXT NULL,
 created_at DATETIME NOT NULL,
 updated_at DATETIME NOT NULL,
 CONSTRAINT erg_edition_verifier_fk FOREIGN KEY(verified_by) REFERENCES users(id) ON DELETE SET NULL,
 INDEX erg_edition_status_idx(source_status,is_enabled)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS erg_guides (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 edition_id BIGINT UNSIGNED NOT NULL,
 guide_number SMALLINT UNSIGNED NOT NULL,
 title VARCHAR(500) NOT NULL,
 guidance_text MEDIUMTEXT NOT NULL,
 first_pdf_page SMALLINT UNSIGNED NOT NULL,
 first_printed_page SMALLINT UNSIGNED NOT NULL,
 source_hash CHAR(64) NOT NULL,
 is_enabled TINYINT(1) NOT NULL DEFAULT 1,
 created_at DATETIME NOT NULL,
 updated_at DATETIME NOT NULL,
 UNIQUE KEY erg_guide_edition_number_uq(edition_id,guide_number),
 CONSTRAINT erg_guide_edition_fk FOREIGN KEY(edition_id) REFERENCES erg_editions(id) ON DELETE RESTRICT,
 INDEX erg_guide_number_idx(guide_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS erg_materials (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 edition_id BIGINT UNSIGNED NOT NULL,
 material_key CHAR(64) NOT NULL,
 un_na_number VARCHAR(10) NOT NULL,
 material_name VARCHAR(1000) NOT NULL,
 normalized_name VARCHAR(1000) NOT NULL,
 guide_number SMALLINT UNSIGNED NOT NULL,
 polymerization_hazard TINYINT(1) NOT NULL DEFAULT 0,
 green_table_applicable TINYINT(1) NOT NULL DEFAULT 0,
 pdf_page SMALLINT UNSIGNED NOT NULL,
 printed_page SMALLINT UNSIGNED NOT NULL,
 is_enabled TINYINT(1) NOT NULL DEFAULT 1,
 created_at DATETIME NOT NULL,
 updated_at DATETIME NOT NULL,
 UNIQUE KEY erg_material_key_uq(edition_id,material_key),
 CONSTRAINT erg_material_edition_fk FOREIGN KEY(edition_id) REFERENCES erg_editions(id) ON DELETE RESTRICT,
 INDEX erg_material_un_idx(un_na_number),
 INDEX erg_material_guide_idx(guide_number),
 INDEX erg_material_name_idx(normalized_name(190))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS erg_incident_links (
 material_id BIGINT UNSIGNED NOT NULL,
 incident_id BIGINT UNSIGNED NOT NULL,
 edition_label VARCHAR(100) NOT NULL,
 guide_number SMALLINT UNSIGNED NOT NULL,
 material_snapshot VARCHAR(1000) NOT NULL,
 un_na_snapshot VARCHAR(10) NOT NULL,
 operational_notes VARCHAR(1000) NULL,
 linked_by BIGINT UNSIGNED NOT NULL,
 linked_at DATETIME NOT NULL,
 PRIMARY KEY(material_id,incident_id),
 CONSTRAINT erg_link_material_fk FOREIGN KEY(material_id) REFERENCES erg_materials(id) ON DELETE RESTRICT,
 CONSTRAINT erg_link_incident_fk FOREIGN KEY(incident_id) REFERENCES incidents(id) ON DELETE CASCADE,
 CONSTRAINT erg_link_user_fk FOREIGN KEY(linked_by) REFERENCES users(id) ON DELETE RESTRICT,
 INDEX erg_incident_link_idx(incident_id,linked_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS erg_import_runs (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 edition_id BIGINT UNSIGNED NOT NULL,
 source_sha256 CHAR(64) NOT NULL,
 material_count INT UNSIGNED NOT NULL DEFAULT 0,
 guide_count INT UNSIGNED NOT NULL DEFAULT 0,
 validation_status ENUM('pending','pass','warning','failed') NOT NULL DEFAULT 'pending',
 validation_summary TEXT NULL,
 imported_by BIGINT UNSIGNED NULL,
 imported_at DATETIME NOT NULL,
 CONSTRAINT erg_import_edition_fk FOREIGN KEY(edition_id) REFERENCES erg_editions(id) ON DELETE RESTRICT,
 CONSTRAINT erg_import_user_fk FOREIGN KEY(imported_by) REFERENCES users(id) ON DELETE SET NULL,
 INDEX erg_import_edition_idx(edition_id,imported_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS erg_validation_results (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 edition_id BIGINT UNSIGNED NOT NULL,
 check_key VARCHAR(100) NOT NULL,
 status ENUM('pass','warning','failed') NOT NULL,
 expected_value VARCHAR(500) NULL,
 actual_value VARCHAR(500) NULL,
 details TEXT NULL,
 checked_at DATETIME NOT NULL,
 UNIQUE KEY erg_validation_edition_check_uq(edition_id,check_key),
 CONSTRAINT erg_validation_edition_fk FOREIGN KEY(edition_id) REFERENCES erg_editions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO erg_editions(edition_key,title,edition_year,language_code,publisher,official_url,source_sha256,pdf_page_count,source_status,is_enabled,created_at,updated_at)
VALUES('erg-2024-en','2024 Emergency Response Guidebook',2024,'en','U.S. Department of Transportation PHMSA / Transport Canada / SICT Mexico / CIQUIME Argentina','https://www.phmsa.dot.gov/sites/phmsa.dot.gov/files/2024-04/ERG2024-Eng-Web-a.pdf','180eb92e649d1ada7d2f39855da70d5742ff211d6863a8804ed2abb835c96e30',392,'ready_for_testing',1,NOW(),NOW())
ON DUPLICATE KEY UPDATE title=VALUES(title),publisher=VALUES(publisher),official_url=VALUES(official_url),source_sha256=VALUES(source_sha256),pdf_page_count=VALUES(pdf_page_count),updated_at=NOW();

INSERT IGNORE INTO permissions(name,slug,description) VALUES
 ('View ERG references','erg.view','Search and view enabled Emergency Response Guidebook references'),
 ('Link ERG references','erg.link','Link ERG materials to accessible incidents'),
 ('Manage ERG references','erg.manage','Review ERG editions, imports, and validation status'),
 ('Export ERG references','erg.export','Export ERG material index metadata as CSV');
INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug LIKE 'erg.%' WHERE r.slug='system-admin';
