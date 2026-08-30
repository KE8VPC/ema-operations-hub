CREATE TABLE IF NOT EXISTS modules (
 module_id VARCHAR(100) PRIMARY KEY,module_type VARCHAR(30) NOT NULL DEFAULT 'module',installed_version VARCHAR(40) NULL,is_enabled TINYINT(1) NOT NULL DEFAULT 0,
 enabled_by BIGINT UNSIGNED NULL,enabled_at DATETIME NULL,disabled_by BIGINT UNSIGNED NULL,disabled_at DATETIME NULL,failure_count INT UNSIGNED NOT NULL DEFAULT 0,
 last_error VARCHAR(1000) NULL,last_error_at DATETIME NULL,updated_at DATETIME NOT NULL,
 CONSTRAINT modules_enabled_user_fk FOREIGN KEY(enabled_by) REFERENCES users(id) ON DELETE SET NULL,CONSTRAINT modules_disabled_user_fk FOREIGN KEY(disabled_by) REFERENCES users(id) ON DELETE SET NULL,
 INDEX modules_enabled_idx(is_enabled,module_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS module_migrations (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,module_id VARCHAR(100) NOT NULL,migration VARCHAR(190) NOT NULL,checksum CHAR(64) NOT NULL,applied_by BIGINT UNSIGNED NULL,applied_at DATETIME NOT NULL,
 CONSTRAINT module_migration_user_fk FOREIGN KEY(applied_by) REFERENCES users(id) ON DELETE SET NULL,UNIQUE KEY module_migration_unique(module_id,migration),INDEX module_migration_idx(module_id,applied_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT IGNORE INTO permissions(name,slug,description) VALUES
 ('Manage modules','modules.manage','Review, migrate, activate, and deactivate trusted modules and plugins'),
 ('View module health','modules.health','View module compatibility, dependency, and startup status');
INSERT IGNORE INTO role_permissions(role_id,permission_id) SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug IN('modules.manage','modules.health') WHERE r.slug='system-admin';
