CREATE TABLE IF NOT EXISTS weather_agency_settings (
 organization_id BIGINT UNSIGNED NOT NULL,
 section_key VARCHAR(30) NOT NULL,
 settings_json TEXT NOT NULL,
 updated_by BIGINT UNSIGNED NULL,
 updated_at DATETIME NOT NULL,
 PRIMARY KEY(organization_id,section_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS weather_station_selections (
 organization_id BIGINT UNSIGNED NOT NULL,
 station_number VARCHAR(40) NOT NULL,
 updated_at DATETIME NOT NULL,
 PRIMARY KEY(organization_id,station_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS weather_snapshots (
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
 INDEX weather_snapshot_agency(organization_id,id),
 UNIQUE KEY weather_native_copy(organization_id,source_kind,source_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS weather_snapshot_links (
 snapshot_id BIGINT UNSIGNED NOT NULL,
 target_type VARCHAR(20) NOT NULL,
 target_id BIGINT UNSIGNED NOT NULL,
 attached_by BIGINT UNSIGNED NULL,
 attached_at DATETIME NOT NULL,
 PRIMARY KEY(snapshot_id,target_type,target_id),
 INDEX weather_evidence_target(target_type,target_id),
 CONSTRAINT weather_evidence_snapshot_fk FOREIGN KEY(snapshot_id) REFERENCES weather_snapshots(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

