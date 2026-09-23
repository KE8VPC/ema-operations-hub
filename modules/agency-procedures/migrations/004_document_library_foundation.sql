ALTER TABLE help_local_procedures
 MODIFY COLUMN status ENUM('draft','under_review','published','approved','superseded','archived') NOT NULL DEFAULT 'draft',
 ADD COLUMN document_type VARCHAR(60) NOT NULL DEFAULT 'procedure' AFTER organization_id,
 ADD COLUMN category_id BIGINT UNSIGNED NULL AFTER document_type,
 ADD COLUMN parent_document_id BIGINT UNSIGNED NULL AFTER category_id,
 ADD COLUMN document_code VARCHAR(100) NULL AFTER title,
 ADD COLUMN hierarchy_style ENUM('none','sequential','alphanumeric') NOT NULL DEFAULT 'none' AFTER document_code,
 ADD COLUMN summary TEXT NULL AFTER hierarchy_style,
 ADD COLUMN tags VARCHAR(1000) NULL AFTER body,
 ADD COLUMN visibility ENUM('organization','restricted') NOT NULL DEFAULT 'organization' AFTER tags,
 ADD COLUMN approval_authority VARCHAR(190) NULL AFTER visibility,
 ADD COLUMN effective_date DATE NULL AFTER approval_authority,
 ADD COLUMN review_date DATE NULL AFTER effective_date,
 ADD COLUMN approved_by BIGINT UNSIGNED NULL AFTER review_date,
 ADD COLUMN approved_at DATETIME NULL AFTER approved_by,
 ADD CONSTRAINT document_parent_fk FOREIGN KEY(parent_document_id) REFERENCES help_local_procedures(id) ON DELETE SET NULL,
 ADD CONSTRAINT document_approver_fk FOREIGN KEY(approved_by) REFERENCES users(id) ON DELETE SET NULL,
 ADD INDEX document_catalog_idx(organization_id,document_type,status,title),
 ADD INDEX document_category_idx(category_id,status),
 ADD INDEX document_review_idx(review_date,status);

CREATE TABLE IF NOT EXISTS document_library_categories (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 organization_id BIGINT UNSIGNED NOT NULL,
 parent_id BIGINT UNSIGNED NULL,
 name VARCHAR(190) NOT NULL,
 code VARCHAR(100) NULL,
 hierarchy_style ENUM('sequential','alphanumeric') NOT NULL DEFAULT 'sequential',
 description VARCHAR(1000) NULL,
 sort_order INT NOT NULL DEFAULT 0,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_by BIGINT UNSIGNED NOT NULL,
 updated_by BIGINT UNSIGNED NOT NULL,
 created_at DATETIME NOT NULL,
 updated_at DATETIME NOT NULL,
 CONSTRAINT document_category_org_fk FOREIGN KEY(organization_id) REFERENCES organizations(id) ON DELETE RESTRICT,
 CONSTRAINT document_category_parent_fk FOREIGN KEY(parent_id) REFERENCES document_library_categories(id) ON DELETE RESTRICT,
 CONSTRAINT document_category_creator_fk FOREIGN KEY(created_by) REFERENCES users(id),
 CONSTRAINT document_category_updater_fk FOREIGN KEY(updated_by) REFERENCES users(id),
 UNIQUE KEY document_category_name_uq(organization_id,parent_id,name),
 INDEX document_category_tree_idx(organization_id,parent_id,is_active,sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE help_local_procedures ADD CONSTRAINT document_category_fk FOREIGN KEY(category_id) REFERENCES document_library_categories(id) ON DELETE SET NULL;

CREATE TABLE IF NOT EXISTS document_library_revisions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 document_id BIGINT UNSIGNED NOT NULL,
 revision_number INT UNSIGNED NOT NULL,
 title VARCHAR(190) NOT NULL,
 body MEDIUMTEXT NOT NULL,
 metadata_json MEDIUMTEXT NOT NULL,
 change_note VARCHAR(1000) NULL,
 created_by BIGINT UNSIGNED NULL,
 created_at DATETIME NOT NULL,
 CONSTRAINT document_revision_document_fk FOREIGN KEY(document_id) REFERENCES help_local_procedures(id) ON DELETE CASCADE,
 CONSTRAINT document_revision_user_fk FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE SET NULL,
 UNIQUE KEY document_revision_uq(document_id,revision_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS document_library_files (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 document_id BIGINT UNSIGNED NOT NULL,
 organization_id BIGINT UNSIGNED NOT NULL,
 original_name VARCHAR(255) NOT NULL,
 stored_name VARCHAR(255) NOT NULL,
 mime_type VARCHAR(190) NOT NULL,
 size_bytes BIGINT UNSIGNED NOT NULL,
 sha256 CHAR(64) NOT NULL,
 caption VARCHAR(500) NULL,
 uploaded_by BIGINT UNSIGNED NOT NULL,
 created_at DATETIME NOT NULL,
 CONSTRAINT document_file_document_fk FOREIGN KEY(document_id) REFERENCES help_local_procedures(id) ON DELETE CASCADE,
 CONSTRAINT document_file_org_fk FOREIGN KEY(organization_id) REFERENCES organizations(id) ON DELETE RESTRICT,
 CONSTRAINT document_file_user_fk FOREIGN KEY(uploaded_by) REFERENCES users(id),
 INDEX document_file_document_idx(document_id,created_at),
 INDEX document_file_hash_idx(sha256)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO document_library_revisions(document_id,revision_number,title,body,metadata_json,change_note,created_by,created_at)
SELECT id,revision,title,body,JSON_OBJECT('document_type','procedure','status',status,'visibility','organization'),'Imported from existing Procedures record',updated_by,updated_at FROM help_local_procedures;
