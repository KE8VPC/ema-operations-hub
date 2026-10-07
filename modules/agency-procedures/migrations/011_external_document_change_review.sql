ALTER TABLE help_local_procedures
 MODIFY COLUMN status ENUM('draft','under_review','published','approved','superseded','archived','deleted') NOT NULL DEFAULT 'draft';

CREATE TABLE IF NOT EXISTS document_library_change_requests (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 document_id BIGINT UNSIGNED NOT NULL,
 owner_organization_id BIGINT UNSIGNED NOT NULL,
 reviewer_organization_id BIGINT UNSIGNED NULL,
 base_revision INT UNSIGNED NOT NULL,
 request_type ENUM('revision','deletion') NOT NULL,
 status ENUM('pending','approved','rejected','cancelled','completed') NOT NULL DEFAULT 'pending',
 reason VARCHAR(1000) NOT NULL,
 requested_by BIGINT UNSIGNED NULL,
 requested_at DATETIME NOT NULL,
 reviewed_by BIGINT UNSIGNED NULL,
 reviewed_organization_id BIGINT UNSIGNED NULL,
 review_note VARCHAR(1000) NULL,
 reviewed_at DATETIME NULL,
 completed_at DATETIME NULL,
 CONSTRAINT document_change_document_fk FOREIGN KEY(document_id) REFERENCES help_local_procedures(id) ON DELETE RESTRICT,
 CONSTRAINT document_change_owner_fk FOREIGN KEY(owner_organization_id) REFERENCES organizations(id),
 CONSTRAINT document_change_reviewer_fk FOREIGN KEY(reviewer_organization_id) REFERENCES organizations(id),
 CONSTRAINT document_change_requester_fk FOREIGN KEY(requested_by) REFERENCES users(id) ON DELETE SET NULL,
 CONSTRAINT document_change_actor_fk FOREIGN KEY(reviewed_by) REFERENCES users(id) ON DELETE SET NULL,
 INDEX document_change_queue_idx(status,reviewer_organization_id,requested_at),
 INDEX document_change_document_idx(document_id,base_revision,request_type,status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

UPDATE help_local_procedures p SET approved_revision_number=revision WHERE status IN ('approved','published') AND approved_revision_number IS NULL AND EXISTS(SELECT 1 FROM document_library_revisions r WHERE r.document_id=p.id AND r.revision_number=p.revision);

-- Existing work on previously approved documents must obtain external oversight too.
INSERT INTO document_library_change_requests(document_id,owner_organization_id,base_revision,request_type,status,reason,requested_by,requested_at)
SELECT id,organization_id,approved_revision_number,'revision','pending',
 'Existing replacement draft requires external authorization under the document change policy',updated_by,NOW()
FROM help_local_procedures WHERE status IN ('draft','under_review') AND approved_revision_number IS NOT NULL;

-- Related-document edits must belong to a revision instead of changing the approved copy.
ALTER TABLE document_library_relationships
 ADD COLUMN revision_number INT UNSIGNED NOT NULL DEFAULT 1 AFTER document_id,
 DROP INDEX document_relationship_uq,
 ADD UNIQUE KEY document_relationship_revision_uq(document_id,revision_number,related_document_id,relationship_type);
UPDATE document_library_relationships r JOIN help_local_procedures p ON p.id=r.document_id
SET r.revision_number=COALESCE(p.approved_revision_number,p.revision);

INSERT IGNORE INTO document_library_relationships(document_id,revision_number,related_document_id,relationship_type,note,created_by,created_at)
SELECT r.document_id,p.revision,r.related_document_id,r.relationship_type,r.note,r.created_by,r.created_at FROM document_library_relationships r JOIN help_local_procedures p ON p.id=r.document_id WHERE p.status IN ('draft','under_review') AND p.approved_revision_number IS NOT NULL AND p.revision<>p.approved_revision_number AND r.revision_number=p.approved_revision_number;

INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug='procedures.approve' WHERE r.slug IN ('system-admin','agency-admin');
