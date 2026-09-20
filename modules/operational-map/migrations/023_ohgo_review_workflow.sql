CREATE TABLE IF NOT EXISTS ohgo_provider_actions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 provider_record_id BIGINT UNSIGNED NOT NULL,
 action_type VARCHAR(40) NOT NULL,
 feature_id BIGINT UNSIGNED NULL,
 acted_by BIGINT UNSIGNED NOT NULL,
 acted_at DATETIME NOT NULL,
 notes VARCHAR(500) NULL,
 CONSTRAINT ohgo_action_record_fk FOREIGN KEY(provider_record_id) REFERENCES ohgo_provider_records(id) ON DELETE CASCADE,
 CONSTRAINT ohgo_action_feature_fk FOREIGN KEY(feature_id) REFERENCES operational_map_features(id) ON DELETE SET NULL,
 CONSTRAINT ohgo_action_user_fk FOREIGN KEY(acted_by) REFERENCES users(id) ON DELETE RESTRICT,
 UNIQUE KEY ohgo_record_action_uq(provider_record_id),
 INDEX ohgo_action_feature_idx(feature_id),
 INDEX ohgo_action_time_idx(acted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO changelog_releases(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at) VALUES
('Mapping-1.18.0-alpha','OHGO provider review workflow','Authorized staff can deliberately convert a cached OHGO traffic record into a locally managed road closure.','ready_for_testing',NULL,'Provider review list, prefilled local-closure workflow, source provenance, and duplicate-conversion ledger.','OHGO records remain external context until a user selects an owning agency and explicitly saves a local record.','','No automatic incident, closure, EOC or public-notice creation. Existing organization and incident permissions remain authoritative.',0,0,NOW(),NOW()) ON DUPLICATE KEY UPDATE title=VALUES(title),summary=VALUES(summary),status=VALUES(status),additions=VALUES(additions),improvements=VALUES(improvements),fixes=VALUES(fixes),security_notes=VALUES(security_notes),updated_at=NOW();
