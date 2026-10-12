CREATE TABLE IF NOT EXISTS river_gauge_snapshots (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 organization_id BIGINT UNSIGNED NOT NULL,
 station_id BIGINT UNSIGNED NOT NULL,
 incident_id BIGINT UNSIGNED NULL,
 title VARCHAR(190) NOT NULL,
 notes VARCHAR(2000) NOT NULL DEFAULT '',
 is_restricted TINYINT(1) NOT NULL DEFAULT 0,
 snapshot_json LONGTEXT NOT NULL,
 snapshot_sha256 CHAR(64) NOT NULL,
 captured_by BIGINT UNSIGNED NULL,
 captured_at DATETIME NOT NULL,
 CONSTRAINT river_snapshot_org FOREIGN KEY(organization_id) REFERENCES organizations(id) ON DELETE CASCADE,
 CONSTRAINT river_snapshot_incident FOREIGN KEY(incident_id) REFERENCES incidents(id) ON DELETE SET NULL,
 CONSTRAINT river_snapshot_user FOREIGN KEY(captured_by) REFERENCES users(id) ON DELETE SET NULL,
 INDEX river_snapshot_station(station_id,id),
 INDEX river_snapshot_incident_idx(incident_id,id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
