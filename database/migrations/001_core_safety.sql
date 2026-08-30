CREATE TABLE IF NOT EXISTS app_sessions (
  session_id VARCHAR(128) PRIMARY KEY, user_id BIGINT UNSIGNED NOT NULL, ip_address VARCHAR(45) NULL, user_agent VARCHAR(500) NULL,
  created_at DATETIME NOT NULL, last_activity_at DATETIME NOT NULL, revoked_at DATETIME NULL,
  CONSTRAINT sessions_user_fk FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE, INDEX sessions_user_idx(user_id), INDEX sessions_activity_idx(last_activity_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS app_settings (
  setting_key VARCHAR(190) PRIMARY KEY, setting_value TEXT NULL, updated_by BIGINT UNSIGNED NULL, updated_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SET @must_change_exists = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='users' AND COLUMN_NAME='must_change_password');
SET @must_change_sql = IF(@must_change_exists=0,'ALTER TABLE users ADD COLUMN must_change_password TINYINT(1) NOT NULL DEFAULT 0 AFTER password_hash','SELECT 1');
PREPARE must_change_statement FROM @must_change_sql;
EXECUTE must_change_statement;
DEALLOCATE PREPARE must_change_statement;
INSERT IGNORE INTO permissions(name,slug,description) VALUES
('Manage organizations','organizations.manage','Create and edit agencies'),
('Manage roles','roles.manage','Manage roles and permission assignments'),
('Manage sessions','sessions.manage','Review and revoke user sessions'),
('Run system updates','system.update','Apply database migrations');
INSERT IGNORE INTO role_permissions(role_id,permission_id) SELECT r.id,p.id FROM roles r CROSS JOIN permissions p WHERE r.slug='system-admin';
