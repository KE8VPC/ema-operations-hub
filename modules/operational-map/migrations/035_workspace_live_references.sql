CREATE TABLE IF NOT EXISTS operational_map_workspace_references (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 workspace_id BIGINT UNSIGNED NOT NULL,
 source_feature_id BIGINT UNSIGNED NOT NULL,
 added_by BIGINT UNSIGNED NOT NULL,
 added_at DATETIME NOT NULL,
 removed_by BIGINT UNSIGNED NULL,
 removed_at DATETIME NULL,
 CONSTRAINT map_workspace_ref_workspace_fk FOREIGN KEY(workspace_id) REFERENCES operational_map_workspaces(id) ON DELETE CASCADE,
 CONSTRAINT map_workspace_ref_feature_fk FOREIGN KEY(source_feature_id) REFERENCES operational_map_features(id) ON DELETE CASCADE,
 CONSTRAINT map_workspace_ref_added_fk FOREIGN KEY(added_by) REFERENCES users(id),
 CONSTRAINT map_workspace_ref_removed_fk FOREIGN KEY(removed_by) REFERENCES users(id),
 UNIQUE KEY map_workspace_ref_source_uq(workspace_id,source_feature_id),
 INDEX map_workspace_ref_active_idx(workspace_id,removed_at,source_feature_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
