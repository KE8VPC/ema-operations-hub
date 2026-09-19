CREATE TABLE IF NOT EXISTS gis_snapshot_sources (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 catalog_key VARCHAR(30) NOT NULL UNIQUE,
 schedule VARCHAR(20) NOT NULL DEFAULT 'manual',
 enabled TINYINT NOT NULL DEFAULT 0,
 rights_confirmed_by BIGINT UNSIGNED NOT NULL,
 rights_confirmed_at DATETIME NOT NULL,
 rights_note VARCHAR(1000) NOT NULL,
 next_due_at DATETIME NULL,
 active_run_id BIGINT UNSIGNED NULL,
 previous_run_id BIGINT UNSIGNED NULL,
 last_request_at DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS gis_snapshot_runs (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 source_id BIGINT UNSIGNED NOT NULL,
 state VARCHAR(25) NOT NULL DEFAULT 'metadata',
 metadata_json MEDIUMTEXT NULL,
 ids_json MEDIUMTEXT NULL,
 cursor_position INT UNSIGNED NOT NULL DEFAULT 0,
 stored_bytes BIGINT UNSIGNED NOT NULL DEFAULT 0,
 attempts INT UNSIGNED NOT NULL DEFAULT 0,
 next_attempt_at DATETIME NULL,
 last_error VARCHAR(1000) NULL,
 created_at DATETIME NOT NULL,
 completed_at DATETIME NULL,
 approved_by BIGINT UNSIGNED NULL,
 approved_at DATETIME NULL,
 INDEX gis_run_source_state(source_id,state)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS gis_snapshot_features (
 run_id BIGINT UNSIGNED NOT NULL,
 object_id BIGINT UNSIGNED NOT NULL,
 feature_json MEDIUMTEXT NOT NULL,
 sha256 CHAR(64) NOT NULL,
 PRIMARY KEY(run_id,object_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO scheduled_jobs(job_key,display_name,interval_seconds,is_enabled,allow_pseudo_cron,next_run_at,updated_at)
VALUES('gis_snapshot_step','GIS snapshot importer (one throttled step)',60,0,0,NULL,NOW())
ON DUPLICATE KEY UPDATE job_key=job_key;
INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('Mapping 1.5.0-alpha','Progressive GIS snapshot importer','Administrative county snapshot import and sync foundation. Map overlay display remains a separate phase.','ready_for_testing',NULL,'Throttled resumable imports, manual and quarterly or semiannual updates, review comparisons, approval, rollback, and protected GeoJSON download.','Existing approved snapshots remain available during refresh.','','System Administrator only. Fixed source catalog, permission attestation, CSRF confirmation, bounded requests, minimal attributes, and disabled-by-default scheduling.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
