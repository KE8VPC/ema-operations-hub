CREATE TABLE IF NOT EXISTS operational_map_imports (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  import_uuid CHAR(36) NOT NULL UNIQUE,
  organization_id BIGINT UNSIGNED NOT NULL,
  incident_id BIGINT UNSIGNED NULL,
  source_name VARCHAR(255) NOT NULL,
  source_format VARCHAR(20) NOT NULL DEFAULT 'kml',
  source_sha256 CHAR(64) NOT NULL,
  document_name VARCHAR(190) NULL,
  default_category VARCHAR(60) NOT NULL DEFAULT 'other',
  destination_type VARCHAR(30) NOT NULL DEFAULT 'feature_layer',
  visibility VARCHAR(30) NOT NULL DEFAULT 'organization',
  status VARCHAR(30) NOT NULL DEFAULT 'staged',
  feature_count INT UNSIGNED NOT NULL DEFAULT 0,
  error_count INT UNSIGNED NOT NULL DEFAULT 0,
  created_by BIGINT UNSIGNED NOT NULL,
  created_at DATETIME NOT NULL,
  imported_by BIGINT UNSIGNED NULL,
  imported_at DATETIME NULL,
  CONSTRAINT map_import_org_fk FOREIGN KEY(organization_id) REFERENCES organizations(id) ON DELETE RESTRICT,
  CONSTRAINT map_import_incident_fk FOREIGN KEY(incident_id) REFERENCES incidents(id) ON DELETE SET NULL,
  CONSTRAINT map_import_creator_fk FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE RESTRICT,
  CONSTRAINT map_import_importer_fk FOREIGN KEY(imported_by) REFERENCES users(id) ON DELETE SET NULL,
  INDEX map_import_org_status_idx(organization_id,status,created_at),
  INDEX map_import_incident_idx(incident_id,status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS operational_map_collections (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  collection_uuid CHAR(36) NOT NULL UNIQUE,
  organization_id BIGINT UNSIGNED NOT NULL,
  incident_id BIGINT UNSIGNED NULL,
  source_import_id BIGINT UNSIGNED NULL,
  name VARCHAR(190) NOT NULL,
  category VARCHAR(60) NOT NULL DEFAULT 'other',
  visibility VARCHAR(30) NOT NULL DEFAULT 'organization',
  description VARCHAR(1000) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_by BIGINT UNSIGNED NOT NULL,
  updated_by BIGINT UNSIGNED NOT NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL,
  CONSTRAINT map_collection_org_fk FOREIGN KEY(organization_id) REFERENCES organizations(id) ON DELETE RESTRICT,
  CONSTRAINT map_collection_incident_fk FOREIGN KEY(incident_id) REFERENCES incidents(id) ON DELETE SET NULL,
  CONSTRAINT map_collection_import_fk FOREIGN KEY(source_import_id) REFERENCES operational_map_imports(id) ON DELETE SET NULL,
  CONSTRAINT map_collection_creator_fk FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE RESTRICT,
  CONSTRAINT map_collection_updater_fk FOREIGN KEY(updated_by) REFERENCES users(id) ON DELETE RESTRICT,
  INDEX map_collection_org_idx(organization_id,is_active,visibility),
  INDEX map_collection_incident_idx(incident_id,is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS operational_map_features (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  feature_uuid CHAR(36) NOT NULL UNIQUE,
  collection_id BIGINT UNSIGNED NOT NULL,
  organization_id BIGINT UNSIGNED NOT NULL,
  incident_id BIGINT UNSIGNED NULL,
  name VARCHAR(190) NOT NULL,
  category VARCHAR(60) NOT NULL DEFAULT 'other',
  geometry_type VARCHAR(30) NOT NULL,
  geometry_json LONGTEXT NOT NULL,
  properties_json LONGTEXT NULL,
  external_id VARCHAR(190) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_by BIGINT UNSIGNED NOT NULL,
  updated_by BIGINT UNSIGNED NOT NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL,
  CONSTRAINT map_feature_collection_fk FOREIGN KEY(collection_id) REFERENCES operational_map_collections(id) ON DELETE CASCADE,
  CONSTRAINT map_feature_org_fk FOREIGN KEY(organization_id) REFERENCES organizations(id) ON DELETE RESTRICT,
  CONSTRAINT map_feature_incident_fk FOREIGN KEY(incident_id) REFERENCES incidents(id) ON DELETE SET NULL,
  CONSTRAINT map_feature_creator_fk FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE RESTRICT,
  CONSTRAINT map_feature_updater_fk FOREIGN KEY(updated_by) REFERENCES users(id) ON DELETE RESTRICT,
  INDEX map_feature_collection_idx(collection_id,is_active),
  INDEX map_feature_org_idx(organization_id,is_active),
  INDEX map_feature_incident_idx(incident_id,is_active),
  INDEX map_feature_category_idx(category,is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS operational_map_import_rows (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  import_id BIGINT UNSIGNED NOT NULL,
  source_row_number INT UNSIGNED NOT NULL,
  name VARCHAR(190) NOT NULL,
  folder_path VARCHAR(500) NULL,
  geometry_type VARCHAR(30) NULL,
  geometry_json LONGTEXT NULL,
  properties_json LONGTEXT NULL,
  status VARCHAR(30) NOT NULL DEFAULT 'pending',
  error_message VARCHAR(1000) NULL,
  feature_id BIGINT UNSIGNED NULL,
  facility_id BIGINT UNSIGNED NULL,
  created_at DATETIME NOT NULL,
  CONSTRAINT map_import_row_import_fk FOREIGN KEY(import_id) REFERENCES operational_map_imports(id) ON DELETE CASCADE,
  CONSTRAINT map_import_row_feature_fk FOREIGN KEY(feature_id) REFERENCES operational_map_features(id) ON DELETE SET NULL,
  CONSTRAINT map_import_row_facility_fk FOREIGN KEY(facility_id) REFERENCES organization_facilities(id) ON DELETE SET NULL,
  UNIQUE KEY map_import_row_number_uq(import_id,source_row_number),
  INDEX map_import_row_status_idx(import_id,status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO permissions(name,slug,description) VALUES
('Import operational map data','mapping.import','Stage, review, and approve map data imports for authorized organizations and incidents'),
('Export operational map data','mapping.export','Export authorized operational map facilities and feature layers as KML');

INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug IN('mapping.import','mapping.export') WHERE r.slug='system-admin';
