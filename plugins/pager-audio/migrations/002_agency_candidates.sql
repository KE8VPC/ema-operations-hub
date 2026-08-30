CREATE TABLE IF NOT EXISTS pager_agency_candidates (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,filename_key VARCHAR(190) NOT NULL,normalized_key VARCHAR(190) NOT NULL,suggested_name VARCHAR(190) NOT NULL,status VARCHAR(40) NOT NULL DEFAULT 'pending',candidate_type VARCHAR(40) NULL,first_detected_at DATETIME NOT NULL,last_detected_at DATETIME NOT NULL,detection_count INT UNSIGNED NOT NULL DEFAULT 1,sample_audio_id BIGINT UNSIGNED NULL,approved_organization_id BIGINT UNSIGNED NULL,approved_rule_id BIGINT UNSIGNED NULL,reviewed_by BIGINT UNSIGNED NULL,reviewed_at DATETIME NULL,review_notes VARCHAR(500) NULL,created_at DATETIME NOT NULL,updated_at DATETIME NOT NULL,
 CONSTRAINT pager_candidate_org_fk FOREIGN KEY(approved_organization_id) REFERENCES organizations(id) ON DELETE SET NULL,CONSTRAINT pager_candidate_rule_fk FOREIGN KEY(approved_rule_id) REFERENCES pager_mp3_rules(id) ON DELETE SET NULL,CONSTRAINT pager_candidate_reviewer_fk FOREIGN KEY(reviewed_by) REFERENCES users(id) ON DELETE SET NULL,
 UNIQUE KEY pager_candidate_normalized_unique(normalized_key),INDEX pager_candidate_status_idx(status,last_detected_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SET @pager_candidate_column=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='pager_audio_files' AND COLUMN_NAME='agency_candidate_id');
SET @pager_candidate_sql=IF(@pager_candidate_column=0,'ALTER TABLE pager_audio_files ADD COLUMN agency_candidate_id BIGINT UNSIGNED NULL AFTER pager_rule_id, ADD INDEX pager_audio_candidate_idx(agency_candidate_id)','SELECT 1');
PREPARE pager_candidate_statement FROM @pager_candidate_sql;
EXECUTE pager_candidate_statement;
DEALLOCATE PREPARE pager_candidate_statement;
INSERT IGNORE INTO role_permissions(role_id,permission_id) SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug='pager_audio.view' WHERE r.slug IN('agency-admin','operator','viewer');
