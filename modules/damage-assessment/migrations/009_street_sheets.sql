CREATE TABLE IF NOT EXISTS damage_assessment_street_sheet_details (
 assessment_id BIGINT UNSIGNED PRIMARY KEY,
 jurisdiction VARCHAR(190) NULL,
 jurisdiction_source ENUM('manual','gis_suggestion','gis_confirmed','override') NOT NULL DEFAULT 'manual',
 jurisdiction_boundary_source VARCHAR(255) NULL,
 jurisdiction_confirmed_at DATETIME NULL,
 structure_type VARCHAR(120) NULL,
 ownership_status VARCHAR(80) NULL,
 water_depth_inches DECIMAL(8,2) NULL,
 insurance_status VARCHAR(120) NULL,
 preliminary_determination VARCHAR(120) NULL,
 updated_by BIGINT UNSIGNED NOT NULL,
 updated_at DATETIME NOT NULL,
 CONSTRAINT damage_street_detail_assessment_fk FOREIGN KEY(assessment_id) REFERENCES damage_assessments(id) ON DELETE CASCADE,
 CONSTRAINT damage_street_detail_user_fk FOREIGN KEY(updated_by) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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

CREATE TABLE IF NOT EXISTS damage_assessment_google_exports (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 organization_id BIGINT UNSIGNED NOT NULL,
 incident_id BIGINT UNSIGNED NOT NULL,
 spreadsheet_id VARCHAR(190) NULL,
 spreadsheet_url VARCHAR(500) NULL,
 record_count INT UNSIGNED NOT NULL,
 status ENUM('success','failed') NOT NULL,
 diagnostic_summary VARCHAR(500) NOT NULL,
 created_by BIGINT UNSIGNED NOT NULL,
 created_at DATETIME NOT NULL,
 CONSTRAINT damage_google_export_org_fk FOREIGN KEY(organization_id) REFERENCES organizations(id),
 CONSTRAINT damage_google_export_incident_fk FOREIGN KEY(incident_id) REFERENCES incidents(id),
 CONSTRAINT damage_google_export_user_fk FOREIGN KEY(created_by) REFERENCES users(id),
 INDEX damage_google_export_incident_idx(incident_id,created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
