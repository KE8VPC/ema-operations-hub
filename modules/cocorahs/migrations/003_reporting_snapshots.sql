CREATE TABLE IF NOT EXISTS cocorahs_snapshots (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 organization_id INT UNSIGNED NOT NULL,
 incident_id INT UNSIGNED NULL,
 station_number VARCHAR(40) NOT NULL,
 title VARCHAR(190) NOT NULL,
 is_restricted TINYINT(1) NOT NULL DEFAULT 0,
 snapshot_json MEDIUMTEXT NOT NULL,
 snapshot_sha256 CHAR(64) NOT NULL,
 captured_by INT UNSIGNED NOT NULL,
 captured_at DATETIME NOT NULL,
 INDEX cocorahs_snapshot_agency(organization_id,id),
 INDEX cocorahs_snapshot_incident(incident_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
