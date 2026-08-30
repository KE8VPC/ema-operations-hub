CREATE TABLE IF NOT EXISTS event_outbox (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,event_uuid CHAR(36) NOT NULL UNIQUE,event_type VARCHAR(120) NOT NULL,organization_id BIGINT UNSIGNED NULL,
  entity_type VARCHAR(100) NULL,entity_id BIGINT UNSIGNED NULL,sensitivity VARCHAR(30) NOT NULL DEFAULT 'internal',payload JSON NULL,
  occurred_at DATETIME NOT NULL,created_at DATETIME NOT NULL,INDEX outbox_type_idx(event_type),INDEX outbox_entity_idx(entity_type,entity_id),INDEX outbox_created_idx(created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS event_deliveries (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,event_id BIGINT UNSIGNED NOT NULL,destination_type VARCHAR(60) NOT NULL,destination_id BIGINT UNSIGNED NULL,
  status VARCHAR(30) NOT NULL DEFAULT 'queued',attempts INT UNSIGNED NOT NULL DEFAULT 0,next_attempt_at DATETIME NULL,last_attempt_at DATETIME NULL,
  delivered_at DATETIME NULL,last_error VARCHAR(1000) NULL,created_at DATETIME NOT NULL,updated_at DATETIME NOT NULL,
  CONSTRAINT delivery_event_fk FOREIGN KEY(event_id) REFERENCES event_outbox(id) ON DELETE CASCADE,INDEX delivery_status_idx(status,next_attempt_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS incident_narratives (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,incident_id BIGINT UNSIGNED NOT NULL,organization_id BIGINT UNSIGNED NOT NULL,author_id BIGINT UNSIGNED NOT NULL,
  unit_name VARCHAR(150) NULL,status VARCHAR(30) NOT NULL DEFAULT 'draft',response_at DATETIME NULL,arrival_at DATETIME NULL,clear_at DATETIME NULL,
  narrative_text LONGTEXT NOT NULL,is_restricted TINYINT(1) NOT NULL DEFAULT 0,submitted_at DATETIME NULL,reviewed_by BIGINT UNSIGNED NULL,reviewed_at DATETIME NULL,
  created_at DATETIME NOT NULL,updated_at DATETIME NOT NULL,CONSTRAINT narrative_incident_fk FOREIGN KEY(incident_id) REFERENCES incidents(id) ON DELETE CASCADE,
  CONSTRAINT narrative_org_fk FOREIGN KEY(organization_id) REFERENCES organizations(id),CONSTRAINT narrative_author_fk FOREIGN KEY(author_id) REFERENCES users(id),
  CONSTRAINT narrative_reviewer_fk FOREIGN KEY(reviewed_by) REFERENCES users(id) ON DELETE SET NULL,INDEX narrative_incident_idx(incident_id),INDEX narrative_org_idx(organization_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS incident_narrative_revisions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,narrative_id BIGINT UNSIGNED NOT NULL,revision_number INT UNSIGNED NOT NULL,narrative_text LONGTEXT NOT NULL,
  change_reason VARCHAR(500) NOT NULL,changed_by BIGINT UNSIGNED NOT NULL,created_at DATETIME NOT NULL,
  CONSTRAINT narrative_revision_fk FOREIGN KEY(narrative_id) REFERENCES incident_narratives(id) ON DELETE CASCADE,
  CONSTRAINT narrative_revision_user_fk FOREIGN KEY(changed_by) REFERENCES users(id),UNIQUE KEY narrative_revision_unique(narrative_id,revision_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS incident_activity_revisions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,activity_id BIGINT UNSIGNED NOT NULL,previous_content TEXT NOT NULL,correction_reason VARCHAR(500) NOT NULL,
  corrected_by BIGINT UNSIGNED NOT NULL,created_at DATETIME NOT NULL,CONSTRAINT activity_revision_fk FOREIGN KEY(activity_id) REFERENCES incident_activity(id) ON DELETE CASCADE,
  CONSTRAINT activity_revision_user_fk FOREIGN KEY(corrected_by) REFERENCES users(id),INDEX activity_revision_idx(activity_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SET @incident_class_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='incidents' AND COLUMN_NAME='record_classification');
SET @incident_class_sql=IF(@incident_class_exists=0,'ALTER TABLE incidents ADD COLUMN record_classification VARCHAR(30) NOT NULL DEFAULT ''Operational'' AFTER is_restricted','SELECT 1');
PREPARE incident_class_statement FROM @incident_class_sql;
EXECUTE incident_class_statement;
DEALLOCATE PREPARE incident_class_statement;
SET @incident_void_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='incidents' AND COLUMN_NAME='voided_at');
SET @incident_void_sql=IF(@incident_void_exists=0,'ALTER TABLE incidents ADD COLUMN voided_at DATETIME NULL, ADD COLUMN voided_by BIGINT UNSIGNED NULL, ADD COLUMN void_reason VARCHAR(500) NULL, ADD COLUMN restored_at DATETIME NULL, ADD COLUMN restored_by BIGINT UNSIGNED NULL, ADD INDEX incidents_voided_idx(voided_at)','SELECT 1');
PREPARE incident_void_statement FROM @incident_void_sql;
EXECUTE incident_void_statement;
DEALLOCATE PREPARE incident_void_statement;
SET @eoc_class_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='eoc_activations' AND COLUMN_NAME='record_classification');
SET @eoc_class_sql=IF(@eoc_class_exists=0,'ALTER TABLE eoc_activations ADD COLUMN record_classification VARCHAR(30) NOT NULL DEFAULT ''Operational'' AFTER status','SELECT 1');
PREPARE eoc_class_statement FROM @eoc_class_sql;
EXECUTE eoc_class_statement;
DEALLOCATE PREPARE eoc_class_statement;
SET @eoc_void_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='eoc_activations' AND COLUMN_NAME='voided_at');
SET @eoc_void_sql=IF(@eoc_void_exists=0,'ALTER TABLE eoc_activations ADD COLUMN voided_at DATETIME NULL, ADD COLUMN voided_by BIGINT UNSIGNED NULL, ADD COLUMN void_reason VARCHAR(500) NULL, ADD COLUMN restored_at DATETIME NULL, ADD COLUMN restored_by BIGINT UNSIGNED NULL, ADD INDEX eoc_voided_idx(voided_at)','SELECT 1');
PREPARE eoc_void_statement FROM @eoc_void_sql;
EXECUTE eoc_void_statement;
DEALLOCATE PREPARE eoc_void_statement;
INSERT IGNORE INTO permissions(name,slug,description) VALUES
('Manage footer settings','settings.footer','Edit footer credit and version visibility'),('Void incidents','incidents.void','Void incorrectly created incidents'),
('Restore incidents','incidents.restore','Restore voided incidents'),('Void EOC activations','eoc.void','Void incorrectly created EOC activations'),
('Restore EOC activations','eoc.restore','Restore voided EOC activations'),('View incident narratives','incident_narratives.view','View unit narratives'),
('Create incident narratives','incident_narratives.create','Create and edit own draft narratives'),('Review incident narratives','incident_narratives.review','Review and amend submitted narratives'),
('Correct incident activity','incident_activity.correct','Correct timeline entries while preserving history'),('Complete assignments','incidents.assign_complete','Complete incident assignments');
INSERT IGNORE INTO role_permissions(role_id,permission_id) SELECT r.id,p.id FROM roles r CROSS JOIN permissions p WHERE r.slug='system-admin';
INSERT IGNORE INTO role_permissions(role_id,permission_id) SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug IN('incidents.void','incidents.restore','eoc.void','eoc.restore','incident_narratives.view','incident_narratives.create','incident_narratives.review','incident_activity.correct','incidents.assign_complete') WHERE r.slug='agency-admin';
INSERT IGNORE INTO role_permissions(role_id,permission_id) SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug IN('incident_narratives.view','incident_narratives.create','incidents.assign_complete') WHERE r.slug='operator';
INSERT IGNORE INTO role_permissions(role_id,permission_id) SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug='incident_narratives.view' WHERE r.slug='viewer';
INSERT INTO app_settings(setting_key,setting_value,updated_by,updated_at) VALUES ('footer.organization','',NULL,NOW()),('footer.copyright','© {year}',NULL,NOW()),('footer.credit','EMA Operations Hub',NULL,NOW()),('footer.show_version','1',NULL,NOW()) ON DUPLICATE KEY UPDATE setting_key=VALUES(setting_key);
