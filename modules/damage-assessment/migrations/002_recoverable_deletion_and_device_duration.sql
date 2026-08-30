SET @damage_deleted_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='damage_assessments' AND COLUMN_NAME='deleted_at');
SET @damage_deleted_sql=IF(@damage_deleted_exists=0,'ALTER TABLE damage_assessments ADD COLUMN deleted_at DATETIME NULL, ADD COLUMN deleted_by BIGINT UNSIGNED NULL, ADD COLUMN delete_reason VARCHAR(500) NULL, ADD COLUMN restored_at DATETIME NULL, ADD COLUMN restored_by BIGINT UNSIGNED NULL, ADD INDEX damage_deleted_idx(deleted_at)','SELECT 1');
PREPARE damage_deleted_statement FROM @damage_deleted_sql;
EXECUTE damage_deleted_statement;
DEALLOCATE PREPARE damage_deleted_statement;
INSERT IGNORE INTO permissions(name,slug,description) VALUES
('Delete damage assessments','damage_assessment.delete','Delete assessments recoverably with an audited reason'),
('Restore damage assessments','damage_assessment.restore','Restore recoverably deleted assessments');
INSERT IGNORE INTO role_permissions(role_id,permission_id) SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug IN('damage_assessment.delete','damage_assessment.restore') WHERE r.slug='system-admin';
INSERT INTO app_settings(setting_key,setting_value,updated_by,updated_at) VALUES
('damage_assessment.device_default_hours','24',NULL,NOW()),
('damage_assessment.device_max_hours','168',NULL,NOW())
ON DUPLICATE KEY UPDATE setting_key=VALUES(setting_key);
