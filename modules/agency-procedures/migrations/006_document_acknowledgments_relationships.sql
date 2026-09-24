CREATE TABLE IF NOT EXISTS document_library_acknowledgments (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 document_id BIGINT UNSIGNED NOT NULL,
 revision_number INT UNSIGNED NOT NULL,
 user_id BIGINT UNSIGNED NOT NULL,
 acknowledged_at DATETIME NOT NULL,
 CONSTRAINT document_ack_document_fk FOREIGN KEY(document_id) REFERENCES help_local_procedures(id) ON DELETE CASCADE,
 CONSTRAINT document_ack_user_fk FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 UNIQUE KEY document_ack_revision_user_uq(document_id,revision_number,user_id),
 INDEX document_ack_user_idx(user_id,acknowledged_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS document_library_relationships (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 document_id BIGINT UNSIGNED NOT NULL,
 related_document_id BIGINT UNSIGNED NOT NULL,
 relationship_type ENUM('references','supports','implements','replaces','related') NOT NULL DEFAULT 'related',
 note VARCHAR(500) NULL,
 created_by BIGINT UNSIGNED NOT NULL,
 created_at DATETIME NOT NULL,
 CONSTRAINT document_relationship_source_fk FOREIGN KEY(document_id) REFERENCES help_local_procedures(id) ON DELETE CASCADE,
 CONSTRAINT document_relationship_target_fk FOREIGN KEY(related_document_id) REFERENCES help_local_procedures(id) ON DELETE CASCADE,
 CONSTRAINT document_relationship_user_fk FOREIGN KEY(created_by) REFERENCES users(id),
 UNIQUE KEY document_relationship_uq(document_id,related_document_id,relationship_type),
 INDEX document_relationship_target_idx(related_document_id,relationship_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO permissions(name,slug,description)
VALUES('Acknowledge controlled documents','procedures.acknowledge','Record a revision-specific acknowledgment of an accessible approved document');

INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT DISTINCT rp.role_id,ack.id
FROM role_permissions rp
JOIN permissions viewed ON viewed.id=rp.permission_id AND viewed.slug='procedures.view'
JOIN permissions ack ON ack.slug='procedures.acknowledge';
