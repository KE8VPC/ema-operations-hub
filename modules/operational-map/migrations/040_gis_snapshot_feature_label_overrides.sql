CREATE TABLE IF NOT EXISTS gis_snapshot_feature_label_overrides (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 run_id BIGINT UNSIGNED NOT NULL,
 object_id BIGINT UNSIGNED NOT NULL,
 primary_label VARCHAR(190) NULL,
 secondary_label VARCHAR(190) NULL,
 updated_by BIGINT UNSIGNED NOT NULL,
 updated_at DATETIME NOT NULL,
 UNIQUE KEY gis_snapshot_feature_label_override_unique(run_id,object_id),
 CONSTRAINT gis_snapshot_feature_label_override_run_fk FOREIGN KEY(run_id) REFERENCES gis_snapshot_runs(id) ON DELETE CASCADE,
 CONSTRAINT gis_snapshot_feature_label_override_user_fk FOREIGN KEY(updated_by) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
