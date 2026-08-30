SET @has_org_abbreviation=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='organizations' AND COLUMN_NAME='abbreviation');
SET @sql=IF(@has_org_abbreviation=0,'ALTER TABLE organizations ADD COLUMN abbreviation VARCHAR(40) NULL AFTER name','SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
SET @has_org_scope=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='organizations' AND COLUMN_NAME='response_scope');
SET @sql=IF(@has_org_scope=0,"ALTER TABLE organizations ADD COLUMN response_scope VARCHAR(30) NOT NULL DEFAULT 'local' AFTER type",'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
SET @has_org_external=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='organizations' AND COLUMN_NAME='is_external');
SET @sql=IF(@has_org_external=0,'ALTER TABLE organizations ADD COLUMN is_external TINYINT(1) NOT NULL DEFAULT 0 AFTER response_scope','SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
SET @has_org_notes=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='organizations' AND COLUMN_NAME='notes');
SET @sql=IF(@has_org_notes=0,'ALTER TABLE organizations ADD COLUMN notes VARCHAR(1000) NULL AFTER is_external','SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

CREATE TABLE IF NOT EXISTS organization_capabilities (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  slug VARCHAR(100) NOT NULL UNIQUE,
  color VARCHAR(20) NOT NULL DEFAULT '#6c757d',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  sort_order INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS organization_capability_assignments (
  organization_id BIGINT UNSIGNED NOT NULL,
  capability_id BIGINT UNSIGNED NOT NULL,
  is_primary TINYINT(1) NOT NULL DEFAULT 0,
  created_by BIGINT UNSIGNED NULL,
  created_at DATETIME NOT NULL,
  PRIMARY KEY(organization_id,capability_id),
  CONSTRAINT org_cap_org_fk FOREIGN KEY(organization_id) REFERENCES organizations(id) ON DELETE CASCADE,
  CONSTRAINT org_cap_capability_fk FOREIGN KEY(capability_id) REFERENCES organization_capabilities(id) ON DELETE RESTRICT,
  CONSTRAINT org_cap_creator_fk FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE SET NULL,
  INDEX org_capability_lookup_idx(capability_id,organization_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS organization_facilities (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  organization_id BIGINT UNSIGNED NOT NULL,
  name VARCHAR(150) NOT NULL,
  facility_type VARCHAR(60) NOT NULL DEFAULT 'station',
  address_line1 VARCHAR(190) NULL,
  address_line2 VARCHAR(190) NULL,
  city VARCHAR(100) NULL,
  state VARCHAR(40) NULL,
  postal_code VARCHAR(20) NULL,
  latitude DECIMAL(10,7) NULL,
  longitude DECIMAL(10,7) NULL,
  phone VARCHAR(50) NULL,
  is_primary TINYINT(1) NOT NULL DEFAULT 0,
  map_visibility VARCHAR(30) NOT NULL DEFAULT 'authorized',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  notes VARCHAR(1000) NULL,
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL,
  CONSTRAINT org_facility_org_fk FOREIGN KEY(organization_id) REFERENCES organizations(id) ON DELETE CASCADE,
  CONSTRAINT org_facility_creator_fk FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT org_facility_updater_fk FOREIGN KEY(updated_by) REFERENCES users(id) ON DELETE SET NULL,
  INDEX org_facility_org_idx(organization_id,is_active),
  INDEX org_facility_map_idx(latitude,longitude)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS reporting_system_entities (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  organization_id BIGINT UNSIGNED NOT NULL,
  reporting_system VARCHAR(40) NOT NULL,
  external_entity_id VARCHAR(100) NULL,
  external_entity_type VARCHAR(100) NULL,
  reporting_enabled TINYINT(1) NOT NULL DEFAULT 0,
  enrollment_status VARCHAR(30) NOT NULL DEFAULT 'not_enrolled',
  integration_status VARCHAR(30) NOT NULL DEFAULT 'not_configured',
  headquarters_fips VARCHAR(15) NULL,
  state_reporting_id VARCHAR(100) NULL,
  last_synced_at DATETIME NULL,
  last_error_at DATETIME NULL,
  last_error VARCHAR(1000) NULL,
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL,
  UNIQUE KEY reporting_entity_org_system_uq(organization_id,reporting_system),
  UNIQUE KEY reporting_entity_external_uq(reporting_system,external_entity_id),
  CONSTRAINT reporting_entity_org_fk FOREIGN KEY(organization_id) REFERENCES organizations(id) ON DELETE CASCADE,
  CONSTRAINT reporting_entity_creator_fk FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT reporting_entity_updater_fk FOREIGN KEY(updated_by) REFERENCES users(id) ON DELETE SET NULL,
  INDEX reporting_entity_enabled_idx(reporting_system,reporting_enabled,enrollment_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS reporting_system_facilities (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  facility_id BIGINT UNSIGNED NOT NULL,
  reporting_system VARCHAR(40) NOT NULL,
  external_facility_id VARCHAR(100) NOT NULL,
  sync_status VARCHAR(30) NOT NULL DEFAULT 'not_synced',
  last_synced_at DATETIME NULL,
  last_error_at DATETIME NULL,
  last_error VARCHAR(1000) NULL,
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL,
  UNIQUE KEY reporting_facility_system_uq(facility_id,reporting_system),
  UNIQUE KEY reporting_facility_external_uq(reporting_system,external_facility_id),
  CONSTRAINT reporting_facility_facility_fk FOREIGN KEY(facility_id) REFERENCES organization_facilities(id) ON DELETE CASCADE,
  CONSTRAINT reporting_facility_creator_fk FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT reporting_facility_updater_fk FOREIGN KEY(updated_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO organization_capabilities(name,slug,color,sort_order) VALUES
('Emergency Management','emergency-management','#0d6efd',10),
('Fire Suppression','fire-suppression','#dc3545',20),
('Emergency Medical Services','emergency-medical-services','#198754',30),
('Medical First Response','medical-first-response','#20c997',40),
('Medical Transport','medical-transport','#20c997',50),
('Law Enforcement','law-enforcement','#212529',60),
('Dispatch and Communications','dispatch-communications','#0d6efd',70),
('CERT','cert','#0dcaf0',80),
('Search and Rescue','search-rescue','#fd7e14',90),
('Technical Rescue','technical-rescue','#fd7e14',100),
('Water Rescue','water-rescue','#0dcaf0',110),
('Hazardous Materials','hazardous-materials','#6f42c1',120),
('Mass-Casualty Response','mass-casualty','#b02a37',130),
('Public Health','public-health','#198754',140),
('Hospital and Medical Facility','hospital-medical','#198754',150),
('Public Works','public-works','#6c757d',160),
('Road and Highway','road-highway','#6c757d',170),
('Electric Utility','electric-utility','#ffc107',180),
('Gas Utility','gas-utility','#ffc107',190),
('Water and Wastewater Utility','water-wastewater','#0dcaf0',200),
('Telecommunications','telecommunications','#0d6efd',210),
('Railroad','railroad','#212529',220),
('Towing and Recovery','towing-recovery','#fd7e14',230),
('Shelter Operations','shelter-operations','#198754',240),
('Mass Care','mass-care','#20c997',250),
('Animal Response','animal-response','#fd7e14',260),
('Volunteer Coordination','volunteer-coordination','#20c997',270),
('Damage Assessment','damage-assessment','#6f42c1',280),
('Logistics','logistics','#0d6efd',290),
('Transportation','transportation','#6c757d',300),
('Heavy Equipment','heavy-equipment','#6c757d',310),
('Government Administration','government-administration','#0d6efd',320),
('State Support','state-support','#6f42c1',330),
('Federal Support','federal-support','#6f42c1',340),
('Private-Sector Support','private-sector-support','#6c757d',350),
('Nonprofit and Relief','nonprofit-relief','#20c997',360),
('Other','other','#6c757d',999);

INSERT IGNORE INTO organization_capability_assignments(organization_id,capability_id,is_primary,created_by,created_at)
SELECT o.id,c.id,1,NULL,NOW() FROM organizations o JOIN organization_capabilities c ON c.slug=CASE o.type
  WHEN 'Emergency Management' THEN 'emergency-management'
  WHEN 'County EMA' THEN 'emergency-management'
  WHEN 'Fire Department' THEN 'fire-suppression'
  WHEN 'EMS' THEN 'emergency-medical-services'
  WHEN 'Law Enforcement' THEN 'law-enforcement'
  WHEN 'Public Health' THEN 'public-health'
  WHEN 'Public Works' THEN 'public-works'
  WHEN 'Hospital' THEN 'hospital-medical'
  WHEN 'Utility' THEN 'electric-utility'
  WHEN 'State Agency' THEN 'state-support'
  WHEN 'Federal Agency' THEN 'federal-support'
  WHEN 'Private Partner' THEN 'private-sector-support'
  WHEN 'Nonprofit' THEN 'nonprofit-relief'
  WHEN 'Volunteer Organization' THEN 'volunteer-coordination'
  ELSE 'other' END;

INSERT INTO changelog_releases(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES('1.3.3','NERIS Entity and Station Foundation','Adds multi-capability organizations, multiple stations and facilities, and version-safe external reporting crosswalks as the first NERIS-readiness layer.','ready_for_testing',NULL,
'Multiple capabilities per organization\nMultiple stations, posts, offices, warehouses, and partner facilities\nFacility addresses, coordinates, map visibility, and primary-location controls\nLocal, countywide, regional, statewide, and federal response scope\nNERIS entity and station identifier crosswalks with enrollment and synchronization state',
'Organization is the accountable entity while capabilities describe services\nExisting organization classifications are preserved and mapped to an initial capability\nChangelog entries sort by semantic version within pinned and unpinned groups',
'Removes the single-type limitation for combined fire and EMS organizations\nProvides structured locations for agencies operating multiple stations',
'Facility coordinates and visibility are permission-controlled administrative data\nOrganization access remains independent from capabilities, geography, and incident participation\nNo API credential, automatic submission, or compliance claim is introduced by this foundation',0,1,NOW(),NOW())
ON DUPLICATE KEY UPDATE title=VALUES(title),summary=VALUES(summary),status=VALUES(status),additions=VALUES(additions),improvements=VALUES(improvements),fixes=VALUES(fixes),security_notes=VALUES(security_notes),updated_at=NOW();
