CREATE TABLE IF NOT EXISTS utility_snapshots (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 organization_id BIGINT UNSIGNED NOT NULL,
 source_kind VARCHAR(20) NOT NULL,
 source_id BIGINT UNSIGNED NULL,
 title VARCHAR(190) NOT NULL,
 is_restricted TINYINT(1) NOT NULL DEFAULT 0,
 snapshot_json MEDIUMTEXT NOT NULL,
 snapshot_sha256 CHAR(64) NOT NULL,
 created_by BIGINT UNSIGNED NULL,
 captured_at DATETIME NOT NULL,
 CONSTRAINT utility_snapshot_owner_fk FOREIGN KEY(organization_id) REFERENCES organizations(id),
 INDEX utility_snapshot_agency(organization_id,id),
 UNIQUE KEY utility_native_copy(organization_id,source_kind,source_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS utility_snapshot_links (
 snapshot_id BIGINT UNSIGNED NOT NULL,
 target_type VARCHAR(20) NOT NULL,
 target_id BIGINT UNSIGNED NOT NULL,
 attached_by BIGINT UNSIGNED NULL,
 attached_at DATETIME NOT NULL,
 PRIMARY KEY(snapshot_id,target_type,target_id),
 INDEX utility_evidence_target(target_type,target_id),
 CONSTRAINT utility_evidence_snapshot_fk FOREIGN KEY(snapshot_id) REFERENCES utility_snapshots(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

