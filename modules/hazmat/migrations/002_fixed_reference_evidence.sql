CREATE TABLE IF NOT EXISTS hazmat_reference_copies (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 organization_id BIGINT UNSIGNED NOT NULL,
 target_type VARCHAR(12) NOT NULL,
 target_id BIGINT UNSIGNED NOT NULL,
 source_row_id VARCHAR(80) NOT NULL,
 is_restricted TINYINT(1) NOT NULL DEFAULT 0,
 snapshot_json MEDIUMTEXT NOT NULL,
 snapshot_sha256 CHAR(64) NOT NULL,
 captured_by BIGINT UNSIGNED NULL,
 captured_at DATETIME NOT NULL,
 removed_by BIGINT UNSIGNED NULL,
 removed_at DATETIME NULL,
 INDEX hazmat_copy_target(target_type,target_id,removed_at),
 INDEX hazmat_copy_owner(organization_id,id),
 CONSTRAINT hazmat_copy_owner_fk FOREIGN KEY(organization_id) REFERENCES organizations(id),
 CONSTRAINT hazmat_copy_creator_fk FOREIGN KEY(captured_by) REFERENCES users(id) ON DELETE SET NULL,
 CONSTRAINT hazmat_copy_remover_fk FOREIGN KEY(removed_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO permissions(name,slug,description) VALUES
 ('Attach HazMat reference evidence','hazmat.link','Save and remove fixed chemical references on records the user can contribute to');
INSERT IGNORE INTO role_permissions(role_id,permission_id)
 SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug='hazmat.link'
 WHERE r.slug IN ('system-admin','agency-admin');
