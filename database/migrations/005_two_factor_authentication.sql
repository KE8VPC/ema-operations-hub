SET @two_factor_enabled_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='users' AND COLUMN_NAME='two_factor_enabled');
SET @two_factor_enabled_sql=IF(@two_factor_enabled_exists=0,'ALTER TABLE users ADD COLUMN two_factor_enabled TINYINT(1) NOT NULL DEFAULT 0 AFTER must_change_password, ADD COLUMN two_factor_secret TEXT NULL AFTER two_factor_enabled, ADD COLUMN two_factor_confirmed_at DATETIME NULL AFTER two_factor_secret, ADD COLUMN two_factor_last_step BIGINT NULL AFTER two_factor_confirmed_at, ADD COLUMN two_factor_required TINYINT(1) NOT NULL DEFAULT 0 AFTER two_factor_last_step, ADD COLUMN two_factor_deadline DATETIME NULL AFTER two_factor_required','SELECT 1');
PREPARE two_factor_enabled_statement FROM @two_factor_enabled_sql;
EXECUTE two_factor_enabled_statement;
DEALLOCATE PREPARE two_factor_enabled_statement;
CREATE TABLE IF NOT EXISTS two_factor_recovery_codes (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,user_id BIGINT UNSIGNED NOT NULL,code_hash VARCHAR(255) NOT NULL,used_at DATETIME NULL,created_at DATETIME NOT NULL,
 CONSTRAINT recovery_user_fk FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,INDEX recovery_user_idx(user_id,used_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS two_factor_attempts (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,user_id BIGINT UNSIGNED NULL,email_hash CHAR(64) NOT NULL,ip_address VARCHAR(45) NULL,succeeded TINYINT(1) NOT NULL DEFAULT 0,created_at DATETIME NOT NULL,
 INDEX two_factor_attempt_idx(email_hash,ip_address,created_at),INDEX two_factor_attempt_user_idx(user_id,created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS two_factor_resets (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,user_id BIGINT UNSIGNED NOT NULL,reset_by BIGINT UNSIGNED NULL,reason VARCHAR(500) NOT NULL,created_at DATETIME NOT NULL,
 CONSTRAINT two_factor_reset_user_fk FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,CONSTRAINT two_factor_reset_admin_fk FOREIGN KEY(reset_by) REFERENCES users(id) ON DELETE SET NULL,INDEX two_factor_reset_idx(user_id,created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT IGNORE INTO permissions(name,slug,description) VALUES ('Manage two-factor security','security.2fa.manage','Configure two-factor policy and reset enrollment');
INSERT IGNORE INTO role_permissions(role_id,permission_id) SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug='security.2fa.manage' WHERE r.slug='system-admin';
INSERT INTO app_settings(setting_key,setting_value,updated_by,updated_at) VALUES
 ('security.2fa.system_admin','required',NULL,NOW()),('security.2fa.agency_admin','required',NULL,NOW()),('security.2fa.operator','required',NULL,NOW()),('security.2fa.viewer','optional',NULL,NOW()),
 ('security.2fa.grace_days','7',NULL,NOW()),('security.2fa.challenge_minutes','5',NULL,NOW()),('security.2fa.max_attempts','5',NULL,NOW())
 ON DUPLICATE KEY UPDATE setting_key=VALUES(setting_key);
