CREATE TABLE IF NOT EXISTS gpims_inventory_connections (
    organization_id BIGINT UNSIGNED NOT NULL PRIMARY KEY,
    base_url VARCHAR(255) NOT NULL,
    encrypted_token TEXT NOT NULL,
    identity_json TEXT NULL,
    pending_identity VARCHAR(255) NULL,
    snapshot_json MEDIUMTEXT NULL,
    last_synced_at DATETIME NULL,
    last_full_at DATETIME NULL,
    last_error VARCHAR(255) NULL,
    automatic_sync TINYINT(1) NOT NULL DEFAULT 0,
    CONSTRAINT gpims_inventory_connection_agency FOREIGN KEY (organization_id) REFERENCES organizations(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO scheduled_jobs(job_key, display_name, interval_seconds, is_enabled, allow_pseudo_cron, next_run_at, updated_at)
VALUES ('gpims_inventory_sync', 'GPIMS inventory sync', 600, 0, 0, NULL, NOW());
