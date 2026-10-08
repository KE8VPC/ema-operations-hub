-- Optional report details and immutable local preparation packages; previous drafts and snapshots are preserved.
SET @column_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='neris_reports' AND COLUMN_NAME='additional_details_json');
SET @migration_sql=IF(@column_exists=0,'ALTER TABLE neris_reports ADD COLUMN additional_details_json LONGTEXT NULL','SELECT 1');
PREPARE migration_stmt FROM @migration_sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;

CREATE TABLE IF NOT EXISTS neris_report_packages (
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
 neris_report_id BIGINT UNSIGNED NOT NULL,
 content_sha256 CHAR(64) NOT NULL,
 payload_sha256 CHAR(64) NOT NULL,
 package_json LONGTEXT NOT NULL,
 local_status VARCHAR(30) NOT NULL,
 created_by BIGINT UNSIGNED NOT NULL,
 created_at DATETIME NOT NULL,
 INDEX report_packages (neris_report_id,id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
