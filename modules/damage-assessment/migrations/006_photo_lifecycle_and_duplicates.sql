SET @damage_photo_deleted_at_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='damage_assessment_photos' AND COLUMN_NAME='deleted_at');
SET @damage_photo_deleted_at_sql=IF(@damage_photo_deleted_at_exists=0,'ALTER TABLE damage_assessment_photos ADD COLUMN deleted_at DATETIME NULL, ADD INDEX damage_photo_deleted_idx(assessment_id,deleted_at)','SELECT 1');
PREPARE damage_photo_deleted_at_statement FROM @damage_photo_deleted_at_sql;
EXECUTE damage_photo_deleted_at_statement;
DEALLOCATE PREPARE damage_photo_deleted_at_statement;

SET @damage_photo_deleted_by_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='damage_assessment_photos' AND COLUMN_NAME='deleted_by');
SET @damage_photo_deleted_by_sql=IF(@damage_photo_deleted_by_exists=0,'ALTER TABLE damage_assessment_photos ADD COLUMN deleted_by BIGINT UNSIGNED NULL','SELECT 1');
PREPARE damage_photo_deleted_by_statement FROM @damage_photo_deleted_by_sql;
EXECUTE damage_photo_deleted_by_statement;
DEALLOCATE PREPARE damage_photo_deleted_by_statement;

SET @damage_photo_delete_reason_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='damage_assessment_photos' AND COLUMN_NAME='delete_reason');
SET @damage_photo_delete_reason_sql=IF(@damage_photo_delete_reason_exists=0,'ALTER TABLE damage_assessment_photos ADD COLUMN delete_reason VARCHAR(500) NULL','SELECT 1');
PREPARE damage_photo_delete_reason_statement FROM @damage_photo_delete_reason_sql;
EXECUTE damage_photo_delete_reason_statement;
DEALLOCATE PREPARE damage_photo_delete_reason_statement;

SET @damage_photo_restored_at_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='damage_assessment_photos' AND COLUMN_NAME='restored_at');
SET @damage_photo_restored_at_sql=IF(@damage_photo_restored_at_exists=0,'ALTER TABLE damage_assessment_photos ADD COLUMN restored_at DATETIME NULL','SELECT 1');
PREPARE damage_photo_restored_at_statement FROM @damage_photo_restored_at_sql;
EXECUTE damage_photo_restored_at_statement;
DEALLOCATE PREPARE damage_photo_restored_at_statement;

SET @damage_photo_restored_by_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='damage_assessment_photos' AND COLUMN_NAME='restored_by');
SET @damage_photo_restored_by_sql=IF(@damage_photo_restored_by_exists=0,'ALTER TABLE damage_assessment_photos ADD COLUMN restored_by BIGINT UNSIGNED NULL','SELECT 1');
PREPARE damage_photo_restored_by_statement FROM @damage_photo_restored_by_sql;
EXECUTE damage_photo_restored_by_statement;
DEALLOCATE PREPARE damage_photo_restored_by_statement;

SET @damage_photo_duplicate_of_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='damage_assessment_photos' AND COLUMN_NAME='duplicate_of_photo_id');
SET @damage_photo_duplicate_of_sql=IF(@damage_photo_duplicate_of_exists=0,'ALTER TABLE damage_assessment_photos ADD COLUMN duplicate_of_photo_id BIGINT UNSIGNED NULL, ADD INDEX damage_photo_duplicate_idx(assessment_id,sha256,deleted_at)','SELECT 1');
PREPARE damage_photo_duplicate_of_statement FROM @damage_photo_duplicate_of_sql;
EXECUTE damage_photo_duplicate_of_statement;
DEALLOCATE PREPARE damage_photo_duplicate_of_statement;

SET @damage_photo_duplicate_reason_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='damage_assessment_photos' AND COLUMN_NAME='duplicate_reason');
SET @damage_photo_duplicate_reason_sql=IF(@damage_photo_duplicate_reason_exists=0,'ALTER TABLE damage_assessment_photos ADD COLUMN duplicate_reason VARCHAR(500) NULL','SELECT 1');
PREPARE damage_photo_duplicate_reason_statement FROM @damage_photo_duplicate_reason_sql;
EXECUTE damage_photo_duplicate_reason_statement;
DEALLOCATE PREPARE damage_photo_duplicate_reason_statement;

INSERT IGNORE INTO permissions(name,slug,description) VALUES
('Delete damage assessment photos','damage_assessment.photos.delete','Delete individual assessment photos recoverably with an audited reason'),
('Restore damage assessment photos','damage_assessment.photos.restore','View and restore recoverably deleted assessment photos');

INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug IN('damage_assessment.photos.delete','damage_assessment.photos.restore') WHERE r.slug='system-admin';

SET @field_device_description_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='field_devices' AND COLUMN_NAME='description');
SET @field_device_description_sql=IF(@field_device_description_exists=0,'ALTER TABLE field_devices ADD COLUMN description VARCHAR(500) NULL AFTER label','SELECT 1');
PREPARE field_device_description_statement FROM @field_device_description_sql;
EXECUTE field_device_description_statement;
DEALLOCATE PREPARE field_device_description_statement;

SET @field_device_revoked_reason_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='field_devices' AND COLUMN_NAME='revoked_reason');
SET @field_device_revoked_reason_sql=IF(@field_device_revoked_reason_exists=0,'ALTER TABLE field_devices ADD COLUMN revoked_reason VARCHAR(500) NULL AFTER revoked_by','SELECT 1');
PREPARE field_device_revoked_reason_statement FROM @field_device_revoked_reason_sql;
EXECUTE field_device_revoked_reason_statement;
DEALLOCATE PREPARE field_device_revoked_reason_statement;

UPDATE app_settings SET setting_value='168' WHERE setting_key='damage_assessment.device_max_hours' AND CAST(setting_value AS UNSIGNED)>168;
UPDATE app_settings SET setting_value='24' WHERE setting_key='damage_assessment.device_default_hours' AND CAST(setting_value AS UNSIGNED)>168;
