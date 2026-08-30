SET @photo_metadata_audit_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='damage_assessment_photos' AND COLUMN_NAME='metadata_updated_at');
SET @photo_metadata_audit_sql=IF(@photo_metadata_audit_exists=0,'ALTER TABLE damage_assessment_photos ADD COLUMN metadata_updated_at DATETIME NULL, ADD COLUMN metadata_updated_by BIGINT UNSIGNED NULL','SELECT 1');
PREPARE photo_metadata_audit_statement FROM @photo_metadata_audit_sql;
EXECUTE photo_metadata_audit_statement;
DEALLOCATE PREPARE photo_metadata_audit_statement;
CREATE TABLE IF NOT EXISTS damage_assessment_reviews (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 assessment_id BIGINT UNSIGNED NOT NULL,
 decision VARCHAR(30) NOT NULL,
 verified_severity VARCHAR(40) NULL,
 review_notes VARCHAR(1000) NULL,
 reviewed_by BIGINT UNSIGNED NULL,
 created_at DATETIME NOT NULL,
 CONSTRAINT damage_review_assessment_fk FOREIGN KEY(assessment_id) REFERENCES damage_assessments(id) ON DELETE CASCADE,
 CONSTRAINT damage_review_user_fk FOREIGN KEY(reviewed_by) REFERENCES users(id) ON DELETE SET NULL,
 INDEX damage_review_assessment_idx(assessment_id,created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO damage_assessment_reviews(assessment_id,decision,verified_severity,review_notes,reviewed_by,created_at)
SELECT d.id,d.status,d.verified_severity,d.review_notes,d.reviewed_by,d.reviewed_at
FROM damage_assessments d
WHERE d.reviewed_at IS NOT NULL AND d.reviewed_by IS NOT NULL
  AND NOT EXISTS(SELECT 1 FROM damage_assessment_reviews r WHERE r.assessment_id=d.id);
