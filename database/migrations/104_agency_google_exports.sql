-- Agency Google export configuration. Existing connections are preserved.
CREATE TABLE IF NOT EXISTS agency_google_sheets_connections (
 organization_id BIGINT UNSIGNED PRIMARY KEY,
 client_id VARCHAR(255) NOT NULL,
 encrypted_client_secret MEDIUMTEXT NOT NULL,
 encrypted_refresh_token MEDIUMTEXT NOT NULL,
 destination_folder_id VARCHAR(190) NULL,
 is_enabled TINYINT(1) NOT NULL DEFAULT 0,
 updated_by BIGINT UNSIGNED NOT NULL,
 updated_at DATETIME NOT NULL,
 CONSTRAINT agency_google_sheets_org_fk FOREIGN KEY(organization_id) REFERENCES organizations(id) ON DELETE CASCADE,
 CONSTRAINT agency_google_sheets_user_fk FOREIGN KEY(updated_by) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS agency_google_export_settings (
 organization_id BIGINT UNSIGNED PRIMARY KEY,
 client_id VARCHAR(255) NOT NULL DEFAULT '',
 encrypted_client_secret MEDIUMTEXT NOT NULL,
 picker_api_key VARCHAR(255) NOT NULL DEFAULT '',
 project_number VARCHAR(30) NOT NULL DEFAULT '',
 updated_by BIGINT UNSIGNED NOT NULL,
 updated_at DATETIME NOT NULL,
 FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE CASCADE,
 FOREIGN KEY (updated_by) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS agency_google_export_folders (
 organization_id BIGINT UNSIGNED NOT NULL,
 folder_id VARCHAR(190) NOT NULL,
 name VARCHAR(190) NOT NULL,
 PRIMARY KEY (organization_id,folder_id),
 FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
