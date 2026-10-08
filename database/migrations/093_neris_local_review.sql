-- Local review history; no external approval or transmission status.
CREATE TABLE IF NOT EXISTS neris_report_reviews (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 neris_report_id BIGINT UNSIGNED NOT NULL,
 snapshot_id BIGINT UNSIGNED NOT NULL,
 action VARCHAR(30) NOT NULL,
 content_sha256 CHAR(64) NOT NULL,
 notes TEXT NULL,
 created_by BIGINT UNSIGNED NOT NULL,
 created_at DATETIME NOT NULL,
 CONSTRAINT neris_review_report_fk FOREIGN KEY(neris_report_id) REFERENCES neris_reports(id) ON DELETE RESTRICT,
 CONSTRAINT neris_review_snapshot_fk FOREIGN KEY(snapshot_id) REFERENCES neris_report_snapshots(id) ON DELETE RESTRICT,
 CONSTRAINT neris_review_user_fk FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE RESTRICT,
 INDEX neris_review_report_idx(neris_report_id,id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
