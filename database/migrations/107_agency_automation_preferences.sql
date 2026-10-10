CREATE TABLE IF NOT EXISTS agency_automation_preferences (
 organization_id BIGINT UNSIGNED NOT NULL,
 automation_key VARCHAR(40) NOT NULL,
 is_enabled TINYINT(1) NOT NULL DEFAULT 1,
 updated_by BIGINT UNSIGNED NULL,
 updated_at DATETIME NOT NULL,
 PRIMARY KEY (organization_id,automation_key),
 FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE CASCADE,
 FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
