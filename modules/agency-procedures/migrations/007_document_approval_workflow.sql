ALTER TABLE help_local_procedures
 ADD COLUMN approved_revision_number INT UNSIGNED NULL AFTER revision,
 ADD COLUMN submitted_by BIGINT UNSIGNED NULL AFTER approved_revision_number,
 ADD COLUMN submitted_at DATETIME NULL AFTER submitted_by,
 ADD CONSTRAINT document_submitter_fk FOREIGN KEY(submitted_by) REFERENCES users(id) ON DELETE SET NULL,
 ADD INDEX document_workflow_idx(organization_id,status,submitted_at);

UPDATE help_local_procedures
SET approved_revision_number=revision
WHERE status IN ('published','approved') AND approved_revision_number IS NULL;

CREATE TABLE IF NOT EXISTS document_library_workflow_events (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 document_id BIGINT UNSIGNED NOT NULL,
 revision_number INT UNSIGNED NOT NULL,
 from_status VARCHAR(40) NOT NULL,
 to_status VARCHAR(40) NOT NULL,
 reason VARCHAR(1000) NULL,
 acted_by BIGINT UNSIGNED NULL,
 created_at DATETIME NOT NULL,
 CONSTRAINT document_workflow_document_fk FOREIGN KEY(document_id) REFERENCES help_local_procedures(id) ON DELETE CASCADE,
 CONSTRAINT document_workflow_actor_fk FOREIGN KEY(acted_by) REFERENCES users(id) ON DELETE SET NULL,
 INDEX document_workflow_history_idx(document_id,created_at,id),
 INDEX document_workflow_queue_idx(to_status,created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE document_library_files
 ADD COLUMN revision_number INT UNSIGNED NULL AFTER organization_id,
 ADD INDEX document_file_revision_idx(document_id,revision_number,created_at);
